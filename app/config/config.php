<?php

declare(strict_types=1);

$rootPath = dirname(__DIR__, 2);
$envFile = $rootPath . DIRECTORY_SEPARATOR . '.env';

if (is_file($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $trimmed, 2);
        $key = trim($key);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        if ($key !== '' && !array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
        }
    }
}

$env = static fn (string $key, string $default = ''): string => (string) ($_ENV[$key] ?? getenv($key) ?: $default);

if (!defined('DB_HOST')) {
    define('DB_HOST', $env('DB_HOST', 'localhost'));
}
if (!defined('DB_USER')) {
    define('DB_USER', $env('DB_USER', 'root'));
}
if (!defined('DB_PASS')) {
    define('DB_PASS', $env('DB_PASS', ''));
}
if (!defined('DB_NAME')) {
    define('DB_NAME', $env('DB_NAME', 'mvc'));
}
if (!defined('APPROOT')) {
    define('APPROOT', $rootPath);
}
if (!defined('URLROOT')) {
    define('URLROOT', rtrim($env('URLROOT', 'http://localhost/mvc/MVC'), '/'));
}
if (!defined('SITENAME')) {
    define('SITENAME', $env('APP_NAME', 'MTB'));
}
if (!defined('POSTIMAGE')) {
    define('POSTIMAGE', URLROOT . '/postImages/');
}
