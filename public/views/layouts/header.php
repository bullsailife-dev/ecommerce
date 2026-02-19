<!DOCTYPE html>
<html lang="en" class="<?= htmlspecialchars($themeMode ?? 'light') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Portal') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            colors: {
              brand: 'var(--brand-color)',
              accent: 'var(--accent-color)'
            }
          }
        }
      }
    </script>
    <style>
      :root {
        --brand-color: <?= htmlspecialchars($theme['store_primary_color'] ?? '#6366f1') ?>;
        --accent-color: <?= htmlspecialchars($theme['store_accent_color'] ?? '#22d3ee') ?>;
      }
    </style>
</head>
<body class="bg-slate-100 dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen">
