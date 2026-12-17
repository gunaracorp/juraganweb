<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
$SEO = JW\seo([
    'title' => 'Kontak & Konsultasi Gratis',
    'description' => 'Hubungi JuraganWebsite: WhatsApp, telepon, email, dan form konsultasi. Balasan maksimal 1x24 jam kerja.',
    'path' => '/contact',
    'keywords' => ['kontak juraganwebsite', 'konsultasi website gratis'],
]);
$info = [
    ['message', 'WhatsApp (Tercepat)', config('contact.phone'), wa_link(), 'Respon < 15 menit di jam kerja'],
    ['phone', 'Telepon', config('contact.phone'), 'tel:' . preg_replace('/\D/', '', config('contact.phone')), config('contact.hours')],
    ['mail', 'Email', config('contact.email'), 'mailto:' . config('contact.email'), 'Balasan maks. 1x24 jam'],
    ['home', 'Alamat', config('contact.address'), '', 'Indonesia'],
];
?>
<section class="border-b border-border bg-muted/40">
  <div class="container mx-auto px-4 py-14 text-center">
    <?= breadcrumb_nav(['Beranda' => '/', 'Kontak' => '']) ?>
    <?= badge('💬 Konsultasi Gratis, Tanpa Komitmen') ?>
    <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Mari Bicara Tentang Bisnismu</h1>
  </div>
</section>
<section class="container mx-auto grid gap-10 px-4 py-14 lg:grid-cols-5">
  <div class="space-y-4 lg:col-span-2">
    <?php foreach ($info as [$ic, $t, $v, $href, $note]): ?>
    <div class="flex items-start gap-4 rounded-2xl border border-border bg-card p-5">
      <span class="rounded-xl bg-primary/10 p-3 text-primary"><?= icon($ic, 'h-5 w-5') ?></span>
      <div><h3 class="text-sm font-bold"><?= e($t) ?></h3>
      <?php if ($href): ?><a href="<?= e($href) ?>" class="text-sm text-primary hover:underline"><?= e($v) ?></a><?php else: ?><p class="text-sm text-muted-foreground"><?= e($v) ?></p><?php endif; ?>
      <p class="mt-1 text-xs text-muted-foreground"><?= e($note) ?></p></div>
    </div>
    <?php endforeach; ?>
    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
      <h3 class="text-sm font-bold text-emerald-700">Jam Operasional</h3>
      <p class="mt-1 text-sm text-emerald-900/80"><?= e(config('contact.hours')) ?></p>
    </div>
  </div>
  <div class="lg:col-span-3"><?= contact_form() ?></div>
</section>
