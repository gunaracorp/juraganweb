<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
$SEO = JW\seo(['title' => 'Masuk Client Area', 'path' => '/login', 'noindex' => true]);
?>
<section class="container mx-auto flex min-h-[70vh] items-center justify-center px-4 py-16">
  <div class="w-full max-w-md">
    <div class="mb-6 text-center"><img src="<?= e(asset('img/logo.svg')) ?>" class="mx-auto h-12 w-12" alt="Logo"><h1 class="mt-3 text-2xl font-extrabold">Masuk Client Area</h1><p class="mt-1 text-sm text-muted-foreground">Kelola layanan, tagihan, dan tiket support kamu.</p></div>
    <form method="post" action="<?= e(url('login')) ?>" class="space-y-4 rounded-3xl border border-border bg-card p-6 sm:p-8"><?= csrf_field() ?>
      <div><label class="mb-1.5 block text-sm font-medium" for="lg-email">Email</label>
        <input id="lg-email" type="email" name="email" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="nama@bisnismu.com"></div>
      <div><label class="mb-1.5 block text-sm font-medium" for="lg-pass">Password</label>
        <input id="lg-pass" type="password" name="password" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="••••••••"></div>
      <button type="submit" class="w-full rounded-full bg-primary px-4 py-3 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Masuk</button>
      <p class="text-center text-sm text-muted-foreground">Belum punya akun? <a href="<?= e(url('register')) ?>" class="font-semibold text-primary hover:underline">Daftar gratis</a></p>
    </form>
  </div>
</section>
