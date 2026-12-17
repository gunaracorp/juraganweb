<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
$SEO = JW\seo([
    'title' => 'Kenapa JuraganWebsite — Perbandingan Jujur',
    'description' => 'Perbandingan JuraganWebsite dengan hosting global, provider besar, dan website builder: harga, support bahasa Indonesia, kemudahan, dan garansi.',
    'path' => '/compare',
    'keywords' => ['perbandingan hosting', 'kenapa juraganwebsite'],
]);
$rows = [
    ['Harga mulai', 'Rp 14.900/bln', 'Rp 20-40rb (global murah)', 'Rp 30-100rb (cloud besar)', 'Rp 50-150rb (builder asing)'],
    ['Support Bahasa Indonesia', '✅ WhatsApp 24/7', '⚠️ Terbatas', '❌ English', '⚠️ Email saja'],
    ['Setup instan pemula', '✅ < 1 menit', '⚠️ Perlu setup', '❌ Butuh skill teknis', '✅ Mudah'],
    ['cPanel standar', '✅ Ya', '✅/⚠️ Bervariasi', '❌ Tidak', '❌ Panel sendiri'],
    ['CMS admin bawaan', '✅ Lengkap (ID)', '❌', '❌', '⚠️ Terbatas'],
    ['Garansi uang kembali', '✅ 30 hari', '⚠️ 30-45 hari', '❌ Umumnya tidak', '⚠️ 14 hari'],
    ['Gratis domain (tahunan)', '✅ Ya', '⚠️ Sebagian', '❌', '❌'],
    ['Konten AI bahasa Indonesia', '✅ Ya', '❌', '❌', '⚠️ Inggris utama'],
];
?>
<section class="border-b border-border bg-muted/40">
  <div class="container mx-auto px-4 py-14 text-center">
    <?= breadcrumb_nav(['Beranda' => '/', 'Kenapa Kami' => '']) ?>
    <?= badge('⚖️ Perbandingan Jujur') ?>
    <h1 class="mx-auto mt-3 max-w-2xl text-3xl font-extrabold tracking-tight sm:text-4xl">Bandingkan Kami dengan Siapa Pun</h1>
    <p class="mx-auto mt-4 max-w-2xl text-muted-foreground">Tanpa merendahkan pesaing — ini perbedaan nyata yang paling terasa oleh pelanggan.</p>
  </div>
</section>
<section class="container mx-auto px-4 py-14">
  <div class="overflow-x-auto rounded-3xl border border-border bg-card">
    <table class="w-full min-w-[720px] text-sm">
      <thead class="bg-muted/60 text-left">
        <tr><th class="p-4">Faktor</th><th class="p-4 text-primary">JuraganWebsite</th><th class="p-4">Hosting global murah</th><th class="p-4">Cloud provider besar</th><th class="p-4">Website builder asing</th></tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr class="border-t border-border"><td class="p-4 font-semibold"><?= e($r[0]) ?></td><td class="p-4 font-medium"><?= e($r[1]) ?></td><td class="p-4 text-muted-foreground"><?= e($r[2]) ?></td><td class="p-4 text-muted-foreground"><?= e($r[3]) ?></td><td class="p-4 text-muted-foreground"><?= e($r[4]) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-8 text-center"><?= btn_outline(url('providers'), 'Lihat Detail 16 Provider') ?></div>
</section>
<?= cta_banner() ?>
