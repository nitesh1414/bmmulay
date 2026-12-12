<?php
/**
 * Development-only PDO shim: translates the MySQL SQL used by the installer
 * into SQLite, so database/install.php can be exercised without a MySQL server
 * (the sandbox running this repository has neither MySQL nor PHP binaries).
 *
 * Not shipped to production, not loaded by the application.
 */
declare(strict_types=1);

final class MysqlShimStatement extends \PDOStatement
{
    private ?\PDOStatement $stmt = null;
    private string $raw;

    /** Values bound with bindValue()/bindParam() before execute(). */
    private array $bound = [];

    #[\ReturnTypeWillChange]
    public function __construct(private \PDO $pdo, string $sql)
    {
        // Translate lazily: the caller supplies parameters in execute().
        $this->raw = $sql;
    }

    private function statement(?array $params = null): \PDOStatement
    {
        if ($this->stmt === null) {
            $translated = self::translate($this->raw);
            $this->stmt = $this->pdo->prepare($translated);
            if ($this->stmt === false) {
                throw new \PDOException('Could not prepare: ' . $translated);
            }
        }
        return $this->stmt;
    }

    public static function translate(string $sql): string
    {
        $sql = preg_replace('/^\s*SET\s+(NAMES|time_zone|FOREIGN_KEY_CHECKS|sql_mode)/i', 'SELECT 1 -- SET$1', $sql) ?? $sql;
        $sql = str_replace('`', '"', $sql);
        $sql = preg_replace('/\bNOW\(\)/i', "datetime('now','localtime')", $sql) ?? $sql;
        $sql = preg_replace('/\bENUM\s*\((?:[^()]|\([^()]*\))*\)/i', 'TEXT', $sql) ?? $sql;
        $sql = preg_replace('/\b(INT|BIGINT|TINYINT|SMALLINT|MEDIUMINT)\s*\(\d+\)\s+UNSIGNED\b/i', 'INTEGER', $sql) ?? $sql;
        $sql = preg_replace('/\b(INT|BIGINT|TINYINT|SMALLINT|MEDIUMINT)\s+UNSIGNED\b/i', 'INTEGER', $sql) ?? $sql;
        $sql = preg_replace('/\bTINYINT\(\d+\)/i', 'INTEGER', $sql) ?? $sql;
        $sql = preg_replace('/\)\s*ENGINE=\w+[^;]*$/i', ')', $sql) ?? $sql;
        $sql = preg_replace('/^\s*(UNIQUE\s+|FULLTEXT\s+|SPATIAL\s+)?(KEY|INDEX)\s+[^\n]*$/im', '', $sql) ?? $sql;
        $sql = preg_replace('/^\s*CONSTRAINT\s+[^\n]*$/im', '', $sql) ?? $sql;
        $sql = preg_replace('/\bAUTO_INCREMENT\b/i', '', $sql) ?? $sql;
        $sql = preg_replace('/\bON\s+UPDATE\s+CURRENT_TIMESTAMP\b/i', '', $sql) ?? $sql;
        $sql = preg_replace('/,\s*\)/', ')', $sql) ?? $sql;
        $sql = str_replace('INSERT IGNORE', 'INSERT OR IGNORE', $sql);
        // A single-column AUTO_INCREMENT primary key becomes SQLite's rowid alias.
        $sql = preg_replace('/^(\s*)"?`?id`?"?\s+INTEGER\s+NOT\s+NULL/im', '$1"id" INTEGER PRIMARY KEY AUTOINCREMENT', $sql) ?? $sql;
        $sql = str_replace('PRIMARY KEY (id)', 'UNIQUE (id)', $sql);
        $sql = preg_replace('/,\s*UNIQUE \("?id"?\)/', '', $sql) ?? $sql;
        return $sql;
    }

    #[\ReturnTypeWillChange]
    public function bindValue(string|int $param, mixed $value, int $type = \PDO::PARAM_STR): bool
    {
        $this->bound[$param] = $value;
        return true;
    }

    #[\ReturnTypeWillChange]
    public function bindParam(string|int $param, mixed &$var, int $type = \PDO::PARAM_STR, int $maxLength = 0, mixed $driverOptions = null): bool
    {
        $this->bound[$param] = $var;
        return true;
    }

    #[\ReturnTypeWillChange]
    public function execute(?array $params = null): bool
    {
        $params = ($params ?? []) + $this->bound;
        $named = [];
        foreach ($params as $key => $value) {
            if (is_string($key)) {
                $named[':' . ltrim($key, ':')] = $value;
            } else {
                $named[$key] = $value;
            }
        }
        $stmt = $this->statement();
        try {
            return $stmt->execute($named);
        } catch (\PDOException $e) {
            error_log('SQL FAILED: ' . $this->raw . ' -> ' . self::translate($this->raw) . ' -> ' . $e->getMessage());
            throw $e;
        }
    }

    #[\ReturnTypeWillChange]
    public function fetch(int $mode = \PDO::FETCH_DEFAULT, int $cursorOrientation = \PDO::FETCH_ORI_NEXT, int $cursorOffset = 0): mixed
    {
        return $this->statement()->fetch($mode === \PDO::FETCH_DEFAULT ? \PDO::FETCH_ASSOC : $mode);
    }
    #[\ReturnTypeWillChange]
    public function fetchAll(int $mode = \PDO::FETCH_DEFAULT, mixed ...$args): array
    {
        return $this->statement()->fetchAll($mode === \PDO::FETCH_DEFAULT ? \PDO::FETCH_ASSOC : $mode);
    }
    #[\ReturnTypeWillChange]
    public function fetchColumn(int $column = 0): mixed { return $this->statement()->fetchColumn($column); }
    #[\ReturnTypeWillChange]
    public function rowCount(): int { return $this->statement()?->rowCount() ?? 0; }
}

final class MysqlShimPDO extends \PDO
{
    private \PDO $pdo;

    #[\ReturnTypeWillChange]
    public function __construct(mixed $dsn = null, mixed $user = null, mixed $pass = null, mixed $opts = null)
    {
        // Deliberately skip parent::__construct(): no MySQL driver exists here.
        $sqlitePath = is_string($dsn) && $dsn !== '' && !str_contains($dsn, ':')
            ? $dsn
            : sys_get_temp_dir() . '/bmm-shim.sqlite';
        if (!is_dir(dirname($sqlitePath))) {
            @mkdir(dirname($sqlitePath), 0775, true);
        }
        $this->pdo = new \PDO('sqlite:' . $sqlitePath, null, null, [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ]);
        $this->pdo->exec('PRAGMA foreign_keys = OFF');
    }

    #[\ReturnTypeWillChange]
    public function prepare(string $sql, array $options = []): MysqlShimStatement
    {
        return new MysqlShimStatement($this->pdo, $sql);
    }
    #[\ReturnTypeWillChange]
    public function exec(string $sql): int|false
    {
        if (preg_match('/^\s*SET\s/i', $sql)) {
            return 0;
        }
        $sql = MysqlShimStatement::translate($sql);
        if (trim($sql) === '' || trim($sql) === ')') {
            return 0;
        }
        try {
            return (int) $this->pdo->exec($sql);
        } catch (\PDOException $e) {
            error_log("EXEC FAILED: {$sql} -> " . $e->getMessage());
            throw $e;
        }
    }
    #[\ReturnTypeWillChange]
    public function lastInsertId(?string $name = null): string|false { return $this->pdo->lastInsertId(); }
    #[\ReturnTypeWillChange]
    public function inTransaction(): bool { return $this->pdo->inTransaction(); }
    #[\ReturnTypeWillChange]
    public function beginTransaction(): bool { return $this->pdo->beginTransaction(); }
    #[\ReturnTypeWillChange]
    public function commit(): bool { return $this->pdo->commit(); }
    #[\ReturnTypeWillChange]
    public function rollBack(): bool { return $this->pdo->rollBack(); }
    #[\ReturnTypeWillChange]
    public function setAttribute(int $attribute, mixed $value): bool { return true; }
    #[\ReturnTypeWillChange]
    public function getAttribute(int $attribute): mixed { return null; }
}

