<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
$items = Content::portfolios();
$SEO = JW\seo([
    'title' => 'Portofolio Website — Karya untuk Bisnis Indonesia',
    'description' => 'Portofolio project JuraganWebsite: company profile, toko online, travel, dan website korporat — dengan hasil terukur.',
    'path' => '/portfolio',
    'keywords' => ['portofolio website', 'jasa website', 'contoh website bisnis'],
]);
?>
<section class="border-b border-border bg-muted/40">
  <div class="container mx-auto px-4 py-14 text-center">
    <?= breadcrumb_nav(['Beranda' => '/', 'Portfolio' => '']) ?>
    <?= badge('🖼️ Portfolio') ?>
    <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Karya yang Berbicara</h1>
    <p class="mx-auto mt-4 max-w-2xl text-muted-foreground">Website bisnis nyata yang kami bangun — dari UMKM sampai korporat.</p>
  </div>
</section>
<section class="container mx-auto px-4 py-14">
  <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"><?php foreach ($items as $p) echo portfolio_card($p); ?></div>
</section>
<?= cta_banner('Bisnismu Berikutnya?') ?>
