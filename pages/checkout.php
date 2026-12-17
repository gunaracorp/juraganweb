<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
$c = Auth::customer();
$items = [];
$total = 0;
foreach (cart() as $slug => $qty) {
    $p = Content::package($slug);
    if (!$p) continue;
    $items[] = ['p' => $p, 'qty' => (int) $qty];
    $total += ((int) $p['price']) * (int) $qty;
}
$SEO = JW\seo(['title' => 'Checkout', 'path' => '/checkout', 'noindex' => true]);
if (!$c || !$items):
  echo '<section class="container mx-auto max-w-md px-4 py-20 text-center"><h1 class="text-2xl font-bold">' . (!$c ? 'Masuk dulu untuk checkout' : 'Keranjang kosong') . '</h1><div class="mt-6">' . btn_primary(!$c ? url('login') : url('pricing'), !$c ? 'Masuk / Daftar' : 'Lihat Paket') . '</div></section>';
  return;
endif;
?>
<section class="container mx-auto max-w-4xl px-4 py-14">
  <?= breadcrumb_nav(['Beranda' => '/', 'Keranjang' => '/cart', 'Checkout' => '']) ?>
  <h1 class="text-3xl font-extrabold tracking-tight">Checkout</h1>
  <div class="mt-8 grid gap-8 lg:grid-cols-5">
    <form method="post" action="<?= e(url('checkout')) ?>" class="space-y-5 rounded-3xl border border-border bg-card p-6 lg:col-span-3" data-redirect="1"><?= csrf_field() ?>
      <h2 class="font-bold">1 · Akun</h2>
      <p class="text-sm text-muted-foreground">Pesanan diterbitkan atas nama <span class="font-semibold text-foreground"><?= e($c['name']) ?></span> (<?= e($c['email']) ?>)</p>
      <h2 class="pt-2 font-bold">2 · Metode Pembayaran</h2>
      <div class="grid gap-3">
        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-border p-4 hover:bg-muted"><input type="radio" name="paymentMethod" value="transfer" checked><span><?= icon('credit-card', 'h-5 w-5 text-primary') ?><span class="text-sm font-medium">Transfer Bank (BCA / BRI / Mandiri)</span></span></label>
        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-border p-4 hover:bg-muted"><input type="radio" name="paymentMethod" value="qris"><span><?= icon('zap', 'h-5 w-5 text-primary') ?><span class="text-sm font-medium">QRIS (semua e-wallet & m-banking)</span></span></label>
        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-border p-4 hover:bg-muted"><input type="radio" name="paymentMethod" value="ewallet"><span><?= icon('package', 'h-5 w-5 text-primary') ?><span class="text-sm font-medium">E-Wallet (OVO / DANA / GoPay)</span></span></label>
      </div>
      <div><label class="mb-1.5 block text-sm font-medium" for="co-notes">Catatan (opsional)</label>
        <textarea id="co-notes" name="notes" rows="3" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="Domain yang mau dipakai, preferensi, dll."></textarea></div>
      <button type="submit" class="w-full rounded-full bg-primary px-4 py-3 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Buat Pesanan & Tagihan — <?= e(money($total)) ?>/bulan</button>
      <p class="text-center text-xs text-muted-foreground">Garansi uang kembali 30 hari. Invoice muncul otomatis di Client Area.</p>
    </form>
    <div class="rounded-3xl border border-border bg-card p-6 lg:col-span-2">
      <h2 class="font-bold">Ringkasan</h2>
      <?php foreach ($items as $it): $p = $it['p']; ?>
      <div class="mt-4 flex justify-between text-sm"><span><?= e($p['nameId']) ?> ×<?= (int) $it['qty'] ?></span><span class="font-semibold"><?= e(money(((int) $p['price']) * (int) $it['qty'])) ?></span></div>
      <?php endforeach; ?>
      <div class="mt-4 border-t border-border pt-4"><div class="flex justify-between font-bold"><span>Total / bulan</span><span class="text-primary"><?= e(money($total)) ?></span></div></div>
    </div>
  </div>
</section>
