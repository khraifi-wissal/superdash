<?php

declare(strict_types=1);

namespace SuperDash\Common\Http;

class Response
{
    public static function redirect(string $url, int $status = 302): never
    {
        header('Location: ' . $url, true, $status);
        exit;
    }

    public static function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function view(string $viewPath, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        extract($data, EXTR_SKIP);
        require $viewPath;
    }

    public static function abort(int $status, string $message = ''): never
    {
        http_response_code($status);
        $viewFile = dirname(__DIR__, 3) . "/resources/views/errors/{$status}.php";
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "<h1>Error {$status}</h1><p>" . htmlspecialchars($message) . "</p>";
        }
        exit;
    }

    /**
     * Set a flash message in session (displayed once on next request).
     */
    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }

    /**
     * Consume and return flash messages.
     * @return array<string,string>
     */
    public static function getFlash(): array
    {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flash;
    }
}
