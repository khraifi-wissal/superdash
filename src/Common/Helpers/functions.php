<?php

declare(strict_types=1);

use SuperDash\Common\Security\Sanitizer;
use SuperDash\Common\Http\Response;

/**
 * Escape a string for HTML output (alias for Sanitizer::e).
 * Usage in views: <?= e($user['name']) ?>
 */
function e(?string $value): string
{
    return Sanitizer::e($value);
}

/**
 * Generate URL for a named path (simple prefix helper).
 */
function url(string $path): string
{
    $base = rtrim($_ENV['APP_URL'] ?? '', '/');
    return $base . '/' . ltrim($path, '/');
}

/**
 * Dump and die — debug helper (disabled in production).
 */
function dd(mixed ...$args): never
{
    if (($_ENV['APP_DEBUG'] ?? 'false') !== 'true') {
        die();
    }
    echo '<pre style="margin:1rem;background:#1e293b;color:#f1f5f9;padding:1rem;border-radius:8px;font-size:13px;overflow:auto">';
    foreach ($args as $arg) {
        var_dump($arg);
    }
    echo '</pre>';
    exit;
}

/**
 * Get a config value.
 * Usage: config('auth.refresh_token_ttl')
 */
function config(string $key, mixed $default = null): mixed
{
    static $cache = [];
    [$file, $setting] = array_pad(explode('.', $key, 2), 2, null);

    if (!isset($cache[$file])) {
        $path = dirname(__DIR__, 3) . "/config/{$file}.php";
        $cache[$file] = file_exists($path) ? require $path : [];
    }

    return $setting !== null ? ($cache[$file][$setting] ?? $default) : ($cache[$file] ?? $default);
}

/**
 * Base path helper.
 */
function base_path(string $path = ''): string
{
    return dirname(__DIR__, 3) . ($path ? DIRECTORY_SEPARATOR . ltrim($path, '/\\') : '');
}

/**
 * Views path helper.
 */
function view_path(string $view): string
{
    $view = str_replace('.', '/', $view);
    return base_path("resources/views/{$view}.php");
}

/**
 * Render a view file with extracted data.
 */
function view(string $viewRelPath, array $data = []): void
{
    Response::view(base_path("resources/views/{$viewRelPath}.php"), $data);
}

/**
 * Redirect helper.
 */
function redirect(string $url, int $status = 302): never
{
    Response::redirect($url, $status);
}

/**
 * Return currently authenticated user from session or null.
 * @return array<string,mixed>|null
 */
function auth(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Check if user is authenticated.
 */
function isAuthenticated(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Check if authenticated user has a role.
 */
function hasRole(string $role): bool
{
    $roles = $_SESSION['roles'] ?? [];
    return in_array($role, $roles, true);
}
