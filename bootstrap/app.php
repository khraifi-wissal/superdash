<?php

declare(strict_types=1);

/**
 * Application Bootstrap
 * Loads environment, config, starts session, boots router.
 */

use Dotenv\Dotenv;
use SuperDash\Common\Http\Router;
use SuperDash\Common\Http\Request;

// ─── Load .env ───────────────────────────────────────────────────────────────
$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();
$dotenv->required(['APP_SECRET', 'DB_HOST', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD']);

// ─── Error handling ──────────────────────────────────────────────────────────
$isDebug = ($_ENV['APP_DEBUG'] ?? 'false') === 'true';

set_exception_handler(function (Throwable $e) use ($isDebug): void {
    http_response_code(500);
    if ($isDebug) {
        echo '<pre style="margin:2rem;font-family:monospace">';
        echo '<strong>' . get_class($e) . '</strong>: ' . htmlspecialchars($e->getMessage()) . "\n\n";
        echo htmlspecialchars($e->getTraceAsString());
        echo '</pre>';
    } else {
        require dirname(__DIR__) . '/resources/views/errors/500.php';
    }
});

error_reporting($isDebug ? E_ALL : 0);
ini_set('display_errors', $isDebug ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', dirname(__DIR__) . '/storage/logs/app.log');

// ─── Session ─────────────────────────────────────────────────────────────────
$sessionLifetime = (int)($_ENV['SESSION_LIFETIME'] ?? 900);
$secureCookie    = ($_ENV['SESSION_SECURE_COOKIE'] ?? 'false') === 'true';

$sessionSavePath = dirname(__DIR__) . '/storage/sessions';
if (!is_dir($sessionSavePath)) {
    mkdir($sessionSavePath, 0755, true);
}
session_save_path($sessionSavePath);

session_set_cookie_params([
    'lifetime' => 0,              // browser session (refresh token handles persistence)
    'path'     => '/',
    'domain'   => '',
    'secure'   => $secureCookie,
    'httponly' => true,
    'samesite' => 'Strict',
]);
ini_set('session.gc_maxlifetime', (string)$sessionLifetime);
ini_set('session.use_strict_mode', '1');

session_start();

// ─── Routes ──────────────────────────────────────────────────────────────────
$router  = new Router();
$request = Request::fromGlobals();

require dirname(__DIR__) . '/routes/web.php';

$router->dispatch($request);
