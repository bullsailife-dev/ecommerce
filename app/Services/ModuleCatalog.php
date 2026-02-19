<?php

declare(strict_types=1);

namespace App\Services;

final class ModuleCatalog
{
    public function all(): array
    {
        return require __DIR__ . '/../../config/modules.php';
    }

    public function stats(): array
    {
        $groups = $this->all();
        $moduleCount = array_reduce($groups, fn (int $carry, array $items): int => $carry + count($items), 0);

        return [
            'domains' => count($groups),
            'modules' => $moduleCount,
            'health' => 'Operational',
            'uptime' => '99.98%',
        ];
    }
}
