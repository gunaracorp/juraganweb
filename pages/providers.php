<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
$list = Content::competitors();
$SEO = JW\seo([
    'title' => 'Perbandingan Provider Hosting — 16 Provider Global & Indonesia',
    'description' => 'Riset independent: bandingkan 16 provider hosting (AWS, Google Cloud, Hostinger, Niagahoster, dll) dengan JuraganWebsite — harga, fitur, support bahasa Indonesia.',
    'path' => '/providers',
    'keywords' => ['perbandingan hosting', 'provider hosting terbaik', 'hostinger vs', 'aws vs vps lokal'],
]);
?>
<section class="border-b border-border bg-muted/40">
  <div class="container mx-auto px-4 py-14 text-center">
    <?= breadcrumb_nav(['Beranda' => '/', 'Perbandingan Provider' => '']) ?>
    <?= badge('🔍 Riset Independent') ?>
    <h1 class="mx-auto mt-3 max-w-2xl text-3xl font-extrabold tracking-tight sm:text-4xl">Kami vs 16 Provider Besar — Angka, Bukan Klaim</h1>
    <p class="mx-auto mt-4 max-w-2xl text-muted-foreground">Harga, fitur, uptime, dan dukungan bahasa Indonesia dibedah satu per satu. Data diriset langsung dari situs resmi masing-masing provider.</p>
  </div>
</section>
<section class="container mx-auto px-4 py-14">
  <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ($list as $c): ?>
    <a href="<?= e(url('providers/' . $c['slug'])) ?>" class="group rounded-2xl border border-border bg-card p-5 transition hover:shadow-lg">
      <div class="flex items-start justify-between gap-2">
        <div>
          <h3 class="font-bold leading-snug group-hover:text-primary"><?= e($c['name']) ?></h3>
          <p class="mt-1 text-xs text-muted-foreground"><?= e($c['country']) ?> · <?= e($c['type'] ?? '') ?></p>
        </div>
        <span class="rounded-lg bg-muted px-2 py-1 text-xs font-bold">★ <?= e(number_format((float) $c['rating'], 1)) ?></span>
      </div>
      <p class="mt-3 text-xs text-muted-foreground">Mulai <span class="font-semibold text-foreground"><?= e($c['pricingFrom']) ?></span></p>
      <p class="mt-2 line-clamp-2 text-xs text-muted-foreground"><?= e(str_limit((string) $c['description'], 90)) ?></p>
    </a>
    <?php endforeach; ?>
  </div>
  <p class="mt-8 text-center text-xs text-muted-foreground">Harga & rating per <?= e(date('M Y')) ?> — diperbarui berkala. JuraganWebsite tidak berafiliasi dengan provider mana pun.</p>
</section>
