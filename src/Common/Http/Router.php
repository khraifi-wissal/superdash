<?php

declare(strict_types=1);

namespace SuperDash\Common\Http;

use SuperDash\Common\Http\Request;
use SuperDash\Common\Http\Response;

class Router
{
    /** @var array<array{method:string,pattern:string,handler:callable,middleware:array}> */
    private array $routes = [];

    /** @var array<callable> Current middleware stack */
    private array $groupMiddleware = [];

    // ─── Route registration ────────────────────────────────────────────────

    public function get(string $path, array|callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array|callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function group(array $options, callable $callback): void
    {
        $prevMiddleware        = $this->groupMiddleware;
        $this->groupMiddleware = array_merge($this->groupMiddleware, $options['middleware'] ?? []);
        $callback($this);
        $this->groupMiddleware = $prevMiddleware;
    }

    private function add(string $method, string $path, array|callable $handler): void
    {
        $this->routes[] = [
            'method'     => $method,
            'pattern'    => $this->toRegex($path),
            'handler'    => $handler,
            'middleware' => $this->groupMiddleware,
            'path'       => $path,
        ];
    }

    // ─── Dispatch ─────────────────────────────────────────────────────────

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $uri    = $request->path();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (!preg_match($route['pattern'], $uri, $matches)) {
                continue;
            }

            // Extract named params
            $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);
            $request->setParams($params);

            // Run middleware chain → handler
            $handler = $this->buildHandlerChain($route['middleware'], $route['handler'], $request);
            $handler();
            return;
        }

        // No route matched
        http_response_code(404);
        require dirname(__DIR__, 3) . '/resources/views/errors/404.php';
    }

    // ─── Middleware pipeline ───────────────────────────────────────────────

    private function buildHandlerChain(array $middleware, array|callable $handler, Request $request): callable
    {
        // Innermost = actual controller
        $core = function () use ($handler, $request): void {
            if (is_array($handler)) {
                [$controllerClass, $method] = $handler;
                (new $controllerClass())->{$method}($request);
            } else {
                $handler($request);
            }
        };

        // Wrap middleware in reverse order (onion model)
        foreach (array_reverse($middleware) as $mw) {
            $next = $core;
            $core = function () use ($mw, $request, $next): void {
                (is_object($mw) ? $mw : new $mw())->handle($request, $next);
            };
        }

        return $core;
    }

    // ─── Helpers ──────────────────────────────────────────────────────────

    private function toRegex(string $path): string
    {
        // Convert :param and {param} to named capture groups
        $pattern = preg_replace('/\{(\w+)\}|:(\w+)/', '(?P<$1$2>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
}
