<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class ThemeRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function getSettings(): array
    {
        $stmt = $this->pdo->query('SELECT `key`, `value` FROM settings');
        $settings = [];

        foreach ($stmt->fetchAll() as $row) {
            $settings[$row['key']] = $row['value'];
        }

        return array_merge([
            'admin_theme_mode' => 'dark',
            'store_theme_mode' => 'light',
            'store_primary_color' => '#6366f1',
            'store_accent_color' => '#22d3ee',
        ], $settings);
    }

    public function save(array $settings): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO settings (`key`, `value`) VALUES (:key, :value) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)');

        foreach ($settings as $key => $value) {
            $stmt->execute([
                'key' => $key,
                'value' => (string) $value,
            ]);
        }
    }
}
