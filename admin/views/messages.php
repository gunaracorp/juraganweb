<?php
declare(strict_types=1);
use JW\Content;
use JW\Auth;
use JW\DB;
use function JW\{e, url, asset, money, date_id, ago, icon, badge, csrf_field, flash_placeholder, config, Content, Auth, DB};
$flash = JW\take_flash();
$f = Content::mode() === 'json';
?>

<div class="space-y-3">
  <?php $msgs = DB::driver() === 'none' ? [] : (DB::rows('SELECT * FROM ' . DB::t('messages') . ' ORDER BY createdAt DESC LIMIT 50') ?? []); ?>
  <?php foreach ($msgs as $m): ?>
  <div class="rounded-2xl border border-border bg-card p-5 <?= ($m['status'] ?? '') === 'new' ? 'border-l-4 border-l-emerald-400' : '' ?>">
    <div class="flex flex-wrap items-center justify-between gap-2">
      <div><p class="font-bold"><?= e($m['subject'] ?? '(tanpa subjek)') ?></p>
        <p class="text-xs text-muted-foreground"><?= e($m['name'] ?? '') ?> · <a class="text-primary hover:underline" href="mailto:<?= e($m['email'] ?? '') ?>"><?= e($m['email'] ?? '') ?></a> · <?= e(ago($m['createdAt'] ?? null)) ?></p></div>
      <div class="flex gap-2">
        <?php if (($m['status'] ?? '') === 'new'): ?>
        <form method="post" action="<?= e(url('admin?page=messages')) ?>"><?= csrf_field() ?><input type="hidden" name="action" value="read"><input type="hidden" name="id" value="<?= e($m['id']) ?>"><button class="rounded-lg border border-border px-3 py-1.5 text-xs hover:bg-muted">Tandai dibaca</button></form>
        <?php endif; ?>
        <form method="post" action="<?= e(url('admin?page=messages')) ?>" onsubmit="return confirm('Hapus pesan?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($m['id']) ?>"><button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs text-red-500 hover:bg-red-50">Hapus</button></form>
      </div>
    </div>
    <p class="mt-3 whitespace-pre-line text-sm text-muted-foreground"><?= e($m['message'] ?? '') ?></p>
  </div>
  <?php endforeach; if (!$msgs): ?><p class="rounded-2xl border border-border bg-card p-8 text-center text-muted-foreground">Belum ada pesan masuk. Pesan dari form kontak di website muncul di sini.</p><?php endif; ?>
</div>
