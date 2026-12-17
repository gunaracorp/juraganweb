<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
$c = Content::competitor($SEO['breadcrumbs'][2] ?? '');
if (!$c) { echo '<div class="container mx-auto px-4 py-20 text-center"><h1 class="text-2xl font-bold">Provider tidak ditemukan</h1><a class="mt-4 inline-block text-primary underline" href="' . url('providers') . '">← Semua Provider</a></div>'; return; }
$slug = $c['slug'];
$vs = [
    'Harga mulai'      => [$c['pricingFrom'] ?? '—', 'Rp 14.900/bulan (hosting)'],
    'Kontrol panel'    => [$slug === 'amazon-aws' || $slug === 'google-cloud' || $slug === 'azure' ? 'CLI / console kompleks' : 'cPanel / panel sendiri', 'cPanel standar industri'],
    'Support bahasa Indonesia' => [$c['country'] === 'Indonesia' ? 'Ya (terbatas jam kerja)' : 'Tidak / English only', 'Ya — WhatsApp 24/7'],
    'Setup untuk pemula' => [$slug === 'amazon-aws' || $slug === 'google-cloud' || $slug === 'vultr' || $slug === 'digitalocean' ? 'Butuh skill VPS' : 'Mudah', 'Zero-config — langsung pakai'],
    'Garansi refund'   => ['Beragam (bila ada)', '30 hari tanpa pertanyaan'],
    'Gratis domain'    => ['Umumnya tidak', 'Ya (paket tahunan)'],
];
$pros = is_array($c['pros'] ?? null) ? $c['pros'] : (json_decode((string) ($c['pros'] ?? '[]'), true) ?: []);
$cons = is_array($c['cons'] ?? null) ? $c['cons'] : (json_decode((string) ($c['cons'] ?? '[]'), true) ?: []);
$feats = is_array($c['features'] ?? null) ? $c['features'] : (json_decode((string) ($c['features'] ?? '[]'), true) ?: []);
?>
<section class="border-b border-border bg-muted/40">
  <div class="container mx-auto px-4 py-12">
    <?= breadcrumb_nav(['Beranda' => '/', 'Provider' => '/providers', $c['name'] => '']) ?>
    <div class="flex flex-wrap items-center gap-4">
      <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl"><?= e($c['name']) ?></h1>
      <span class="rounded-lg bg-muted px-3 py-1.5 text-sm font-bold text-yellow-600">★ <?= e(number_format((float) $c['rating'], 1)) ?> / 5</span>
    </div>
    <p class="mt-3 max-w-3xl leading-relaxed text-muted-foreground"><?= e($c['description']) ?></p>
    <div class="mt-4 flex flex-wrap gap-2 text-xs text-muted-foreground">
      <span class="rounded-full border border-border bg-card px-3 py-1.5">🌏 <?= e($c['country']) ?></span>
      <span class="rounded-full border border-border bg-card px-3 py-1.5">📅 Berdiri <?= e($c['founded']) ?></span>
      <span class="rounded-full border border-border bg-card px-3 py-1.5">👥 <?= e($c['customers'] ?? '—') ?> pelanggan</span>
      <span class="rounded-full border border-border bg-card px-3 py-1.5">⏱ Uptime <?= e($c['uptime'] ?? '—') ?></span>
      <span class="rounded-full border border-border bg-card px-3 py-1.5">💰 <?= e($c['pricingFrom']) ?></span>
    </div>
  </div>
</section>

<section class="container mx-auto px-4 py-14">
  <?= section_head('Head to Head', 'JuraganWebsite vs ' . $c['name'], 'Perbandingan faktor yang paling ditanyakan calon pelanggan.') ?>
  <div class="mx-auto max-w-3xl overflow-hidden rounded-3xl border border-border bg-card">
    <table class="w-full text-sm">
      <thead class="bg-muted/60 text-left"><tr><th class="p-4">Faktor</th><th class="p-4"><?= e($c['name']) ?></th><th class="p-4 text-primary">JuraganWebsite</th></tr></thead>
      <tbody>
      <?php foreach ($vs as $k => [$a, $b]): ?>
        <tr class="border-t border-border"><td class="p-4 font-semibold"><?= e($k) ?></td><td class="p-4 text-muted-foreground"><?= e($a) ?></td><td class="p-4 font-medium"><?= e($b) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<section class="border-y border-border bg-muted/40 py-14">
  <div class="container mx-auto grid gap-8 px-4 md:grid-cols-2">
    <div class="rounded-3xl border border-emerald-200 bg-card p-6">
      <h3 class="mb-4 font-bold text-emerald-600">✅ Kelebihan <?= e($c['name']) ?></h3>
      <?= check_list($pros) ?>
    </div>
    <div class="rounded-3xl border border-red-200 bg-card p-6">
      <h3 class="mb-4 font-bold text-red-500">⚠️ Kekurangan <?= e($c['name']) ?></h3>
      <?= check_list($cons) ?>
    </div>
  </div>
</section>

<?php if ($feats): ?>
<section class="container mx-auto px-4 py-14">
  <?= section_head('Fitur Unggulan', 'Apa Saja yang Ditawarkan ' . $c['name'] . '?') ?>
  <div class="mx-auto flex max-w-3xl flex-wrap justify-center gap-3">
    <?php foreach ($feats as $f): ?><span class="rounded-full border border-border bg-card px-4 py-2 text-sm"><?= e((string) $f) ?></span><?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?= cta_banner('Ternyata Butuh yang Lebih Sederhana?', 'Semua kemudahan yang hilang di provider besar — support bahasa Indonesia, setup instan, harga transparan — ada di sini.') ?>
