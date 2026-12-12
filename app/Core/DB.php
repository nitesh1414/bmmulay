<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

/**
 * Thin PDO wrapper around MySQL.
 *
 *   DB::run('SELECT * FROM posts WHERE status = ?', ['published'])
 *   DB::get('...'), DB::all('...'), DB::value('...'), DB::insert(), DB::update(),
 *   DB::delete(), DB::paginate()
 */
final class DB
{
    private static ?PDO $pdo = null;
    private static array $log = [];

    public static function connect(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        // Development preview hook: the bundled tools/preview server runs the real
        // application against SQLite. Production always uses MySQL below.
        if (defined('BMM_PREVIEW_SQLITE') && BMM_PREVIEW_SQLITE) {
            self::$pdo = new PDO('sqlite:' . BMM_ROOT . '/database/preview.sqlite', null, null, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
            return self::$pdo;
        }

        $cfg = config('db');
        if (!empty($cfg['socket'])) {
            $dsn = "mysql:unix_socket={$cfg['socket']};dbname={$cfg['name']};charset={$cfg['charset']}";
        } else {
            $dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['name']};charset={$cfg['charset']}";
        }

        try {
            self::$pdo = new PDO($dsn, (string) $cfg['user'], (string) $cfg['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            self::$pdo->exec("SET sql_mode='STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION'");
            self::$pdo->exec("SET time_zone = '+05:30'");
        } catch (PDOException $e) {
            throw new PDOException(
                'Database connection failed. Check config/config.php. (' . $e->getMessage() . ')',
                (int) $e->getCode()
            );
        }

        return self::$pdo;
    }

    /** Allow the installer / tests to inject a connection (e.g. an in-memory SQLite). */
    public static function useConnection(PDO $pdo): void
    {
        self::$pdo = $pdo;
    }

    public static function pdo(): PDO
    {
        return self::connect();
    }

    public static function run(string $sql, array $params = []): \PDOStatement
    {
        $start = microtime(true);
        $statement = self::connect()->prepare($sql);
        try {
            if (self::hasNamedPlaceholders($params)) {
                // MySQL runs with ATTR_EMULATE_PREPARES = false, so an array of
                // named values has to be bound explicitly. Passing it straight to
                // execute() leaves the placeholders unbound.
                foreach ($params as $key => $value) {
                    $statement->bindValue(
                        is_int($key) ? $key + 1 : ':' . ltrim((string) $key, ':'),
                        $value,
                        self::paramType($value)
                    );
                }
                $statement->execute();
            } else {
                $statement->execute(array_values($params));
            }
        } catch (\PDOException $e) {
            error_log('[bmm] ' . $e->getMessage() . ' — ' . preg_replace('/\s+/', ' ', $sql));
            throw $e;
        }
        if (config('app.debug')) {
            self::$log[] = ['sql' => $sql, 'time' => round((microtime(true) - $start) * 1000, 2)];
        }
        return $statement;
    }

    /** True when at least one parameter is keyed by name (":name" style). */
    private static function hasNamedPlaceholders(array $params): bool
    {
        foreach (array_keys($params) as $key) {
            if (is_string($key)) {
                return true;
            }
        }
        return false;
    }

    private static function paramType(mixed $value): int
    {
        return match (true) {
            is_int($value)  => PDO::PARAM_INT,
            is_bool($value) => PDO::PARAM_BOOL,
            is_null($value) => PDO::PARAM_NULL,
            default         => PDO::PARAM_STR,
        };
    }

    public static function get(string $sql, array $params = []): ?array
    {
        $row = self::run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function all(string $sql, array $params = []): array
    {
        return self::run($sql, $params)->fetchAll();
    }

    public static function value(string $sql, array $params = []): mixed
    {
        $value = self::run($sql, $params)->fetchColumn();
        return $value === false ? null : $value;
    }

    public static function insert(string $table, array $data): int
    {
        $columns = array_keys($data);
        $placeholders = array_map(static fn (string $c): string => ':' . $c, $columns);
        $sql = sprintf(
            'INSERT INTO `%s` (`%s`) VALUES (%s)',
            $table,
            implode('`, `', $columns),
            implode(', ', $placeholders)
        );
        self::run($sql, $data);
        return (int) self::connect()->lastInsertId();
    }

    public static function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $sets = implode(', ', array_map(static fn (string $c): string => "`$c` = :$c", array_keys($data)));
        $sql = "UPDATE `$table` SET $sets WHERE $where";
        return self::run($sql, array_merge($data, $whereParams))->rowCount();
    }

    public static function delete(string $table, string $where, array $params = []): int
    {
        return self::run("DELETE FROM `$table` WHERE $where", $params)->rowCount();
    }

    public static function transaction(callable $callback): mixed
    {
        $pdo = self::connect();
        $pdo->beginTransaction();
        try {
            $result = $callback($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Paginate a query.
     *
     * @return array{items: array, total: int, page: int, per_page: int, pages: int}
     */
    public static function paginate(string $sql, array $params = [], int $perPage = 9, int $page = 1): array
    {
        $perPage = max(1, $perPage);
        $page = max(1, $page);

        $countSql = 'SELECT COUNT(*) FROM (' . $sql . ') AS counted';
        $total = (int) self::value($countSql, $params);

        $offset = ($page - 1) * $perPage;
        $items = self::all($sql . ' LIMIT ' . $perPage . ' OFFSET ' . $offset, $params);

        return [
            'items'    => $items,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
            'pages'    => max(1, (int) ceil($total / $perPage)),
        ];
    }

    public static function log(): array
    {
        return self::$log;
    }

    public static function tableExists(string $table): bool
    {
        try {
            self::value('SELECT 1 FROM `' . $table . '` LIMIT 1');
            return true;
        } catch (PDOException) {
            return false;
        }
    }
}
