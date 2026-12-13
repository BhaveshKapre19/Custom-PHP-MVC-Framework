<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

$autoload = APPROOT . '/vendor/autoload.php';
if (!is_file($autoload)) {
    http_response_code(500);
    exit('Dependencies not installed. Run "composer install" in the project root.');
}
require_once $autoload;

startSecureSession();
