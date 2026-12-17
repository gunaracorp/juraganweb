<?php
declare(strict_types=1);
use JW\Content;
use JW\Auth;
use JW\DB;
use function JW\{e, url, asset, money, date_id, ago, icon, badge, csrf_field, flash_placeholder, config, Content, Auth, DB};
$flash = JW\take_flash();
$f = Content::mode() === 'json';
?>

<form method="post" action="<?= e(url('admin?page=media')) ?>" enctype="multipart/form-data" class="mb-6 flex flex-wrap items-center gap-3 rounded-2xl border border-border bg-card p-5"><?= csrf_field() ?>
  <input type="hidden" name="action" value="upload">
  <input type="file" name="file" accept="image/*" required class="text-sm">
  <input name="alt" placeholder="Alt text (SEO)" class="rounded-xl border border-border bg-background px-3 py-2 text-sm">
  <button class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-primary-foreground hover:bg-primary/90"><?= icon('upload', 'inline h-4 w-4') ?> Upload (maks 5MB)</button>
  <span class="text-xs text-muted-foreground">Format: JPG, PNG, WebP, GIF, SVG</span>
</form>
<div class="grid gap-4 sm:grid-cols-3 lg:grid-cols-5">
  <?php $driver = DB::driver();
  $media = $driver === 'none' ? [] : (DB::rows('SELECT * FROM ' . DB::t('media') . ' ORDER BY createdAt DESC LIMIT 60') ?? []);
  foreach ($media as $m): ?>
  <div class="group relative overflow-hidden rounded-2xl border border-border bg-card">
    <img src="<?= e(url(ltrim((string) $m['url'], '/'))) ?>" alt="<?= e($m['alt'] ?? '') ?>" class="aspect-square w-full object-cover">
    <div class="p-2 text-xs"><p class="truncate font-mono"><?= e($m['filename']) ?></p>
      <form method="post" action="<?= e(url('admin?page=media')) ?>" onsubmit="return confirm('Hapus gambar?')" class="mt-1"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($m['id']) ?>"><button class="text-red-500 hover:underline">Hapus</button></form>
    </div>
  </div>
  <?php endforeach; if (!$media): ?><p class="col-span-full rounded-2xl border border-border bg-card p-8 text-center text-muted-foreground">Belum ada media. Upload gambar pertama di atas — URL-nya bisa dipakai untuk cover artikel.</p><?php endif; ?>
</div>
