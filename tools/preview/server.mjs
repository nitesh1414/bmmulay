/**
 * Local preview server for the PHP CMS (development only).
 *
 * Serves the real PHP application through PHP-WASM with a SQLite-backed
 * config so the design and flows can be checked without a MySQL install.
 *
 *   node tools/preview/server.mjs        → http://0.0.0.0:8080
 */
import http from 'node:http';
import fs from 'node:fs';
import path from 'node:path';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { PHP } from '@php-wasm/universal';
import { loadNodeRuntime, useHostFilesystem } from '@php-wasm/node';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const PORT = Number(process.env.PORT || 8080);

const MIME = {
  '.html': 'text/html; charset=utf-8', '.css': 'text/css; charset=utf-8',
  '.js': 'application/javascript; charset=utf-8', '.json': 'application/json',
  '.webmanifest': 'application/manifest+json', '.png': 'image/png', '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg', '.webp': 'image/webp', '.svg': 'image/svg+xml', '.ico': 'image/x-icon',
  '.woff2': 'font/woff2', '.xml': 'application/xml; charset=utf-8', '.txt': 'text/plain; charset=utf-8',
  '.php': 'text/plain; charset=utf-8',
};

const php = new PHP(await loadNodeRuntime('8.3', { emscriptenOptions: { processId: 4242 } }));
useHostFilesystem(php);

let freshSession = false;

function randomSessionId() {
  return Array.from({ length: 26 }, () => 'abcdefghijklmnopqrstuvwxyz0123456789'[Math.floor(Math.random() * 36)]).join('');
}

/** Session cookie name from config/config.php (app.session_name), bmm_session by default. */
let cachedSessionName = null;
function readSessionName() {
  if (cachedSessionName) return cachedSessionName;
  cachedSessionName = 'bmm_session';
  try {
    const config = readFileSync(path.join(ROOT, 'config/config.php'), 'utf8');
    const match = config.match(/'session_name'\s*=>\s*'([^']+)'/);
    if (match) cachedSessionName = match[1];
  } catch {
    /* fall back to the default above */
  }
  return cachedSessionName;
}

const server = http.createServer(async (req, res) => {
  const started = Date.now();
  const url = new URL(req.url, `http://${req.headers.host}`);

  // Serve static files directly
  const ext = path.extname(url.pathname);
  if (ext && ext !== '.php' && !url.pathname.startsWith('/admin')) {
    const filePath = path.join(ROOT, decodeURIComponent(url.pathname));
    if (filePath.startsWith(ROOT) && fs.existsSync(filePath) && fs.statSync(filePath).isFile()) {
      res.writeHead(200, {
        'Content-Type': MIME[ext] || 'application/octet-stream',
        'Cache-Control': 'no-store',
      });
      fs.createReadStream(filePath).pipe(res);
      return;
    }
  }

  // Collect the body as bytes: php-wasm needs a Uint8Array for multipart
  // uploads to reach $_FILES intact.
  const chunks = [];
  for await (const chunk of req) chunks.push(chunk);
  const body = Buffer.concat(chunks);

  const headers = {};
  for (const [key, value] of Object.entries(req.headers)) {
    if (key === 'content-length' || key === 'host') continue;
    headers[key] = Array.isArray(value) ? value.join(', ') : value;
  }
  headers['host'] = req.headers.host || 'localhost';

  // The PHP-WASM runtime is shared between requests, so the session id has to
  // come from the browser cookie. The cookie name is the one configured for the
  // app (`app.session_name`, bmm_session by default) — hardcoding PHPSESSID here
  // made the server hand back a session id the app then never read, so logins
  // silently failed to stick.
  const cookieHeader = req.headers.cookie || '';
  const sessionName = readSessionName();
  const sidMatch = cookieHeader.match(new RegExp('(?:^|;\\s*)' + sessionName + '=([^;]+)'));
  const sessionId = sidMatch ? sidMatch[1] : randomSessionId();

  // A visitor without one gets a freshly generated id, and the response carries
  // that cookie back to the browser.
  if (!sidMatch) freshSession = true;

  // php-wasm rewrites SCRIPT_NAME / DOCUMENT_ROOT to match relativeUri after
  // the `env` below is applied, which would make the app think it is installed
  // in a subdirectory and 404 every route. The real entry script is index.php
  // at the project root, so assert that inside the script, where it sticks.
  const script = '<?php ' +
    'session_name(' + JSON.stringify(sessionName) + '); ' +
    'if (session_status() === PHP_SESSION_NONE) { session_id(' + JSON.stringify(sessionId) + '); } ' +
    '$_SERVER["SCRIPT_NAME"] = "/index.php"; ' +
    '$_SERVER["SCRIPT_FILENAME"] = ' + JSON.stringify(ROOT + '/index.php') + '; ' +
    '$_SERVER["DOCUMENT_ROOT"] = ' + JSON.stringify(ROOT) + '; ' +
    'require ' + JSON.stringify(ROOT + '/config/preview-bootstrap.php') + '; ' +
    '\\App\\Core\\Router::dispatch();';

  let result;
  try {
    result = await php.run({
      code: script,
      relativeUri: url.pathname + url.search,
      method: req.method,
      headers,
      body,
      env: {
        REQUEST_URI: url.pathname + url.search,
        REQUEST_METHOD: req.method,
        QUERY_STRING: url.search.replace(/^\?/, ''),
        HTTP_HOST: req.headers.host || 'localhost',
        SERVER_NAME: 'localhost',
        SERVER_PORT: String(PORT),
        REMOTE_ADDR: '127.0.0.1',
        SCRIPT_NAME: '/index.php',
        DOCUMENT_ROOT: ROOT,
        HTTPS: '',
      },
    });
  } catch (error) {
    res.writeHead(500, { 'Content-Type': 'text/plain' });
    res.end('PHP-WASM error: ' + error.message + '\n' + (error.stack || ''));
    return;
  }

  const outHeaders = {};
  for (const [key, values] of Object.entries(result.headers || {})) {
    const lower = key.toLowerCase();
    if (lower === 'set-cookie') {
      // PHP issues its own session id; pass the cookie through untouched.
      outHeaders['set-cookie'] = values;
      continue;
    }
    if (['content-length', 'transfer-encoding', 'connection', 'content-encoding'].includes(lower)) continue;
    outHeaders[key] = values.join(', ');
  }
  outHeaders['x-preview-time'] = String(Date.now() - started);

  if (result.errors) {
    console.error('[php stderr]', result.errors.slice(0, 4000));
  }

  // Make sure a first-time visitor always receives a session cookie, even if
  // PHP did not emit one (session_start() only sends a cookie on a new id).
  if (freshSession) {
    const issued = [].concat(outHeaders['set-cookie'] || []).some((v) => String(v).startsWith(sessionName + '='));
    if (!issued) {
      outHeaders['set-cookie'] = [sessionName + '=' + sessionId + '; path=/; HttpOnly; SameSite=Lax'];
    }
    freshSession = false;
  }
  res.writeHead(result.httpStatusCode || 200, outHeaders);
  res.end(Buffer.from(result.bytes));
});

server.listen(PORT, '0.0.0.0', () => {
  console.log(`Preview server on http://0.0.0.0:${PORT}`);
});
