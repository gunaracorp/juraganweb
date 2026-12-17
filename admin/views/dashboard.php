<?php
declare(strict_types=1);
use JW\Content;
use JW\Auth;
use JW\DB;
use function JW\{e, url, asset, money, date_id, ago, icon, badge, csrf_field, flash_placeholder, config, Content, Auth, DB};
$flash = JW\take_flash();
$f = Content::mode() === 'json';
?>

<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <?php $st = Content::stats(); $cards = [
      ['file-text', 'Artikel Blog', $st['posts'], '/admin?page=posts'],
      ['book', 'Panduan KB', $st['knowledge'], '/admin?page=knowledge'],
      ['message', 'Pesan Baru', $st['messages'], '/admin?page=messages'],
      ['users', 'Customers', $st['customers'], '/admin?page=customers'],
  ]; foreach ($cards as [$ic, $l, $n, $href]): ?>
  <a href="<?= e(url($href)) ?>" class="rounded-2xl border border-border bg-card p-5 transition hover:shadow-md">
    <div class="flex items-center justify-between"><span class="text-primary"><?= icon($ic, 'h-5 w-5') ?></span><span class="text-3xl font-extrabold"><?= (int) $n ?></span></div>
    <p class="mt-2 text-sm text-muted-foreground"><?= e($l) ?></p>
  </a>
  <?php endforeach; ?>
</div>

<?php if ($f): ?>
<div class="mb-6 rounded-2xl border border-yellow-300 bg-yellow-50 p-5 text-sm text-yellow-800">
  <strong>Mode JSON aktif.</strong> Konten dibaca dari <code>content/seed/*.json</code> — CMS read-only.
  Untuk mengaktifkan CMS penuh: buat database MySQL di cPanel, isi <code>config.local.php</code>, lalu buka <code><?= e(url('install.php')) ?></code> sekali.
</div>
<?php endif; ?>

<div class="grid gap-6 lg:grid-cols-2">
  <div class="rounded-2xl border border-border bg-card p-5">
    <div class="mb-3 flex items-center justify-between"><h2 class="font-bold">Pesan Terbaru</h2><a class="text-xs text-primary hover:underline" href="<?= e(url('admin?page=messages')) ?>">Semua →</a></div>
    <?php if ($f): ?><p class="text-sm text-muted-foreground">Pesan tersimpan di DB (mode JSON tidak menampilkan).</p>
    <?php else: $msgs = DB::rows('SELECT * FROM ' . DB::t('messages') . ' ORDER BY createdAt DESC LIMIT 5') ?? []; ?>
    <?php if (!$msgs): ?><p class="text-sm text-muted-foreground">Belum ada pesan.</p><?php endif; ?>
    <?php foreach ($msgs as $m): ?>
    <div class="flex items-center justify-between gap-3 border-b border-border py-2.5 last:border-0">
      <div class="min-w-0"><p class="truncate text-sm font-semibold"><?= e($m['subject'] ?? '(tanpa subjek)') ?></p><p class="text-xs text-muted-foreground"><?= e($m['name'] ?? '') ?> · <?= e($m['email'] ?? '') ?></p></div>
      <?= ($m['status'] ?? '') === 'new' ? badge('BARU', 'bg-emerald-100 text-emerald-700') : '' ?>
    </div>
    <?php endforeach; endif; ?>
  </div>
  <div class="rounded-2xl border border-border bg-card p-5">
    <div class="mb-3 flex items-center justify-between"><h2 class="font-bold">Artikel Terbaru</h2><a class="text-xs text-primary hover:underline" href="<?= e(url('admin?page=posts')) ?>">Kelola →</a></div>
    <?php foreach (array_slice(Content::posts(0, false), 0, 5) as $p): ?>
    <div class="flex items-center justify-between gap-3 border-b border-border py-2.5 last:border-0">
      <a class="min-w-0 truncate text-sm hover:text-primary" href="<?= e(url('blog/' . $p['slug'])) ?>" target="_blank"><?= e($p['titleId']) ?></a>
      <?= ($p['published'] ?? 0) == 1 ? badge('LIVE', 'bg-emerald-100 text-emerald-700') : badge('DRAFT', 'bg-muted text-muted-foreground') ?>
    </div>
    <?php endforeach; ?>
  </div>
</div>
