<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content};
$post = $SEO['article'] ?? null;
if (!$post) { echo '<div class="container mx-auto px-4 py-20 text-center"><h1 class="text-2xl font-bold">Artikel tidak ditemukan</h1><a class="mt-4 inline-block text-primary underline" href="' . url('blog') . '">← Kembali ke Blog</a></div>'; return; }
$cover = $post['coverImage'] ? url(ltrim((string) $post['coverImage'], '/')) : asset('img/og-default.png');
$tags = array_filter(array_map('trim', explode(',', (string) ($post['tags'] ?? ''))));
$related = array_slice(array_filter(Content::posts(6), fn ($x) => $x['slug'] !== $post['slug']), 0, 3);
?>
<article class="container mx-auto max-w-3xl px-4 py-12">
  <?= breadcrumb_nav(['Beranda' => '/', 'Blog' => '/blog', $post['titleId'] => '']) ?>
  <div class="mb-3 flex flex-wrap items-center gap-2">
    <?= badge(e($post['category'] ?? 'Blog'), 'bg-primary/10 text-primary') ?>
    <span class="text-sm text-muted-foreground"><?= icon('calendar', 'inline h-4 w-4') ?> <?= e(date_id($post['createdAt'] ?? null)) ?></span>
    <span class="text-sm text-muted-foreground">· <?= icon('users', 'inline h-4 w-4') ?> <?= e($post['author'] ?? 'Tim JuraganWebsite') ?></span>
    <span class="text-sm text-muted-foreground">· <?= icon('search', 'inline h-4 w-4') ?> <?= e(number_format((int) ($post['views'] ?? 0))) ?> views</span>
  </div>
  <h1 class="text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl"><?= e($post['titleId']) ?></h1>
  <p class="mt-4 text-lg leading-relaxed text-muted-foreground"><?= e($post['excerptId'] ?? '') ?></p>
  <img src="<?= e($cover) ?>" alt="<?= e($post['titleId']) ?>" class="mt-8 aspect-video w-full rounded-3xl border border-border object-cover">
  <div class="prose-custom mt-10 space-y-4 leading-relaxed"><?= md((string) $post['contentId']) ?></div>
  <?php if ($tags): ?>
  <div class="mt-8 flex flex-wrap gap-2"><?php foreach ($tags as $t) echo badge('#' . e($t), 'bg-muted text-muted-foreground'); ?></div>
  <?php endif; ?>
  <div class="mt-8 flex items-center gap-3 rounded-2xl border border-border bg-card p-4">
    <span class="text-sm font-medium">Bagikan:</span>
    <a target="_blank" rel="noopener" href="https://wa.me/?text=<?= e(rawurlencode($post['titleId'] . ' — ' . $SEO['url'])) ?>" class="rounded-full border border-border p-2 hover:bg-muted"><?= icon('message', 'h-4 w-4') ?></a>
    <a target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?= e(rawurlencode($SEO['url'])) ?>" class="rounded-full border border-border p-2 hover:bg-muted"><?= icon('facebook', 'h-4 w-4') ?></a>
    <a target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url=<?= e(rawurlencode($SEO['url'])) ?>" class="rounded-full border border-border p-2 hover:bg-muted"><?= icon('linkedin', 'h-4 w-4') ?></a>
  </div>
</article>
<?php if ($related): ?>
<section class="border-t border-border bg-muted/40 py-14">
  <div class="container mx-auto px-4">
    <h2 class="mb-8 text-center text-2xl font-bold">Baca Juga</h2>
    <div class="grid gap-6 md:grid-cols-3"><?php foreach ($related as $p) echo post_card($p); ?></div>
  </div>
</section>
<?php endif; ?>
