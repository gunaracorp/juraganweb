<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
$items = [];
$total = 0;
foreach (cart() as $slug => $qty) {
    $p = Content::package($slug);
    if (!$p) continue;
    $items[] = ['p' => $p, 'qty' => (int) $qty];
    $total += ((int) $p['price']) * (int) $qty;
}
$SEO = JW\seo(['title' => 'Keranjang Pesanan', 'path' => '/cart', 'noindex' => true]);
?>
<section class="container mx-auto max-w-3xl px-4 py-14">
  <?= breadcrumb_nav(['Beranda' => '/', 'Keranjang' => '']) ?>
  <h1 class="text-3xl font-extrabold tracking-tight">Keranjang Pesanan</h1>
  <?php if (!$items): ?>
  <div class="mt-10 rounded-3xl border border-border bg-card p-12 text-center">
    <p class="text-5xl">🛒</p><p class="mt-4 text-muted-foreground">Keranjang masih kosong.</p>
    <div class="mt-6"><?= btn_primary(url('pricing'), 'Lihat Paket') ?></div>
  </div>
  <?php else: ?>
  <div class="mt-8 overflow-hidden rounded-3xl border border-border bg-card">
    <?php foreach ($items as $it): $p = $it['p']; ?>
    <div class="flex items-center justify-between gap-4 border-b border-border p-5 last:border-b-0">
      <div><h3 class="font-bold"><?= e($p['nameId']) ?></h3><p class="text-sm text-muted-foreground"><?= e(money((int) $p['price'])) ?>/bulan × <?= (int) $it['qty'] ?></p></div>
      <div class="flex items-center gap-3">
        <span class="font-bold text-primary"><?= e(money(((int) $p['price']) * (int) $it['qty'])) ?></span>
        <form method="post" action="<?= e(url('cart')) ?>"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="slug" value="<?= e($p['slug']) ?>"><button class="rounded-full border border-border p-2 text-red-500 hover:bg-muted" aria-label="Hapus"><?= icon('trash', 'h-4 w-4') ?></button></form>
      </div>
    </div>
    <?php endforeach; ?>
    <div class="flex items-center justify-between bg-muted/40 p-5"><span class="font-bold">Total per bulan</span><span class="text-2xl font-extrabold text-primary"><?= e(money($total)) ?></span></div>
  </div>
  <div class="mt-6 flex flex-wrap justify-between gap-3">
    <form method="post" action="<?= e(url('cart')) ?>"><?= csrf_field() ?><input type="hidden" name="action" value="clear"><button class="rounded-full border border-border px-5 py-2.5 text-sm font-medium hover:bg-muted">Kosongkan</button></form>
    <?= btn_primary(url('checkout'), 'Lanjut ke Pembayaran') ?>
  </div>
  <?php endif; ?>
</section>
