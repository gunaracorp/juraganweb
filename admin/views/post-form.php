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
$post = $id !== '' ? (DB::row('SELECT * FROM ' . DB::t('posts') . ' WHERE id = ?', [$id]) ?? []) : [];
$v = fn (string $k, string $d = '') => e((string) ($post[$k] ?? $d));
?>
<?php if (!empty($flash['err'])): ?><div class="mb-4 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-700"><?= e($flash['err']) ?></div><?php endif; ?>
<form method="post" action="<?= e(url('admin?page=posts')) ?>" class="grid gap-6 lg:grid-cols-3"><?= csrf_field() ?>
  <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e($id) ?>">
  <div class="space-y-4 lg:col-span-2">
    <div class="rounded-2xl border border-border bg-card p-5">
      <label class="mb-1.5 block text-sm font-medium">Judul (ID) *</label>
      <input name="titleId" required value="<?= $v('titleId') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="Judul artikel">
      <label class="mt-3 mb-1.5 block text-sm font-medium">Slug (URL)</label>
      <input name="slug" value="<?= $v('slug') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="otomatis dari judul">
      <label class="mt-3 mb-1.5 block text-sm font-medium">Ringkasan / Excerpt</label>
      <textarea name="excerptId" rows="2" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2"><?= $v('excerptId') ?></textarea>
      <label class="mt-3 mb-1.5 block text-sm font-medium">Konten (markdown sederhana: ## heading, **bold**, - list)</label>
      <textarea name="contentId" rows="16" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 font-mono text-sm outline-none ring-primary focus:ring-2"><?= $v('contentId') ?></textarea>
    </div>
    <div class="rounded-2xl border border-border bg-card p-5">
      <h2 class="mb-3 font-bold">SEO</h2>
      <label class="mb-1.5 block text-sm font-medium">Meta Title</label>
      <input name="metaTitle" value="<?= $v('metaTitle') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="opsional — default dari judul">
      <label class="mt-3 mb-1.5 block text-sm font-medium">Meta Description</label>
      <textarea name="metaDescription" rows="2" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2"><?= $v('metaDescription') ?></textarea>
    </div>
  </div>
  <div class="space-y-4">
    <div class="rounded-2xl border border-border bg-card p-5">
      <h2 class="mb-3 font-bold">Publikasi</h2>
      <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="published" <?= ($post['published'] ?? 0) == 1 ? 'checked' : '' ?>> Terbitkan (live)</label>
      <label class="mt-2 flex items-center gap-2 text-sm"><input type="checkbox" name="featured" <?= ($post['featured'] ?? 0) == 1 ? 'checked' : '' ?>> Artikel unggulan</label>
      <button type="submit" class="mt-4 w-full rounded-full bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Simpan Artikel</button>
      <a href="<?= e(url('admin?page=posts')) ?>" class="mt-2 block text-center text-xs text-muted-foreground hover:text-foreground">← Batal</a>
    </div>
    <div class="rounded-2xl border border-border bg-card p-5">
      <h2 class="mb-3 font-bold">Organisasi</h2>
      <label class="mb-1.5 block text-sm font-medium">Kategori</label>
      <input name="category" value="<?= $v('category', 'Bisnis') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2">
      <label class="mt-3 mb-1.5 block text-sm font-medium">Tags (pisah koma)</label>
      <input name="tags" value="<?= $v('tags') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2">
      <label class="mt-3 mb-1.5 block text-sm font-medium">Cover Image (URL atau /storage/uploads/…)</label>
      <input name="coverImage" value="<?= $v('coverImage', '/blog/') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2">
      <p class="mt-2 text-xs text-muted-foreground"><a class="text-primary hover:underline" href="<?= e(url('admin?page=media')) ?>">Upload gambar di menu Media →</a></p>
    </div>
  </div>
</form>
