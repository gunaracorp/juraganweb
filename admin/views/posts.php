<?php
declare(strict_types=1);
use JW\Content;
use JW\Auth;
use JW\DB;
use function JW\{e, url, asset, money, date_id, ago, icon, badge, csrf_field, flash_placeholder, config, Content, Auth, DB};
$flash = JW\take_flash();
$f = Content::mode() === 'json';
?>

<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
  <form method="get" action="<?= e(url('admin')) ?>" class="flex gap-2">
    <input type="hidden" name="page" value="posts">
    <input name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Cari artikel…" class="rounded-full border border-border bg-card px-4 py-2 text-sm outline-none ring-primary focus:ring-2">
    <button class="rounded-full border border-border px-4 py-2 text-sm font-medium hover:bg-muted"><?= icon('search', 'inline h-4 w-4') ?> Cari</button>
  </form>
  <a href="<?= e(url('admin?page=post-form')) ?>" class="rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground hover:bg-primary/90">+ Artikel Baru</a>
</div>
<?php
$q = trim((string) ($_GET['q'] ?? ''));
$all = Content::posts(0, false);
if ($q !== '') $all = array_values(array_filter($all, fn ($x) => stripos((string) $x['titleId'], $q) !== false || stripos((string) $x['slug'], $q) !== false));
$per = 10; $pageN = max(1, (int) ($_GET['p'] ?? 1)); $total = ceil(count($all) / $per);
$list = array_slice($all, ($pageN - 1) * $per, $per);
?>
<?php if (!empty($flash['ok'])): ?><div class="mb-4 rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-sm text-emerald-700"><?= e($flash['ok']) ?></div><?php endif; ?>
<div class="overflow-hidden rounded-2xl border border-border bg-card">
  <?php foreach ($list as $p): ?>
  <div class="flex flex-wrap items-center gap-3 border-b border-border p-4 last:border-0">
    <div class="min-w-0 flex-1">
      <a class="font-semibold hover:text-primary" href="<?= e(url('blog/' . $p['slug'])) ?>" target="_blank"><?= e($p['titleId']) ?></a>
      <p class="text-xs text-muted-foreground"><?= e($p['category']) ?> · <?= e(ago($p['updatedAt'] ?? $p['createdAt'] ?? null)) ?> · <?= e(number_format((int) $p['views'])) ?> views</p>
    </div>
    <?= ($p['published'] ?? 0) == 1 ? badge('LIVE', 'bg-emerald-100 text-emerald-700') : badge('DRAFT', 'bg-muted text-muted-foreground') ?>
    <form method="post" action="<?= e(url('admin?page=posts')) ?>"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= e($p['id']) ?>">
      <button class="rounded-lg border border-border px-3 py-1.5 text-xs font-medium hover:bg-muted"><?= ($p['published'] ?? 0) == 1 ? 'Unpublish' : 'Publish' ?></button></form>
    <a href="<?= e(url('admin?page=post-form&id=' . $p['id'])) ?>" class="rounded-lg border border-border px-3 py-1.5 text-xs font-medium hover:bg-muted"><?= icon('edit', 'inline h-3.5 w-3.5') ?> Edit</a>
    <form method="post" action="<?= e(url('admin?page=posts')) ?>" onsubmit="return confirm('Hapus artikel ini?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($p['id']) ?>">
      <button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-500 hover:bg-red-50">Hapus</button></form>
  </div>
  <?php endforeach; if (!$list): ?><p class="p-8 text-center text-muted-foreground">Tidak ada artikel<?= $q ? " untuk pencarian “" . e($q) . "”" : '' ?>.</p><?php endif; ?>
</div>
<?php if ($total > 1): ?>
<div class="mt-4 flex justify-center gap-2">
  <?php for ($i = 1; $i <= (int) $total; $i++): ?>
  <a href="<?= e(url('admin?page=posts&p=' . $i . ($q ? '&q=' . rawurlencode($q) : ''))) ?>" class="rounded-lg border border-border px-3 py-1.5 text-sm <?= $i === $pageN ? 'bg-primary text-primary-foreground' : 'hover:bg-muted' ?>"><?= $i ?></a>
  <?php endfor; ?>
</div>
<?php endif; ?>
