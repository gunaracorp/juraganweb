<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content};
$kb = $SEO['article'] ?? null;
if (!$kb) { echo '<div class="container mx-auto px-4 py-20 text-center"><h1 class="text-2xl font-bold">Artikel tidak ditemukan</h1><a class="mt-4 inline-block text-primary underline" href="' . url('knowledge') . '">← Knowledge Base</a></div>'; return; }
$all = array_slice(array_filter(Content::knowledge(8), fn ($x) => $x['slug'] !== $kb['slug']), 0, 3);
?>
<article class="container mx-auto max-w-3xl px-4 py-12">
  <?= breadcrumb_nav(['Beranda' => '/', 'Knowledge Base' => '/knowledge', $kb['titleId'] => '']) ?>
  <?= badge(e($kb['category'] ?? 'Umum'), 'bg-primary/10 text-primary') ?>
  <h1 class="mt-3 text-3xl font-extrabold tracking-tight"><?= e($kb['titleId']) ?></h1>
  <p class="mt-2 text-sm text-muted-foreground">Diperbarui <?= e(ago($kb['updatedAt'] ?? null)) ?> · <?= e(number_format((int) ($kb['views'] ?? 0))) ?> kali dibaca</p>
  <div class="prose-custom mt-8 space-y-4 leading-relaxed"><?= md((string) $kb['contentId']) ?></div>
  <div class="mt-8 flex flex-wrap gap-3">
    <?= btn_primary(wa_link('Halo, saya butuh bantuan soal: ' . $kb['titleId']), 'Masih Bingung? Chat Support') ?>
    <?= btn_outline(url('knowledge'), '← Semua Panduan') ?>
  </div>
</article>
<?php if ($all): ?>
<section class="border-t border-border bg-muted/40 py-14">
  <div class="container mx-auto px-4">
    <h2 class="mb-8 text-center text-2xl font-bold">Panduan Terkait</h2>
    <div class="grid gap-5 md:grid-cols-3"><?php foreach ($all as $k): ?>
      <a href="<?= e(url('knowledge/' . $k['slug'])) ?>" class="rounded-2xl border border-border bg-card p-5 hover:shadow-md"><span class="font-semibold"><?= e($k['titleId']) ?></span><p class="mt-1 text-xs text-muted-foreground"><?= e($k['category'] ?? '') ?></p></a>
    <?php endforeach; ?></div>
  </div>
</section>
<?php endif; ?>
