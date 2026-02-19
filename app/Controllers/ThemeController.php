<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\ThemeRepository;

final class ThemeController
{
    public function __construct(private readonly ThemeRepository $themes)
    {
    }

    public function update(): void
    {
        $payload = Request::json();
        $allowed = ['admin_theme_mode', 'store_theme_mode', 'store_primary_color', 'store_accent_color'];
        $settings = [];

        foreach ($allowed as $field) {
            if (isset($payload[$field])) {
                $settings[$field] = $payload[$field];
            }
        }

        if ($settings === []) {
            Response::json(['success' => false, 'message' => 'No valid settings provided'], 422);
            return;
        }

        $this->themes->save($settings);
        Response::json([
            'success' => true,
            'message' => 'Theme settings saved successfully',
            'data' => $this->themes->getSettings(),
        ]);
    }
}
