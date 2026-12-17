<?php
declare(strict_types=1);
use JW\Content;
use JW\Auth;
use JW\DB;
use function JW\{e, url, asset, money, date_id, ago, icon, badge, csrf_field, flash_placeholder, config, Content, Auth, DB};
$flash = JW\take_flash();
$f = Content::mode() === 'json';
?>
$id = (string) ($_GET['id'] ?? '');
$kb = $id !== '' ? (DB::row('SELECT * FROM ' . DB::t('knowledge') . ' WHERE id = ?', [$id]) ?? []) : [];
$v = fn (string $k, string $d = '') => e((string) ($kb[$k] ?? $d));
?>
<form method="post" action="<?= e(url('admin?page=knowledge')) ?>" class="grid gap-6 lg:grid-cols-3"><?= csrf_field() ?>
  <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e($id) ?>">
  <div class="space-y-4 lg:col-span-2 rounded-2xl border border-border bg-card p-5">
    <label class="mb-1.5 block text-sm font-medium">Judul *</label>
    <input name="titleId" required value="<?= $v('titleId') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2">
    <label class="mt-3 mb-1.5 block text-sm font-medium">Slug</label>
    <input name="slug" value="<?= $v('slug') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2">
    <label class="mt-3 mb-1.5 block text-sm font-medium">Ringkasan</label>
    <textarea name="excerptId" rows="2" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2"><?= $v('excerptId') ?></textarea>
    <label class="mt-3 mb-1.5 block text-sm font-medium">Konten (markdown)</label>
    <textarea name="contentId" rows="16" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 font-mono text-sm outline-none ring-primary focus:ring-2"><?= $v('contentId') ?></textarea>
  </div>
  <div class="space-y-4">
    <div class="rounded-2xl border border-border bg-card p-5">
      <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="published" <?= ($kb['published'] ?? 0) == 1 ? 'checked' : '' ?>> Terbitkan</label>
      <label class="mt-2 flex items-center gap-2 text-sm"><input type="checkbox" name="featured" <?= ($kb['featured'] ?? 0) == 1 ? 'checked' : '' ?>> Unggulan</label>
      <button type="submit" class="mt-4 w-full rounded-full bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Simpan</button>
    </div>
    <div class="rounded-2xl border border-border bg-card p-5">
      <label class="mb-1.5 block text-sm font-medium">Kategori</label>
      <input name="category" value="<?= $v('category', 'Hosting') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2">
      <label class="mt-3 mb-1.5 block text-sm font-medium">Tags</label>
      <input name="tags" value="<?= $v('tags') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2">
    </div>
  </div>
</form>
