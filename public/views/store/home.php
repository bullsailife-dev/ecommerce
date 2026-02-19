<?php
$themeMode = $theme['store_theme_mode'] ?? 'light';
include __DIR__ . '/../layouts/header.php';
?>
<div class="max-w-7xl mx-auto px-4 py-8 space-y-10">
    <header class="rounded-2xl p-10 bg-gradient-to-r from-brand to-accent text-white shadow-2xl">
        <p class="uppercase tracking-[0.3em] text-xs">E-commerce + POS</p>
        <h1 class="text-4xl font-bold mt-2"><?= htmlspecialchars($title) ?></h1>
        <p class="max-w-2xl mt-3 text-white/90">Beautiful omnichannel buying journey powered by modular commerce, real-time inventory, smart payments, and customer loyalty.</p>
        <a href="/admin" class="inline-block mt-5 px-4 py-2 rounded-lg bg-white/20">Manage in Admin</a>
    </header>

    <section class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($featuredModules as $domain => $modules): ?>
            <div class="p-5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                <h2 class="font-semibold text-lg mb-3"><?= htmlspecialchars($domain) ?></h2>
                <ul class="space-y-1 text-sm text-slate-600 dark:text-slate-300">
                    <?php foreach ($modules as $module): ?>
                        <li>• <?= htmlspecialchars($module) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </section>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
