<?php

declare(strict_types=1);

use App\Core\Request;

$router = require __DIR__ . '/../app/bootstrap.php';
$router->dispatch(Request::method(), Request::uri());
