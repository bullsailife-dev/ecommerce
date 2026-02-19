<?php

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/';

    if (! str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

$config = require __DIR__ . '/../config/app.php';
$pdo = App\Core\Database::connection($config['db']);

$themeRepository = new App\Repositories\ThemeRepository($pdo);
$moduleCatalog = new App\Services\ModuleCatalog();

$adminController = new App\Controllers\AdminController($moduleCatalog, $themeRepository);
$storeController = new App\Controllers\StoreController($moduleCatalog, $themeRepository);
$themeController = new App\Controllers\ThemeController($themeRepository);

$router = new App\Core\Router();
$router->get('/', [$storeController, 'home']);
$router->get('/store', [$storeController, 'home']);
$router->get('/admin', [$adminController, 'dashboard']);
$router->post('/api/theme/update', [$themeController, 'update']);

return $router;
