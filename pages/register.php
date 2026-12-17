<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
$SEO = JW\seo(['title' => 'Daftar Client Area', 'path' => '/register', 'noindex' => true]);
?>
<section class="container mx-auto flex min-h-[70vh] items-center justify-center px-4 py-16">
  <div class="w-full max-w-md">
    <div class="mb-6 text-center"><img src="<?= e(asset('img/logo.svg')) ?>" class="mx-auto h-12 w-12" alt="Logo"><h1 class="mt-3 text-2xl font-extrabold">Buat Akun Baru</h1><p class="mt-1 text-sm text-muted-foreground">Gratis — untuk mengelola semua layanan JuraganWebsite.</p></div>
    <form method="post" action="<?= e(url('register')) ?>" class="space-y-4 rounded-3xl border border-border bg-card p-6 sm:p-8"><?= csrf_field() ?>
      <div><label class="mb-1.5 block text-sm font-medium" for="rg-name">Nama Lengkap</label>
        <input id="rg-name" name="name" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="Nama kamu"></div>
      <div><label class="mb-1.5 block text-sm font-medium" for="rg-email">Email</label>
        <input id="rg-email" type="email" name="email" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="nama@bisnismu.com"></div>
      <div><label class="mb-1.5 block text-sm font-medium" for="rg-phone">WhatsApp / Telepon</label>
        <input id="rg-phone" name="phone" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="08xx-xxxx-xxxx"></div>
      <div><label class="mb-1.5 block text-sm font-medium" for="rg-pass">Password (min. 8 karakter)</label>
        <input id="rg-pass" type="password" name="password" required minlength="8" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="••••••••"></div>
      <button type="submit" class="w-full rounded-full bg-primary px-4 py-3 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Daftar Sekarang</button>
      <p class="text-center text-sm text-muted-foreground">Sudah punya akun? <a href="<?= e(url('login')) ?>" class="font-semibold text-primary hover:underline">Masuk</a></p>
    </form>
  </div>
</section>
