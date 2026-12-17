<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
$SEO = JW\seo([
    'title' => 'Tentang Kami — ' . config('app.company'),
    'description' => 'Perjalanan JuraganWebsite sejak 2007: dari jasa website lokal menjadi mitra digital menyeluruh dengan hosting, cloud, dan riset provider independent.',
    'path' => '/about',
    'keywords' => ['tentang juraganwebsite', 'digital agency indonesia'],
    'faqs' => [
        ['q' => 'Siapa di belakang JuraganWebsite?', 'a' => 'PT Digital Bisnis Manajemen (Digiman), berdiri 2007 — tim kecil yang seluruhnya di Indonesia: developer, designer, dan support.'],
        ['q' => 'Kenapa fokus ke bisnis Indonesia?', 'a' => 'Kami percaya UMKM Indonesia butuh mitra yang paham konteks lokal: bahasa, pembayaran, dan kebiasaan belanja digitalnya.'],
    ],
]);
$milestones = [
    ['2007', 'Digiman lahir', 'Mulai dari jasa website company profile untuk UMKM Jakarta.'],
    ['2011', 'Masuk hosting', 'Server pertama diluncurkan — website klien kini sekalian kami rawat.'],
    ['2016', 'Resmikan PT', 'PT Digital Bisnis Manajemen — tim & layanan melembaga.'],
    ['2020', 'Era cloud & VPS', 'Infrastruktur cloud multi-zone untuk klien dengan traffic tinggi.'],
    ['2024', 'AI Website Builder', 'Prompt jadi website: UMKM bisa online dalam menit, bukan minggu.'],
    ['2026', 'Pure PHP 8.3', 'Seluruh platform berjalan 100% PHP di shared hosting — murah, cepat, tanpa vendor lock.'],
];
?>
<section class="border-b border-border bg-muted/40">
  <div class="container mx-auto px-4 py-14 text-center">
    <?= breadcrumb_nav(['Beranda' => '/', 'Tentang' => '']) ?>
    <?= badge('🇮🇩 Sejak ' . e(config('app.since'))) ?>
    <h1 class="mx-auto mt-3 max-w-2xl text-3xl font-extrabold tracking-tight sm:text-4xl">Teman Bisnis yang Urusan Teknis Jadi Miliknya</h1>
    <p class="mx-auto mt-4 max-w-2xl leading-relaxed text-muted-foreground"><?= e(config('seo.defaultDesc')) ?> Semua tim di Indonesia — kamu bicara dengan orang yang mengerjakan, bukan call center.</p>
  </div>
</section>
<section class="container mx-auto px-4 py-16">
  <?= section_head('Perjalanan Kami', '18 Tahun, Satu Fokus') ?>
  <div class="mx-auto max-w-3xl">
    <?php foreach ($milestones as [$yr, $t, $d]): ?>
    <div class="flex gap-5 border-l-2 border-primary/30 pb-8 pl-6 last:pb-0">
      <div class="relative"><span class="absolute -left-[31px] top-1 flex h-4 w-4 items-center justify-center rounded-full bg-primary"></span>
      <div><span class="text-sm font-extrabold text-primary"><?= e($yr) ?></span><h3 class="mt-1 font-bold"><?= e($t) ?></h3><p class="mt-1 text-sm text-muted-foreground"><?= e($d) ?></p></div></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<section class="border-y border-border bg-muted/40 py-16">
  <div class="container mx-auto px-4">
    <?= section_head('Nilai Kami', 'Cara Kami Bekerja') ?>
    <div class="grid gap-6 md:grid-cols-3">
      <?= feature_item('shield', 'Jujur di Depan Angka', 'Uptime, harga, dan kemampuan kami disampaikan apa adanya — terukur, bukan klaim iklan.') ?>
      <?= feature_item('headphones', 'Manusia Menjawab Manusia', 'Support oleh tim Indonesia yang paham konteksmu, bukan chatbot atau template luar.') ?>
      <?= feature_item('zap', 'Sederhana Itu Fitur', 'Kami menghapus kerumitan: setup instan, CMS mudah, tanpa biaya tersembunyi.') ?>
    </div>
  </div>
</section>
<?= cta_banner('Kenalan Dulu, Gratis', 'Ceritakan bisnismu — kami bantu petakan langkah digital yang paling masuk akal, tanpa jualan keras.') ?>
