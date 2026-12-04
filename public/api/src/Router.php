<?php

declare(strict_types=1);

namespace Ardson;

/**
 * Tiny pattern router. Patterns use {name} placeholders, e.g.
 * /v1/admin/seafarers/{id}/cv
 */
final class Router
{
    /** @var array<string,mixed> */
    private array $config;

    /** @var list<array{method:string,regex:string,keys:list<string>,handler:callable,opts:array<string,mixed>}> */
    private array $routes = [];

    /** @param array<string,mixed> $config */
    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /** @param array<string,mixed> $opts */
    public function add(string $method, string $pattern, callable $handler, array $opts = []): void
    {
        $keys = [];
        $regex = preg_replace_callback(
            '#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#',
            static function (array $m) use (&$keys): string {
                $keys[] = $m[1];
                return '(?P<' . $m[1] . '>[^/]+)';
            },
            $pattern
        );

        $this->routes[] = [
            'method' => strtoupper($method),
            'regex' => '#^' . $regex . '/?$#',
            'keys' => $keys,
            'handler' => $handler,
            'opts' => $opts,
        ];
    }

    /** @param array<string,mixed> $opts */
    public function get(string $pattern, callable $handler, array $opts = []): void
    {
        $this->add('GET', $pattern, $handler, $opts);
    }

    /** @param array<string,mixed> $opts */
    public function post(string $pattern, callable $handler, array $opts = []): void
    {
        $this->add('POST', $pattern, $handler, $opts);
    }

    /** @param array<string,mixed> $opts */
    public function patch(string $pattern, callable $handler, array $opts = []): void
    {
        $this->add('PATCH', $pattern, $handler, $opts);
    }

    /** @param array<string,mixed> $opts */
    public function delete(string $pattern, callable $handler, array $opts = []): void
    {
        $this->add('DELETE', $pattern, $handler, $opts);
    }

    /**
     * Central authorization map. Route closures stay small; every admin
     * mutation is checked even if a new route forgets an explicit `perm`.
     */
    private static function requiresSuperAdmin(string $path): bool
    {
        return (bool) preg_match('#^/v1/admin/(users|roles|backups|logs)(?:/|$)#', '/' . ltrim($path, '/'));
    }

    private static function permissionFor(string $method, string $path): ?string
    {
        $method = strtoupper($method);
        $path = '/' . ltrim($path, '/');

        if (preg_match('#^/v1/admin/(users|roles)(?:/|$)#', $path)) {
            return 'users.manage';
        }
        if (preg_match('#^/v1/admin/backups(?:/|$)#', $path)) {
            return 'backup.manage';
        }
        if (preg_match('#^/v1/admin/logs(?:/|$)#', $path)) {
            return 'logs.view';
        }
        if (preg_match('#^/v1/admin/subscribers(?:/|$)#', $path)) {
            return 'newsletter.manage';
        }
        if (preg_match('#^/v1/admin/uploads/job-photo(?:/|$)#', $path)) {
            return 'jobs.manage';
        }
        if (preg_match('#^/v1/admin/(settings|hero-slides|uploads/hero(?:-url)?)(?:/|$)#', $path)) {
            return 'settings.manage';
        }
        if (preg_match('#^/v1/admin/jobs(?:/|$)#', $path) && $method !== 'GET') {
            return 'jobs.manage';
        }
        if (preg_match('#^/v1/admin/seafarers(?:/|$)#', $path)) {
            return str_ends_with($path, '/cv') ? 'seafarers.manage' : ($method === 'GET' ? null : 'seafarers.manage');
        }
        if (preg_match('#^/v1/admin/crew-requests(?:/|$)#', $path) && $method !== 'GET') {
            return 'requests.manage';
        }
        if (preg_match('#^/v1/admin/contacts(?:/|$)#', $path) && $method !== 'GET') {
            return 'contacts.manage';
        }
        if (preg_match('#^/v1/admin/insights(?:/|$)#', $path) && $method !== 'GET') {
            return 'insights.manage';
        }

        return null;
    }

    public function dispatch(string $method, string $path): void
    {
        $request = new Request($this->config);

        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }

            $params = [];
            foreach ($route['keys'] as $key) {
                $params[$key] = isset($matches[$key]) ? rawurldecode((string) $matches[$key]) : '';
            }

            $opts = $route['opts'];

            if (!empty($opts['limit'])) {
                $limit = (array) $opts['limit'];
                $max = (int) ($limit['max'] ?? 20);
                $window = (int) ($limit['window'] ?? 600);
                $bucket = (string) ($limit['bucket'] ?? $route['method'] . ' ' . $path);
                if (!RateLimiter::hit($bucket, $request->ip(), $max, $window)) {
                    header('Retry-After: ' . $window);
                    Response::fail('Too many submissions. Please try again later.', 429);
                }
            }

            if (!empty($opts['auth'])) {
                Auth::requireToken($this->config);
            }

            if (self::requiresSuperAdmin($path)) {
                Auth::requireSuperAdmin();
            }

            $permission = $opts['perm'] ?? self::permissionFor($method, $path);
            if (!empty($permission)) {
                Auth::requirePermission($permission);
            }

            ($route['handler'])($params, $request);
            return;
        }

        Response::fail('Not found', 404);
    }
}
