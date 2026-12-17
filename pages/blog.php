<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content};
$posts = Content::posts(24);
$SEO = JW\seo([
    'title' => 'Blog & Panduan Digital Bisnis',
    'description' => 'Artikel praktis tentang website, SEO, hosting, dan strategi digital untuk bisnis Indonesia — dari tim JuraganWebsite.',
    'path' => '/blog',
    'keywords' => ['blog bisnis', 'tips website', 'panduan seo', 'hosting indonesia'],
]);
?>
<section class="border-b border-border bg-muted/40">
  <div class="container mx-auto px-4 py-14 text-center">
    <?= breadcrumb_nav(['Beranda' => '/', 'Blog' => '']) ?>
    <?= badge('📝 Blog & Panduan') ?>
    <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Ilmu Digital yang Bisa Langsung Dipraktikkan</h1>
    <p class="mx-auto mt-4 max-w-2xl text-muted-foreground">Tips website, SEO, dan strategi online — ditulis tim yang tiap hari mengerjakan project bisnis nyata.</p>
  </div>
</section>
<section class="container mx-auto px-4 py-14">
  <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3"><?php foreach ($posts as $p) echo post_card($p); ?></div>
  <?php if (!$posts): ?><p class="py-10 text-center text-muted-foreground">Artikel akan segera hadir.</p><?php endif; ?>
</section>
<section class="container mx-auto px-4 pb-16">
  <div class="mx-auto max-w-2xl rounded-3xl border border-border bg-card p-8 text-center">
    <h2 class="text-xl font-bold">📚 Langganan Artikel</h2>
    <form method="post" action="<?= e(url('newsletter')) ?>" class="mt-5 flex gap-2"><?= csrf_field() ?>
      <input type="email" name="email" required placeholder="email@bisnismu.com" class="w-full rounded-full border border-border bg-background px-5 py-2.5 text-sm outline-none ring-primary focus:ring-2">
      <button type="submit" class="rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Langganan</button>
    </form>
  </div>
</section>
