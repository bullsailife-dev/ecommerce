<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\ModuleCatalog;
use App\Repositories\ThemeRepository;

final class StoreController
{
    public function __construct(
        private readonly ModuleCatalog $modules,
        private readonly ThemeRepository $themes
    ) {
    }

    public function home(): void
    {
        $groups = $this->modules->all();
        View::render('store/home', [
            'title' => 'Modern Storefront',
            'theme' => $this->themes->getSettings(),
            'featuredModules' => array_slice($groups, 0, 6, true),
        ]);
    }
}
