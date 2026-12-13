<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Small regex-free router with named parameters.
 *
 *   Router::get('/blog/{slug}', [BlogController::class, 'show']);
 *   Router::post('/admin/login', [AuthController::class, 'login']);
 */
final class Router
{
    /** @var array<int, array{method: string, pattern: string, handler: callable|array, name: ?string}> */
    private static array $routes = [];

    public static function get(string $pattern, callable|array $handler, ?string $name = null): void
    {
        self::add('GET', $pattern, $handler, $name);
    }

    public static function post(string $pattern, callable|array $handler, ?string $name = null): void
    {
        self::add('POST', $pattern, $handler, $name);
    }

    public static function any(string $pattern, callable|array $handler, ?string $name = null): void
    {
        foreach (['GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
            self::add($method, $pattern, $handler, $name);
        }
    }

    public static function add(string $method, string $pattern, callable|array $handler, ?string $name = null): void
    {
        self::$routes[] = [
            'method'  => strtoupper($method),
            'pattern' => '/' . trim($pattern, '/'),
            'handler' => $handler,
            'name'    => $name,
        ];
    }

    /**
     * The current request path with the install directory removed.
     *
     * The app may live in a subdirectory (…/LIVEpro/bmmulay), and the rewrite
     * hands us REQUEST_URI unchanged, so "/LIVEpro/bmmulay/blog" has to become
     * "/blog" before it can match a route. REDIRECT_URL / PHP_SELF are used as
     * a fallback for setups where mod_rewrite sets REQUEST_URI differently.
     */
    private static function path(): string
    {
        $uri = rawurldecode((string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'));
        $base = site_base_path();

        if ($base !== '') {
            if ($uri === $base) {
                $uri = '/';
            } elseif (str_starts_with($uri, $base . '/')) {
                $uri = substr($uri, strlen($base));
            }
        }

        return '/' . trim($uri, '/');
    }

    public static function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = self::path();

        // Allow method spoofing for HTML forms: <input name="_method" value="DELETE">
        if ($method === 'POST' && !empty($_POST['_method'])) {
            $method = strtoupper((string) $_POST['_method']);
        }

        foreach (self::$routes as $route) {
            if ($route['method'] !== $method && !($route['method'] === 'GET' && $method === 'HEAD')) {
                continue;
            }
            $params = self::match($route['pattern'], $path);
            if ($params === null) {
                continue;
            }
            self::invoke($route['handler'], $params);
            return;
        }

        http_response_code(404);
        View::render('errors/404', ['title' => 'Page not found'], 'layouts/site');
    }

    /** @return array<string, string>|null */
    private static function match(string $pattern, string $path): ?array
    {
        $paramNames = [];
        $regex = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', static function (array $m) use (&$paramNames): string {
            $paramNames[] = $m[1];
            return '([^/]+)';
        }, $pattern);

        $regex = '#^' . $regex . '/?$#u';
        if (!preg_match($regex, $path, $matches)) {
            return null;
        }
        array_shift($matches);

        $params = [];
        foreach ($paramNames as $index => $name) {
            $params[$name] = $matches[$index] ?? '';
        }
        return $params;
    }

    public static function invoke(callable|array $handler, array $params): void
    {
        if (is_array($handler) && is_string($handler[0])) {
            $controller = new $handler[0]();
            $method = $handler[1];
            $controller->$method(...array_values($params));
            return;
        }
        $handler(...array_values($params));
    }
}
