<?php
declare(strict_types=1);
use JW\Auth;
use JW\Content;
use function JW\{e, url, asset, icon, badge, csrf_field, config};

function admin_header(string $title, string $active = ''): void
{
    $a = Auth::admin();
    $menu = [
        'dashboard' => ['home', 'Dashboard'],
        'posts' => ['file-text', 'Blog'],
        'knowledge' => ['book', 'Knowledge'],
        'media' => ['upload', 'Media'],
        'messages' => ['message', 'Pesan'],
        'customers' => ['users', 'Customers'],
        'settings' => ['settings', 'Pengaturan'],
        'profile' => ['lock', 'Profil'],
    ];
    $mode = Content::mode();
    ?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> — CMS JuraganWebsite</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="<?= e(asset('img/logo.svg')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/jw-base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/jw-app.css')) ?>">
</head>
<body class="min-h-screen bg-muted/40 font-sans text-foreground antialiased">
<div class="flex min-h-screen">
  <aside class="hidden w-60 shrink-0 border-r border-border bg-card lg:flex lg:flex-col">
    <a href="<?= e(url('admin')) ?>" class="flex items-center gap-2.5 border-b border-border px-5 py-5">
      <img src="<?= e(asset('img/logo.svg')) ?>" class="h-9 w-9" alt=""><span class="font-bold">Juragan<span class="text-primary">CMS</span></span>
    </a>
    <nav class="flex-1 space-y-1 p-3">
      <?php foreach ($menu as $slug => [$ic, $label]): ?>
      <a href="<?= e(url('admin?page=' . $slug)) ?>" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium <?= $active === $slug ? 'bg-primary text-primary-foreground' : 'text-muted-foreground hover:bg-muted hover:text-foreground' ?>"><?= icon($ic, 'h-4 w-4') ?> <?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="border-t border-border p-4 text-xs text-muted-foreground">
      <p class="mb-1">Mode konten: <span class="font-bold text-foreground"><?= e(strtoupper($mode)) ?></span></p>
      <p><?= $mode === 'json' ? '⚠️ Tanpa DB — jalankan install.php' : '✅ Database aktif' ?></p>
      <a href="<?= e(url('/')) ?>" class="mt-3 block text-primary hover:underline">← Lihat Website</a>
    </div>
  </aside>
  <div class="flex min-w-0 flex-1 flex-col">
    <header class="flex items-center justify-between border-b border-border bg-card px-6 py-4">
      <h1 class="text-lg font-bold"><?= e($title) ?></h1>
      <div class="flex items-center gap-3">
        <span class="hidden text-sm text-muted-foreground sm:block"><?= e($a['name'] ?? '') ?></span>
        <a href="<?= e(url('admin?logout=1') . '&t=' . \JW\csrf_token()) ?>" class="rounded-full border border-border px-4 py-1.5 text-sm font-medium hover:bg-muted">Keluar</a>
      </div>
    </header>
    <main class="flex-1 p-6">
<?php
}

function admin_footer(): void
{
    ?></main>
    <footer class="border-t border-border px-6 py-4 text-xs text-muted-foreground">CMS JuraganWebsite v<?= e(\JW\JW_VERSION) ?> · PHP <?= e(PHP_VERSION) ?> · <?= e(Content::mode() === 'json' ? 'mode JSON' : 'mode ' . Content::mode()) ?></footer>
  </div>
</div>
</body>
</html><?php
}
