<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content};
$cats = [
    'hosting' => 'Web Hosting', 'vps' => 'VPS', 'cloud' => 'Cloud Server',
    'wordpress' => 'WordPress', 'email' => 'Email Bisnis', 'ssl' => 'SSL', 'domain' => 'Domain',
];
$SEO = JW\seo([
    'title' => 'Harga & Paket — Hosting, VPS, Cloud, SSL, Domain, Email',
    'description' => 'Daftar harga lengkap JuraganWebsite: hosting mulai Rp 14.900, VPS mulai Rp 99.000, SSL, domain, email bisnis. Tanpa biaya tersembunyi, garansi 30 hari.',
    'path' => '/pricing',
    'keywords' => ['harga hosting', 'harga vps', 'paket hosting', 'harga ssl', 'harga domain'],
    'faqs' => [
        ['q' => 'Apakah harga di halaman ini final?', 'a' => 'Ya — harga yang tampil adalah harga aktif saat ini. Promo (bila ada) otomatis terpotong; harga renewal transparan di tabel.'],
        ['q' => 'Metode pembayaran apa saja?', 'a' => 'Transfer bank (BCA, BRI, Mandiri), QRIS, e-wallet (OVO, DANA, GoPay), dan kartu kredit. Invoice otomatis muncul di Client Area.'],
        ['q' => 'Bisa upgrade paket di tengah jalan?', 'a' => 'Bisa kapan saja — selisih harga dihitung prorata tanpa downtime dan tanpa biaya migrasi.'],
        ['q' => 'Apakah ada diskon tahunan?', 'a' => 'Ada — pembayaran tahunan hemat sampai 25% dibanding bulanan, tertera langsung di tiap kartu paket.'],
    ],
]);
?>
<section class="border-b border-border bg-muted/40">
  <div class="container mx-auto px-4 py-14 text-center">
    <?= breadcrumb_nav(['Beranda' => '/', 'Harga' => '']) ?>
    <?= badge('💰 Transparan Tanpa Biaya Tersembunyi') ?>
    <h1 class="mx-auto mt-3 max-w-2xl text-3xl font-extrabold tracking-tight sm:text-4xl">Harga Jujur, Fitur Penuh, Garansi 30 Hari</h1>
    <p class="mx-auto mt-4 max-w-2xl text-muted-foreground">Semua paket termasuk SSL gratis, backup harian, dan support lokal. Bayar bulanan atau hemat dengan tahunan.</p>
    <div class="mt-8 flex flex-wrap justify-center gap-2" role="tablist">
      <button data-filter="all" class="rounded-full bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Semua</button>
      <?php foreach ($cats as $cslug => $clabel): ?>
      <button data-filter="<?= e($cslug) ?>" class="rounded-full border border-border bg-card px-4 py-2 text-sm font-medium hover:bg-muted"><?= e($clabel) ?></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php foreach ($cats as $cslug => $clabel): $list = Content::packages($cslug); if (!$list) continue; ?>
<section class="container mx-auto px-4 py-12" data-cat="<?= e($cslug) ?>">
  <h2 class="mb-6 text-center text-2xl font-bold"><?= e($clabel) ?></h2>
  <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3"><?php foreach ($list as $p) echo package_card($p); ?></div>
</section>
<?php endforeach; ?>

<section class="border-t border-border bg-muted/40 py-14">
  <div class="container mx-auto px-4">
    <?= section_head('FAQ Harga', 'Masih Ragu? Ini Jawabannya') ?>
    <?= faq_list($SEO['faqs']) ?>
  </div>
</section>
<?= cta_banner() ?>
