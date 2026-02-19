<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = __DIR__ . '/../../public/views/' . $template . '.php';

        if (! file_exists($viewPath)) {
            http_response_code(404);
            echo 'View not found';
            return;
        }

        include $viewPath;
    }
}
