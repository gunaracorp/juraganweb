<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content};
$items = Content::knowledge(24);
$cats = array_values(array_unique(array_filter(array_column($items, 'category'))));
$SEO = JW\seo([
    'title' => 'Knowledge Base — Panduan Hosting, Domain, WordPress & SSL',
    'description' => 'Pusat bantuan JuraganWebsite: panduan lengkap cPanel, migrasi, SSL, email, WordPress, dan troubleshooting hosting.',
    'path' => '/knowledge',
    'keywords' => ['knowledge base', 'panduan hosting', 'tutorial cpanel', 'cara install wordpress'],
]);
?>
<section class="border-b border-border bg-muted/40">
  <div class="container mx-auto px-4 py-14 text-center">
    <?= breadcrumb_nav(['Beranda' => '/', 'Knowledge Base' => '']) ?>
    <?= badge('📚 Knowledge Base') ?>
    <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Pusat Panduan & Bantuan</h1>
    <p class="mx-auto mt-4 max-w-2xl text-muted-foreground">Panduan langkah-demi-langkah — dari setup domain sampai optimasi WordPress.</p>
    <div class="mt-6 flex flex-wrap justify-center gap-2">
      <?php foreach ($cats as $cat) echo badge(e($cat), 'bg-card text-muted-foreground border border-border'); ?>
    </div>
  </div>
</section>
<section class="container mx-auto px-4 py-14">
  <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($items as $k): ?>
    <a href="<?= e(url('knowledge/' . $k['slug'])) ?>" class="group rounded-2xl border border-border bg-card p-6 transition hover:shadow-lg">
      <?= badge(e($k['category'] ?? 'Umum'), 'bg-primary/10 text-primary') ?>
      <h3 class="mt-3 font-bold leading-snug group-hover:text-primary"><?= e($k['titleId']) ?></h3>
      <p class="mt-2 line-clamp-2 text-sm text-muted-foreground"><?= e(str_limit((string) ($k['excerptId'] ?? ''), 100)) ?></p>
      <p class="mt-3 text-xs text-muted-foreground"><?= icon('clock', 'inline h-3.5 w-3.5') ?> <?= e(ago($k['updatedAt'] ?? $k['createdAt'] ?? null)) ?> · <?= e(number_format((int) ($k['views'] ?? 0))) ?> views</p>
    </a>
    <?php endforeach; ?>
  </div>
</section>
