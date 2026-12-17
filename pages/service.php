<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content};
$all = require __DIR__ . '/_services.php';
$meta = $all[$svc['slug']] ?? [];
$isDomain = $svc['slug'] === 'domain';
$isAI = $svc['slug'] === 'ai-builder';
$faqs = $meta['faqs'] ?? [];
$svcData = ['name' => $meta['title'] ?? '', 'desc' => $meta['desc'] ?? '', 'price' => null];
?>
<section class="relative overflow-hidden border-b border-border bg-muted/40">
  <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-primary/10 blur-3xl"></div>
  <div class="container mx-auto px-4 py-14">
    <?= breadcrumb_nav(['Beranda' => '/', 'Layanan' => '/#layanan', $meta['badge'] ?? '' => '']) ?>
    <div class="flex flex-wrap items-start gap-6">
      <div class="inline-flex rounded-2xl bg-primary/10 p-4 text-primary"><?= icon($meta['icon'] ?? 'globe', 'h-8 w-8') ?></div>
      <div class="max-w-2xl">
        <?= badge(e($meta['badge'] ?? 'Layanan')) ?>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl"><?= e($meta['title'] ?? '') ?></h1>
        <p class="mt-3 leading-relaxed text-muted-foreground"><?= e($meta['desc'] ?? '') ?></p>
        <div class="mt-6 flex flex-wrap gap-3">
          <?= btn_primary(wa_link('Halo, saya tertarik dengan ' . ($meta['badge'] ?? 'layanan') . ' JuraganWebsite.'), 'Konsultasi Gratis') ?>
          <?php if (!$isAI): ?><a href="#paket" class="inline-flex items-center gap-2 rounded-full border border-border bg-card px-6 py-3 text-sm font-semibold hover:bg-muted">Lihat Paket</a><?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($meta['features'])): ?>
<section class="container mx-auto px-4 py-16">
  <?= section_head('Keunggulan', 'Kenapa Pilih ' . ($meta['badge'] ?? 'Kami') . '?') ?>
  <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($meta['features'] as [$ic, $t, $d]) echo feature_item($ic, $t, $d); ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($svc['packages'])): ?>
<section id="paket" class="border-y border-border bg-muted/40 py-16" data-cat="<?= e($svc['slug']) ?>">
  <div class="container mx-auto px-4">
    <?= section_head('Paket & Harga', 'Pilih Sesuai Skala Bisnismu', 'Harga transparan — tanpa biaya tersembunyi. Upgrade kapan saja tanpa downtime.') ?>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($svc['packages'] as $p) echo package_card($p); ?>
    </div>
  </div>
</section>
<?php elseif ($isAI): ?>
<section id="paket" class="border-y border-border bg-muted/40 py-16">
  <div class="container mx-auto px-4">
    <?= section_head('Cara Kerja', 'Dari Prompt ke Website dalam 3 Langkah') ?>
    <div class="mx-auto grid max-w-4xl gap-6 md:grid-cols-3">
      <?= feature_item('file-text', '1 · Deskripsikan Bisnis', 'Tulis 3 kalimat: apa yang dijual, target siapa, gaya seperti apa. Bahasa sehari-hari.') ?>
      <?= feature_item('sparkles', '2 · AI Menyusun', 'Struktur halaman, copywriting, gambar, dan SEO dihasilkan otomatis dalam ±3 menit.') ?>
      <?= feature_item('globe', '3 · Edit & Publish', 'Sempurnakan di editor visual, hubungkan domain, dan online — SSL otomatis.') ?>
    </div>
    <div class="mt-10 text-center"><?= btn_primary(wa_link('Halo, saya mau coba AI Website Builder!'), 'Coba Sekarang — Gratis 14 Hari') ?></div>
  </div>
</section>
<?php endif; ?>

<?php if ($isDomain && !empty($tlds)): ?>
<section class="container mx-auto px-4 py-16" data-cat="tld">
  <?= section_head('Cek Harga Domain', '20+ Ekstensi, Harga Bersaing') ?>
  <div class="mx-auto max-w-4xl overflow-hidden rounded-3xl border border-border bg-card">
    <table class="w-full text-sm">
      <thead class="bg-muted/60 text-left"><tr><th class="p-4">Ekstensi</th><th class="p-4">Register</th><th class="p-4">Transfer</th><th class="p-4">Renew</th></tr></thead>
      <tbody>
      <?php foreach ($tlds as $t): ?>
        <tr class="border-t border-border"><td class="p-4 font-bold text-primary"><?= e($t['tld']) ?></td><td class="p-4"><?= e(money((int) $t['register'])) ?>/th</td><td class="p-4 text-muted-foreground"><?= e(money((int) $t['transfer'])) ?></td><td class="p-4 text-muted-foreground"><?= e(money((int) $t['renew'])) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($meta['usecases'])): ?>
<section class="container mx-auto px-4 py-16">
  <?= section_head('Cocok Untuk', 'Contoh Pemakaian Nyata') ?>
  <div class="mx-auto flex max-w-3xl flex-wrap justify-center gap-3">
    <?php foreach ($meta['usecases'] as $u): ?>
    <span class="rounded-full border border-border bg-card px-5 py-2.5 text-sm font-medium"><?= icon('check', 'inline h-4 w-4 text-emerald-500') ?> <?= e($u) ?></span>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($faqs)): ?>
<section class="border-y border-border bg-muted/40 py-16">
  <div class="container mx-auto px-4">
    <?= section_head('FAQ', 'Pertanyaan yang Sering Ditanyakan') ?>
    <?= faq_list($faqs) ?>
  </div>
</section>
<?php endif; ?>

<?= cta_banner() ?>
