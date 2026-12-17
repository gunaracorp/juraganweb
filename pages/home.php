<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content};
$SEO = JW\seo([
    'title' => 'JuraganWebsite — Jasa Pembuatan Website, Hosting & Domain Sejak 2007',
    'description' => 'Mitra digital bisnis Indonesia sejak 2007: pembuatan website, hosting murah LiteSpeed, VPS cloud, domain, email bisnis, WordPress & AI website builder. Garansi 30 hari.',
    'path' => '/',
    'keywords' => ['jasa pembuatan website', 'hosting murah', 'domain murah', 'website company profile', 'toko online'],
    'faqs' => [
        ['q' => 'Berapa biaya buat website di JuraganWebsite?', 'a' => 'Website company profile mulai Rp 1.500.000 sekali bayar (termasuk domain + hosting 6 bulan). Landing page mulai Rp 750.000. Konsultasi gratis — hubungi WhatsApp kami.'],
        ['q' => 'Berapa lama pengerjaannya?', 'a' => 'Landing page 3-5 hari kerja, company profile 7-14 hari, toko online 14-21 hari. Revisi sampai Anda puas sesuai paket.'],
        ['q' => 'Apakah bisa update sendiri kontennya?', 'a' => 'Bisa. Setiap website dilengkapi CMS admin (dashboard, editor artikel, media, settings) — atau serahkan update ke tim kami via paket maintenance.'],
        ['q' => 'Apakah ada garansi?', 'a' => 'Garansi uang kembali 30 hari untuk semua layanan, garansi bug 90 hari untuk jasa pembuatan, dan uptime 99,9% untuk hosting.'],
    ],
]);
$services = Content::services();
$pkg = Content::packages('hosting');
$feat = array_slice($pkg, 0, 3);
$portfolios = array_slice(Content::portfolios(), 0, 4);
$testi = array_slice(Content::testimonials(), 0, 3);
$posts = array_slice(Content::posts(3), 0, 3);
$providers = array_slice(Content::competitors(), 0, 4);
$svcIcons = ['website-company-profile' => 'layout', 'toko-online' => 'cart', 'landing-page' => 'zap', 'website-sekolah' => 'book', 'redesign-website' => 'refresh', 'maintenance-website' => 'settings'];
?>
<!-- HERO -->
<section class="relative overflow-hidden">
  <div class="pointer-events-none absolute -top-40 left-1/2 h-[500px] w-[900px] -translate-x-1/2 rounded-full bg-primary/10 blur-3xl"></div>
  <div class="container mx-auto grid items-center gap-12 px-4 py-20 lg:grid-cols-2 lg:py-28">
    <div>
      <?= badge('⭐ Dipercaya ' . e(config('app.company')) . ' sejak ' . e(config('app.since'))) ?>
      <h1 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-6xl">
        Bisnismu Layak Tampil <span class="bg-gradient-to-r from-primary to-gold bg-clip-text text-transparent">Profesional Online</span>
      </h1>
      <p class="mt-6 max-w-xl text-lg leading-relaxed text-muted-foreground">
        Website, hosting, domain, sampai email bisnis — semua di satu tempat.
        Dikerjakan tim Indonesia, bergaransi, dan bisa diupdate sendiri lewat CMS bawaan.
      </p>
      <div class="mt-8 flex flex-wrap gap-3">
        <?= btn_primary(wa_link(), icon('message', 'inline h-4 w-4') . ' Konsultasi Gratis') ?>
        <?= btn_outline(url('pricing'), 'Lihat Paket & Harga') ?>
      </div>
      <div class="mt-10 grid max-w-lg grid-cols-2 gap-4 sm:grid-cols-4">
        <div><div class="text-2xl font-extrabold text-primary">500+</div><div class="text-xs text-muted-foreground">Website Dibuat</div></div>
        <div><div class="text-2xl font-extrabold text-primary">18</div><div class="text-xs text-muted-foreground">Tahun Pengalaman</div></div>
        <div><div class="text-2xl font-extrabold text-primary">99,9%</div><div class="text-xs text-muted-foreground">Uptime Hosting</div></div>
        <div><div class="text-2xl font-extrabold text-primary">4,9★</div><div class="text-xs text-muted-foreground">Rating Klien</div></div>
      </div>
    </div>
    <div class="relative hidden lg:block">
      <div class="rounded-[2rem] border border-border bg-card p-6 shadow-2xl">
        <div class="mb-4 flex items-center gap-2"><span class="h-3 w-3 rounded-full bg-red-400"></span><span class="h-3 w-3 rounded-full bg-yellow-400"></span><span class="h-3 w-3 rounded-full bg-emerald-400"></span><span class="ml-2 text-xs text-muted-foreground">dashboard-bisnismu.com</span></div>
        <div class="space-y-3 rounded-2xl bg-muted/60 p-5">
          <div class="flex items-center justify-between rounded-xl bg-card p-3"><span class="text-sm font-semibold">🚀 Website Baru Terbit</span><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-bold text-emerald-700">LIVE</span></div>
          <div class="flex items-center justify-between rounded-xl bg-card p-3"><span class="text-sm font-semibold">📈 Pengunjung Hari Ini</span><span class="font-bold text-primary">1.284</span></div>
          <div class="flex items-center justify-between rounded-xl bg-card p-3"><span class="text-sm font-semibold">🔒 SSL & Backup</span><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-bold text-emerald-700">AMAN</span></div>
          <div class="flex items-center justify-between rounded-xl bg-card p-3"><span class="text-sm font-semibold">💬 Pesan Pelanggan</span><span class="font-bold text-gold">3 baru</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- LAYANAN -->
<section class="container mx-auto px-4 py-16">
  <?= section_head('Layanan Kami', 'Satu Mitra untuk Semua Kebutuhan Digital', 'Dari pembuatan website sampai infrastruktur hosting — fokus jualan, urusan teknis biar kami.') ?>
  <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($services as $s): $ic = $svcIcons[$s['slug']] ?? 'globe'; ?>
    <div class="rounded-2xl border border-border bg-card p-6 transition hover:shadow-lg">
      <div class="mb-4 inline-flex rounded-xl bg-primary/10 p-3 text-primary"><?= icon($ic, 'h-6 w-6') ?></div>
      <h3 class="font-semibold"><?= e($s['titleId']) ?></h3>
      <p class="mt-2 text-sm leading-relaxed text-muted-foreground"><?= e(str_limit((string) $s['descId'], 130)) ?></p>
      <p class="mt-3 text-sm font-bold text-primary"><?= e($s['priceLabel'] ?? '') ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- PAKET HOSTING -->
<section class="border-y border-border bg-muted/40 py-16">
  <div class="container mx-auto px-4">
    <?= section_head('Hosting Terlaris', 'Mulai Online dari Rp 14.900/Bulan', 'Semua paket sudah termasuk SSL gratis, cPanel, dan backup harian.') ?>
    <div class="grid gap-6 lg:grid-cols-3"><?php foreach ($feat as $p) echo package_card($p); ?></div>
    <div class="mt-8 text-center"><?= btn_outline(url('pricing'), 'Bandingkan Semua Paket') ?></div>
  </div>
</section>

<!-- KEUNGGULAN -->
<section class="container mx-auto px-4 py-16">
  <?= section_head('Kenapa JuraganWebsite', 'Standar yang Tidak Kami Tawar') ?>
  <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    <?= feature_item('shield', 'Garansi Uang Kembali 30 Hari', 'Tidak puas dengan layanan? Kami kembalikan 100% dana tanpa pertanyaan berbelit.') ?>
    <?= feature_item('headphones', 'Support Lokal Bahasa Indonesia', 'WhatsApp, tiket, dan email — dijawab manusia Indonesia, bukan bot template.') ?>
    <?= feature_item('zap', 'Performa Nyata, Terukur', 'LiteSpeed, NVMe, dan PHP 8.2/8.3 — kami kirim hasil benchmark sebelum- sesudah untuk tiap project.') ?>
    <?= feature_item('lock', 'Data Aman & Backup Harian', 'Isolasi akun, WAF, malware scan, dan backup 30 hari di penyimpanan terpisah.') ?>
    <?= feature_item('file-text', 'Transparan & Dokumentasi Rapi', 'Laporan progres, akses repository, dan dokumentasi serah-terima — tidak ada black box.') ?>
    <?= feature_item('refresh', 'Bisa Diupdate Sendiri', 'CMS admin lengkap: tulis artikel, upload gambar, ubah teks — tanpa perlu programmer.') ?>
  </div>
</section>

<!-- PORTFOLIO -->
<section class="border-y border-border bg-muted/40 py-16">
  <div class="container mx-auto px-4">
    <?= section_head('Portofolio', 'Karya yang Berbicara', 'Sebagian website bisnis yang kami bangun dan rawat.') ?>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4"><?php foreach ($portfolios as $p) echo portfolio_card($p); ?></div>
  </div>
</section>

<!-- TESTIMONI -->
<section class="container mx-auto px-4 py-16">
  <?= section_head('Kata Mereka', 'Dipercaya Bisnis Seperti Bisnismu') ?>
  <div class="grid gap-6 md:grid-cols-3"><?php foreach ($testi as $t) echo testimonial_card($t); ?></div>
</section>

<!-- PROVIDERS TEASER -->
<section class="border-y border-border bg-muted/40 py-16">
  <div class="container mx-auto px-4">
    <?= section_head('Riset Independent', 'Kami Bandingkan 16 Provider Besar', 'Transparan: kami analisis harga & fitur 16 provider hosting global & Indonesia — lihat di mana kami unggul.') ?>
    <div class="mx-auto grid max-w-3xl gap-3 sm:grid-cols-2">
      <?php foreach ($providers as $c): ?>
      <a href="<?= e(url('providers/' . $c['slug'])) ?>" class="flex items-center justify-between rounded-2xl border border-border bg-card px-5 py-4 transition hover:shadow-md">
        <span class="font-semibold"><?= e($c['name']) ?></span>
        <span class="text-sm text-yellow-500">★ <?= e(number_format((float) $c['rating'], 1)) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="mt-8 text-center"><?= btn_outline(url('providers'), 'Lihat Semua 16 Perbandingan') ?></div>
  </div>
</section>

<!-- BLOG -->
<section class="container mx-auto px-4 py-16">
  <?= section_head('Blog & Panduan', 'Ilmu Digital yang Bisa Langsung Dipraktikkan') ?>
  <div class="grid gap-6 md:grid-cols-3"><?php foreach ($posts as $p) echo post_card($p); ?></div>
</section>

<!-- NEWSLETTER -->
<section class="container mx-auto px-4 pb-4">
  <div class="mx-auto max-w-2xl rounded-3xl border border-border bg-card p-8 text-center">
    <h2 class="text-xl font-bold">📚 Tips Digital tiap Minggu</h2>
    <p class="mt-2 text-sm text-muted-foreground">Satu email berisi: tips website, promo hosting, dan studi kasus UMKM. Gratis, tanpa spam.</p>
    <form method="post" action="<?= e(url('newsletter')) ?>" class="mt-5 flex gap-2"><?= csrf_field() ?>
      <input type="email" name="email" required placeholder="email@bisnismu.com" class="w-full rounded-full border border-border bg-background px-5 py-2.5 text-sm outline-none ring-primary focus:ring-2">
      <button type="submit" class="rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Langganan</button>
    </form>
  </div>
</section>

<?= cta_banner() ?>
