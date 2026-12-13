<?php

declare(strict_types=1);

require_once '../app/bootstrap.php';

use App\Core\Router;

(new Router())->dispatch($_GET['url'] ?? null);
