<?php
declare(strict_types=1);
use JW\Content;
use JW\Auth;
use JW\DB;
use function JW\{e, url, asset, money, date_id, ago, icon, badge, csrf_field, flash_placeholder, config, Content, Auth, DB};
$flash = JW\take_flash();
$f = Content::mode() === 'json';
?>
<?php $a = Auth::admin(); ?>
<div class="grid gap-6 lg:grid-cols-2">
  <div class="rounded-2xl border border-border bg-card p-5">
    <h2 class="mb-4 font-bold">Akun</h2>
    <div class="space-y-2 text-sm"><p><span class="text-muted-foreground">Nama:</span> <span class="font-semibold"><?= e($a['name']) ?></span></p>
      <p><span class="text-muted-foreground">Username:</span> <span class="font-semibold"><?= e($a['username']) ?></span></p>
      <p><span class="text-muted-foreground">Email:</span> <span class="font-semibold"><?= e($a['email']) ?></span></p>
      <p><span class="text-muted-foreground">Role:</span> <?= badge($a['role'], 'bg-primary/10 text-primary') ?></p></div>
  </div>
  <form method="post" action="<?= e(url('admin?page=profile')) ?>" class="rounded-2xl border border-border bg-card p-5"><?= csrf_field() ?>
    <input type="hidden" name="action" value="password">
    <h2 class="mb-4 font-bold">Ganti Password</h2>
    <label class="mb-1.5 block text-sm font-medium">Password sekarang</label>
    <input type="password" name="current" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm">
    <label class="mt-3 mb-1.5 block text-sm font-medium">Password baru (min. 8)</label>
    <input type="password" name="new" required minlength="8" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm">
    <button type="submit" class="mt-4 w-full rounded-full bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Ganti Password</button>
  </form>
</div>
