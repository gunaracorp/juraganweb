<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

use function JW\{e, url, asset, flash_placeholder};

if (JW\Auth::admin()) { JW\redirect('admin'); }
$flash = JW\take_flash();
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk CMS — JuraganWebsite</title><meta name="robots" content="noindex">
<link rel="icon" href="<?= e(JW\asset('img/logo.svg')) ?>">
<link rel="stylesheet" href="<?= e(JW\asset('css/jw-base.css')) ?>">
<link rel="stylesheet" href="<?= e(JW\asset('css/jw-app.css')) ?>">
</head>
<body class="flex min-h-screen items-center justify-center bg-muted/40 p-4">
<div class="w-full max-w-md">
  <div class="mb-6 text-center">
    <img src="<?= e(JW\asset('img/logo.svg')) ?>" class="mx-auto h-14 w-14" alt="Logo">
    <h1 class="mt-3 text-2xl font-extrabold">Juragan<span class="text-primary">CMS</span></h1>
    <p class="mt-1 text-sm text-muted-foreground">Panel manajemen konten & bisnis</p>
  </div>
  <?php if (!empty($flash['err'])): ?><div class="mb-4 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-700"><?= e($flash['err']) ?></div><?php endif; ?>
  <form method="post" action="<?= e(JW\url('admin/login')) ?>" class="space-y-4 rounded-3xl border border-border bg-card p-6 sm:p-8">
    <?= JW\csrf_field() ?>
    <div><label class="mb-1.5 block text-sm font-medium" for="au">Username / Email</label>
      <input id="au" name="username" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="admin"></div>
    <div><label class="mb-1.5 block text-sm font-medium" for="ap">Password</label>
      <input id="ap" type="password" name="password" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="••••••••"></div>
    <button type="submit" class="w-full rounded-full bg-primary px-4 py-3 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Masuk CMS</button>
  </form>
  <p class="mt-4 text-center text-xs text-muted-foreground">Rate limit: maks 5 percobaan / 10 menit. <a class="text-primary hover:underline" href="<?= e(JW\url('/')) ?>">← Website</a></p>
</div>
</body>
</html>
