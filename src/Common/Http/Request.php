<?php

declare(strict_types=1);

namespace SuperDash\Common\Http;

class Request
{
    private array $params = [];

    public function __construct(
        private readonly string $method,
        private readonly string $uri,
        private readonly array  $query,
        private readonly array  $body,
        private readonly array  $server,
        private readonly array  $cookies,
        private readonly array  $files,
    ) {}

    public static function fromGlobals(): self
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        return new self(
            method:  strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'),
            uri:     '/' . ltrim($uri ?? '/', '/'),
            query:   $_GET,
            body:    $_POST,
            server:  $_SERVER,
            cookies: $_COOKIE,
            files:   $_FILES,
        );
    }

    public function method(): string { return $this->method; }
    public function path(): string   { return $this->uri; }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    public function all(): array
    {
        return array_merge($this->query, $this->body);
    }

    public function cookie(string $key, mixed $default = null): mixed
    {
        return $this->cookies[$key] ?? $default;
    }

    public function server(string $key, mixed $default = null): mixed
    {
        return $this->server[$key] ?? $default;
    }

    public function ip(): string
    {
        return $this->server('HTTP_X_FORWARDED_FOR',
               $this->server('REMOTE_ADDR', '127.0.0.1'));
    }

    public function param(string $key, mixed $default = null): mixed
    {
        return $this->params[$key] ?? $default;
    }

    public function setParams(array $params): void
    {
        $this->params = $params;
    }

    public function isPost(): bool  { return $this->method === 'POST'; }
    public function isGet(): bool   { return $this->method === 'GET'; }

    public function header(string $key): ?string
    {
        $normalized = 'HTTP_' . strtoupper(str_replace('-', '_', $key));
        return $this->server[$normalized] ?? null;
    }
}
