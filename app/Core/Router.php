<?php

declare(strict_types=1);

namespace App\Core;

use ReflectionClass;
use ReflectionMethod;

class Router
{
    private string $controllerDir;

    public function __construct(?string $controllerDir = null)
    {
        $this->controllerDir = $controllerDir ?? (APPROOT . '/app/controllers');
    }

    /**
     * Parse raw URL query string into sanitized segments.
     *
     * @return list<string>
     */
    public static function parseUrl(?string $rawUrl): array
    {
        if ($rawUrl === null) {
            return [];
        }

        $trimmed = trim($rawUrl, "/ \t\n\r\0\x0B");
        if ($trimmed === '') {
            return [];
        }

        $segments = explode('/', $trimmed);
        return array_values(array_filter($segments, static fn (string $s): bool => $s !== ''));
    }

    public function dispatch(?string $rawUrl): void
    {
        $segments = self::parseUrl($rawUrl);
        $controllerSegment = $segments[0] ?? 'Home';

        $controllerClass = $this->resolveControllerClass($controllerSegment);
        if ($controllerClass === null) {
            $this->abort(404, 'Page not found.');
            return;
        }

        $controller = new $controllerClass();
        $methodSegment = $segments[1] ?? 'index';
        $methodName = $this->resolvePublicMethod($controller, $methodSegment);

        if ($methodName === null) {
            $this->abort(404, 'Page not found.');
            return;
        }

        $params = array_slice($segments, 2);
        $reflection = new ReflectionMethod($controller, $methodName);
        if (count($params) < $reflection->getNumberOfRequiredParameters()) {
            $this->abort(404, 'Missing required route parameters.');
            return;
        }

        $reflection->invokeArgs($controller, $params);
    }

    private function resolveControllerClass(string $segment): ?string
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $segment)) {
            return null;
        }

        $files = glob($this->controllerDir . '/*.php') ?: [];
        foreach ($files as $file) {
            $base = pathinfo($file, PATHINFO_FILENAME);
            if (strcasecmp($base, $segment) === 0) {
                $fqcn = 'App\\Controllers\\' . $base;
                return class_exists($fqcn) ? $fqcn : null;
            }
        }

        return null;
    }

    private function resolvePublicMethod(object $controller, string $segment): ?string
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $segment) || str_starts_with($segment, '__')) {
            return null;
        }

        $reflection = new ReflectionClass($controller);
        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->class === Controller::class || str_starts_with($method->name, '__')) {
                continue;
            }
            if (strcasecmp($method->name, $segment) === 0) {
                return $method->name;
            }
        }

        return null;
    }

    private function abort(int $code, string $message): void
    {
        http_response_code($code);
        $errorView = APPROOT . '/app/views/errors/error.php';
        if (is_file($errorView)) {
            $data = ['code' => $code, 'message' => $message, 'title' => (string) $code];
            require $errorView;
            return;
        }
        echo htmlspecialchars((string) $code . ' - ' . $message, ENT_QUOTES, 'UTF-8');
    }
}
