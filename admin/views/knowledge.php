<?php
declare(strict_types=1);
use JW\Content;
use JW\Auth;
use JW\DB;
use function JW\{e, url, asset, money, date_id, ago, icon, badge, csrf_field, flash_placeholder, config, Content, Auth, DB};
$flash = JW\take_flash();
$f = Content::mode() === 'json';
?>

<div class="mb-4 text-right"><a href="<?= e(url('admin?page=knowledge-form')) ?>" class="rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground hover:bg-primary/90">+ Panduan Baru</a></div>
<div class="overflow-hidden rounded-2xl border border-border bg-card">
  <?php foreach (Content::knowledge(0) ?: [] as $k): ?>
  <div class="flex flex-wrap items-center gap-3 border-b border-border p-4 last:border-0">
    <div class="min-w-0 flex-1">
      <a class="font-semibold hover:text-primary" href="<?= e(url('knowledge/' . $k['slug'])) ?>" target="_blank"><?= e($k['titleId']) ?></a>
      <p class="text-xs text-muted-foreground"><?= e($k['category']) ?> · <?= e(number_format((int) $k['views'])) ?> views · helpful <?= e((int) $k['helpful']) ?></p>
    </div>
    <?= ($k['published'] ?? 0) == 1 ? badge('LIVE', 'bg-emerald-100 text-emerald-700') : badge('DRAFT', 'bg-muted text-muted-foreground') ?>
    <a href="<?= e(url('admin?page=knowledge-form&id=' . $k['id'])) ?>" class="rounded-lg border border-border px-3 py-1.5 text-xs font-medium hover:bg-muted"><?= icon('edit', 'inline h-3.5 w-3.5') ?> Edit</a>
    <form method="post" action="<?= e(url('admin?page=knowledge')) ?>" onsubmit="return confirm('Hapus panduan ini?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($k['id']) ?>">
      <button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-500 hover:bg-red-50">Hapus</button></form>
  </div>
  <?php endforeach; if (!Content::knowledge(0)): ?><p class="p-8 text-center text-muted-foreground">Belum ada panduan.</p><?php endif; ?>
</div>
