<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var list<array{method:string,regex:string,handler:array|callable,middleware:list<callable>}> */
    private array $routes = [];
    private string $prefix = '';
    /** @var list<callable> */
    private array $middleware = [];

    public function get(string $path, array|callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array|callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    /** @param list<callable> $middleware */
    public function group(string $prefix, array $middleware, callable $define): void
    {
        $prevPrefix = $this->prefix;
        $prevMiddleware = $this->middleware;
        $this->prefix .= $prefix;
        $this->middleware = array_merge($this->middleware, $middleware);
        $define($this);
        $this->prefix = $prevPrefix;
        $this->middleware = $prevMiddleware;
    }

    /** @return array{handler: array|callable, params: array<string,string>, middleware: list<callable>}|null */
    public function match(string $method, string $path): ?array
    {
        $path = $this->normalize($path);
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method || !preg_match($route['regex'], $path, $m)) {
                continue;
            }
            $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            return ['handler' => $route['handler'], 'params' => $params, 'middleware' => $route['middleware']];
        }
        return null;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = (string) parse_url($uri, PHP_URL_PATH);
        $found = $this->match($method, $path);
        if ($found === null) {
            throw new HttpException(404, 'Not found');
        }
        foreach ($found['middleware'] as $mw) {
            $mw();
        }
        $handler = $found['handler'];
        if (is_array($handler)) {
            $handler = [new $handler[0](), $handler[1]];
        }
        $out = $handler(...$found['params']);
        if (is_string($out)) {
            echo $out;
        }
    }

    private function add(string $method, string $path, array|callable $handler): void
    {
        $parts = preg_split('#(\{\w+\})#', $this->normalize($this->prefix . $path), -1, PREG_SPLIT_DELIM_CAPTURE);
        $pattern = '';
        foreach ($parts as $part) {
            $pattern .= preg_match('#^\{(\w+)\}$#', $part, $pm) ? '(?P<' . $pm[1] . '>[0-9]+)' : preg_quote($part, '#');
        }
        $this->routes[] = [
            'method' => $method,
            'regex' => '#^' . $pattern . '$#',
            'handler' => $handler,
            'middleware' => $this->middleware,
        ];
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path;
    }
}
