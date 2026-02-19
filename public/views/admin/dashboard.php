<?php
$themeMode = $theme['admin_theme_mode'] ?? 'dark';
include __DIR__ . '/../layouts/header.php';
?>
<div class="max-w-7xl mx-auto py-8 px-4 space-y-8">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <p class="text-brand font-semibold">Back-office</p>
            <h1 class="text-3xl font-bold"><?= htmlspecialchars($title) ?></h1>
        </div>
        <a href="/store" class="px-4 py-2 rounded-lg bg-brand text-white">Open Storefront</a>
    </header>

    <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php foreach ($stats as $label => $value): ?>
            <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white/80 dark:bg-slate-900 p-4">
                <p class="text-sm text-slate-500 capitalize"><?= htmlspecialchars((string) $label) ?></p>
                <p class="text-2xl font-bold"><?= htmlspecialchars((string) $value) ?></p>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
        <h2 class="text-xl font-semibold">Theme Studio</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <label class="space-y-1">
                <span>Admin Theme</span>
                <select id="admin_theme_mode" class="w-full rounded-lg bg-slate-100 dark:bg-slate-800 p-2">
                    <option value="light" <?= ($theme['admin_theme_mode'] ?? '') === 'light' ? 'selected' : '' ?>>Light</option>
                    <option value="dark" <?= ($theme['admin_theme_mode'] ?? '') === 'dark' ? 'selected' : '' ?>>Dark</option>
                </select>
            </label>
            <label class="space-y-1">
                <span>Storefront Theme</span>
                <select id="store_theme_mode" class="w-full rounded-lg bg-slate-100 dark:bg-slate-800 p-2">
                    <option value="light" <?= ($theme['store_theme_mode'] ?? '') === 'light' ? 'selected' : '' ?>>Light</option>
                    <option value="dark" <?= ($theme['store_theme_mode'] ?? '') === 'dark' ? 'selected' : '' ?>>Dark</option>
                </select>
            </label>
            <label class="space-y-1">
                <span>Store Primary Color</span>
                <input id="store_primary_color" type="color" value="<?= htmlspecialchars($theme['store_primary_color'] ?? '#6366f1') ?>" class="w-full h-10 rounded-lg bg-slate-100 dark:bg-slate-800 p-1">
            </label>
            <label class="space-y-1">
                <span>Store Accent Color</span>
                <input id="store_accent_color" type="color" value="<?= htmlspecialchars($theme['store_accent_color'] ?? '#22d3ee') ?>" class="w-full h-10 rounded-lg bg-slate-100 dark:bg-slate-800 p-1">
            </label>
        </div>
        <button id="save-theme" class="px-4 py-2 rounded-lg bg-brand text-white">Save Theme Settings</button>
        <p id="theme-message" class="text-sm"></p>
    </section>

    <?php foreach ($moduleGroups as $domain => $modules): ?>
        <section class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold"><?= htmlspecialchars($domain) ?></h2>
                <span class="text-sm text-slate-500"><?= count($modules) ?> modules</span>
            </div>
            <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-3">
                <?php foreach ($modules as $module): ?>
                    <article class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                        <h3 class="font-medium"><?= htmlspecialchars($module) ?></h3>
                        <p class="text-xs text-slate-500 mt-1">Ready for implementation workflows, permissions, and reports.</p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
