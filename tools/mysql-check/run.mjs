/**
 * Runs database/install.php through PHP-WASM with the MySQL PDO calls shimmed
 * onto SQLite. Development aid only — proves the installer's autoloading,
 * schema splitting and seed statements actually execute.
 *
 *   node tools/mysql-check/run.mjs           # fresh database
 *   node tools/mysql-check/run.mjs --keep    # re-run against the existing one
 */
import { PHP } from '@php-wasm/universal';
import { loadNodeRuntime, useHostFilesystem } from '@php-wasm/node';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const DB = ROOT + "/storage/mysql-check.sqlite";
const KEEP = process.argv.includes('--keep');
if (!KEEP && fs.existsSync(DB)) fs.unlinkSync(DB);

const php = new PHP(await loadNodeRuntime('8.3', { emscriptenOptions: { processId: 20261212 } }));
useHostFilesystem(php);

const bootstrap = `<?php
require ${JSON.stringify(ROOT + '/tools/mysql-check/mysql-shim.php')};
$GLOBALS['__shim'] = new MysqlShimPDO(${JSON.stringify(DB)});
`;

// Patch only the MySQL connection block; everything else stays the real code.
let source = fs.readFileSync(ROOT + '/database/install.php', 'utf8');
const lines = source.split('\n');
const start = lines.findIndex((l) => l.includes('Connect without a database first'));
const end = lines.findIndex((l, i) => i > start && l.trim() === '}' && lines[i - 1].includes('exit(1);'));
if (start < 0 || end < 0) {
  throw new Error('Could not locate the connection block in database/install.php');
}
const tryLine = start - 1; // the "try {" that opens the connection block
if (lines[tryLine].trim() !== 'try {') {
  throw new Error('Unexpected installer structure around the connection block');
}
lines.splice(tryLine, end - tryLine + 1,
  "    $db = $config['db'];",
  "    $pdo = $GLOBALS['__shim'];",
  "    DB::useConnection($pdo);",
  "    out('✓ Connected to MySQL database \"' . $db['name'] . '\".');");
source = lines.join('\n');
// The patched copy lives in storage/, so __DIR__ must be pinned to database/.
source = source.split('__DIR__').join(JSON.stringify(ROOT + '/database'));
fs.writeFileSync(ROOT + '/storage/install-check.php', source);

const script = `<?php
@ini_set('session.save_path', ${JSON.stringify(ROOT + '/storage/sessions')});
require ${JSON.stringify(ROOT + '/tools/mysql-check/mysql-shim.php')};
$GLOBALS['__shim'] = new MysqlShimPDO(${JSON.stringify(DB)});
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/database/install.php';
define('BMM_INSTALL_DIR', ${JSON.stringify(ROOT + '/database')});
$argv = [];
require ${JSON.stringify(ROOT + '/storage/install-check.php')};
`;

const result = await php.run({ code: script, relativeUri: '/database/install.php' });
console.log(result.text);
if (result.errors) console.error('STDERR:', result.errors.slice(0, 3000));
console.log('--- tables in', path.basename(DB), '---');
const report = `<?php
$pdo = new PDO('sqlite:' . ${JSON.stringify(DB)});
$rows = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
$total = 0;
foreach ($rows as $name) {
  $count = (int) $pdo->query('SELECT COUNT(*) FROM "' . $name . '"')->fetchColumn();
  $total += $count;
  printf("%-18s %4d rows\n", $name, $count);
}
printf("%-18s %4d rows, %d tables\n", 'TOTAL', $total, count($rows));
`;
const tables = await php.run({ code: report });
console.log(tables.text.trim());
if (tables.errors) console.error('table report error:', tables.errors);
