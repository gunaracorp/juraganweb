<?php
declare(strict_types=1);
use JW\Content;
use JW\Auth;
use JW\DB;
use function JW\{e, url, asset, money, date_id, ago, icon, badge, csrf_field, flash_placeholder, config, Content, Auth, DB};
$flash = JW\take_flash();
$f = Content::mode() === 'json';
?>

<div class="overflow-hidden rounded-2xl border border-border bg-card">
  <?php $cust = DB::driver() === 'none' ? [] : (DB::rows('SELECT * FROM ' . DB::t('customers') . ' ORDER BY createdAt DESC') ?? []); ?>
  <?php foreach ($cust as $c): ?>
  <div class="flex flex-wrap items-center gap-3 border-b border-border p-4 last:border-0">
    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 font-bold text-primary"><?= e(mb_substr((string) $c['name'], 0, 1)) ?></span>
    <div class="min-w-0 flex-1"><p class="font-semibold"><?= e($c['name']) ?></p><p class="text-xs text-muted-foreground"><?= e($c['email']) ?> · <?= e($c['phone'] ?? '—') ?></p></div>
    <div class="text-right text-xs text-muted-foreground"><?= (int) $c['totalOrders'] ?> pesanan · total belanja <?= e(money((int) $c['totalSpent'])) ?><br><?= e(ago($c['createdAt'] ?? null)) ?></div>
    <form method="post" action="<?= e(url('admin?page=customers')) ?>" onsubmit="return confirm('Hapus customer?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($c['id']) ?>"><button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs text-red-500 hover:bg-red-50">Hapus</button></form>
  </div>
  <?php endforeach; if (!$cust): ?><p class="p-8 text-center text-muted-foreground">Belum ada customer terdaftar.</p><?php endif; ?>
</div>
