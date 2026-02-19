<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\ModuleCatalog;
use App\Repositories\ThemeRepository;

final class AdminController
{
    public function __construct(
        private readonly ModuleCatalog $modules,
        private readonly ThemeRepository $themes
    ) {
    }

    public function dashboard(): void
    {
        View::render('admin/dashboard', [
            'title' => 'Admin Control Center',
            'moduleGroups' => $this->modules->all(),
            'stats' => $this->modules->stats(),
            'theme' => $this->themes->getSettings(),
        ]);
    }
}
