<?php
declare(strict_types=1);
use JW\Content;
use JW\Auth;
use JW\DB;
use function JW\{e, url, asset, money, date_id, ago, icon, badge, csrf_field, flash_placeholder, config, Content, Auth, DB};
$flash = JW\take_flash();
$f = Content::mode() === 'json';
?>

<?php $S = Content::settings(); $f2 = fn (string $k, string $d = '') => e((string) ($S[$k] ?? $d)); ?>
<?php if (!empty($flash['ok'])): ?><div class="mb-4 rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-sm text-emerald-700"><?= e($flash['ok']) ?></div><?php endif; ?>
<form method="post" action="<?= e(url('admin?page=settings')) ?>" class="grid gap-6 lg:grid-cols-2"><?= csrf_field() ?>
  <input type="hidden" name="action" value="save">
  <div class="space-y-4 rounded-2xl border border-border bg-card p-5">
    <h2 class="font-bold">Identitas Situs</h2>
    <div><label class="mb-1.5 block text-sm font-medium">Nama Situs</label><input name="siteName" value="<?= $f2('siteName', config('app.name')) ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
    <div><label class="mb-1.5 block text-sm font-medium">Tagline</label><input name="tagline" value="<?= $f2('tagline') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
    <div><label class="mb-1.5 block text-sm font-medium">Deskripsi (meta description)</label><textarea name="description" rows="3" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"><?= $f2('description') ?></textarea></div>
  </div>
  <div class="space-y-4 rounded-2xl border border-border bg-card p-5">
    <h2 class="font-bold">Kontak</h2>
    <div><label class="mb-1.5 block text-sm font-medium">WhatsApp (62xxx)</label><input name="whatsapp" value="<?= $f2('whatsapp', config('contact.whatsapp')) ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
    <div><label class="mb-1.5 block text-sm font-medium">Telepon</label><input name="phone" value="<?= $f2('phone', config('contact.phone')) ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
    <div><label class="mb-1.5 block text-sm font-medium">Email</label><input name="email" value="<?= $f2('email', config('contact.email')) ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
    <div><label class="mb-1.5 block text-sm font-medium">Alamat</label><input name="address" value="<?= $f2('address', config('contact.address')) ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
  </div>
  <div class="space-y-4 rounded-2xl border border-border bg-card p-5">
    <h2 class="font-bold">Media Sosial</h2>
    <div><label class="mb-1.5 block text-sm font-medium">Instagram</label><input name="instagram" value="<?= $f2('instagram') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
    <div><label class="mb-1.5 block text-sm font-medium">Facebook</label><input name="facebook" value="<?= $f2('facebook') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
    <div><label class="mb-1.5 block text-sm font-medium">YouTube</label><input name="youtube" value="<?= $f2('youtube') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
    <div><label class="mb-1.5 block text-sm font-medium">TikTok</label><input name="tiktok" value="<?= $f2('tiktok') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
  </div>
  <div class="space-y-4 rounded-2xl border border-border bg-card p-5">
    <h2 class="font-bold">Integrasi</h2>
    <div><label class="mb-1.5 block text-sm font-medium">Google Analytics ID (G-…)</label><input name="analyticsId" value="<?= $f2('analyticsId') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
    <div><label class="mb-1.5 block text-sm font-medium">Google Verification Code</label><input name="metaGoogleVerification" value="<?= $f2('metaGoogleVerification') ?>" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm"></div>
    <p class="text-xs text-muted-foreground">Verification & analytics juga bisa diatur di config.local.php (seo.verification / seo.analytics).</p>
    <button type="submit" class="w-full rounded-full bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Simpan Semua Pengaturan</button>
  </div>
</form>
