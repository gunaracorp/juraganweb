<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
extract($data ?? [], EXTR_SKIP);
$c = $customer;
$tabs = ['dashboard' => ['home', 'Dashboard'], 'invoices' => ['credit-card', 'Tagihan'], 'tickets' => ['message', 'Tiket'], 'profile' => ['users', 'Profil']];
$SEO = JW\seo(['title' => 'Client Area', 'path' => '/client', 'noindex' => true]);
?>
<section class="container mx-auto px-4 py-12">
  <div class="grid gap-8 lg:grid-cols-4">
    <aside class="space-y-2">
      <div class="mb-4 flex items-center gap-3 rounded-2xl border border-border bg-card p-4">
        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-primary/10 font-bold text-primary"><?= e(mb_substr((string) $c['name'], 0, 1)) ?></span>
        <div><p class="text-sm font-bold"><?= e($c['name']) ?></p><p class="text-xs text-muted-foreground"><?= e($c['email']) ?></p></div>
      </div>
      <?php foreach ($tabs as $slug => [$ic, $label]): ?>
      <a href="<?= e(url('client/' . $slug)) ?>" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium <?= $tab === $slug ? 'bg-primary text-primary-foreground' : 'hover:bg-muted' ?>"><?= icon($ic, 'h-4 w-4') ?> <?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="<?= e(url('logout') . '?t=' . \JW\csrf_token()) ?>" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium text-red-500 hover:bg-muted"><?= icon('x', 'h-4 w-4') ?> Keluar</a>
    </aside>
    <div class="lg:col-span-3">
    <?php if ($tab === 'dashboard'): ?>
      <h1 class="text-2xl font-extrabold">Halo, <?= e($c['name']) ?> 👋</h1>
      <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-border bg-card p-5"><p class="text-xs text-muted-foreground">Pesanan</p><p class="mt-1 text-3xl font-extrabold text-primary"><?= count($orders) ?></p></div>
        <div class="rounded-2xl border border-border bg-card p-5"><p class="text-xs text-muted-foreground">Tagihan belum bayar</p><p class="mt-1 text-3xl font-extrabold text-gold"><?= count(array_filter($invoices, fn ($i) => strtolower((string) $i['status']) !== 'paid')) ?></p></div>
        <div class="rounded-2xl border border-border bg-card p-5"><p class="text-xs text-muted-foreground">Tiket aktif</p><p class="mt-1 text-3xl font-extrabold text-emerald-500"><?= count(array_filter($tickets, fn ($t) => strtolower((string) $t['status']) === 'open')) ?></p></div>
      </div>
      <div class="mt-8 rounded-2xl border border-border bg-card p-6">
        <h2 class="font-bold">Aksi Cepat</h2>
        <div class="mt-4 flex flex-wrap gap-3">
          <?= btn_primary(url('pricing'), 'Belanja Layanan') ?>
          <?= btn_outline(url('client/tickets'), 'Buka Tiket Support') ?>
          <?= btn_outline(wa_link('Halo support JuraganWebsite!'), 'Chat WhatsApp') ?>
        </div>
      </div>
    <?php elseif ($tab === 'invoices'): ?>
      <h1 class="text-2xl font-extrabold">Tagihan</h1>
      <div class="mt-6 overflow-hidden rounded-2xl border border-border bg-card">
        <?php if (!$invoices): ?><p class="p-8 text-center text-muted-foreground">Belum ada tagihan.</p>
        <?php else: foreach ($invoices as $i): ?>
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border p-5 last:border-b-0">
          <div><p class="font-bold"><?= e($i['number']) ?></p><p class="text-xs text-muted-foreground"><?= e(date_id($i['createdAt'] ?? null)) ?> · jatuh tempo <?= e(date_id($i['dueDate'] ?? null)) ?></p></div>
          <div class="flex items-center gap-3">
            <span class="font-bold"><?= e(money((int) $i['total'])) ?></span>
            <?php $st = strtolower((string) $i['status']); ?>
            <span class="rounded-full px-3 py-1 text-xs font-bold <?= $st === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-yellow-100 text-yellow-700' ?>"><?= e(ucfirst($i['status'])) ?></span>
          </div>
        </div>
        <?php endforeach; endif; ?>
      </div>
    <?php elseif ($tab === 'tickets'): ?>
      <h1 class="text-2xl font-extrabold">Tiket Support</h1>
      <div class="mt-6 space-y-3">
        <?php foreach ($tickets as $t): ?>
        <div class="rounded-2xl border border-border bg-card p-5">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="font-bold"><?= e($t['subject']) ?></p>
            <span class="rounded-full px-3 py-1 text-xs font-bold <?= strtolower((string) $t['status']) === 'open' ? 'bg-yellow-100 text-yellow-700' : 'bg-emerald-100 text-emerald-700' ?>"><?= e(strtoupper((string) $t['status'])) ?> · <?= e($t['number']) ?></span>
          </div>
          <p class="mt-2 text-sm text-muted-foreground"><?= e(str_limit((string) $t['message'], 140)) ?></p>
          <p class="mt-2 text-xs text-muted-foreground"><?= e(ago($t['createdAt'] ?? null)) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
      <form method="post" action="<?= e(url('client/tickets')) ?>" class="mt-8 space-y-4 rounded-2xl border border-border bg-card p-6"><?= csrf_field() ?>
        <h2 class="font-bold">Buka Tiket Baru</h2>
        <div><label class="mb-1.5 block text-sm font-medium" for="tk-subject">Subjek</label>
          <input id="tk-subject" name="subject" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="Ringkas masalahnya"></div>
        <div><label class="mb-1.5 block text-sm font-medium" for="tk-msg">Detail</label>
          <textarea id="tk-msg" name="message" rows="4" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="Jelaskan langkah yang sudah dicoba, domain, dll."></textarea></div>
        <button type="submit" class="rounded-full bg-primary px-6 py-2.5 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Kirim Tiket</button>
      </form>
    <?php else: ?>
      <h1 class="text-2xl font-extrabold">Profil</h1>
      <div class="mt-6 grid gap-4 rounded-2xl border border-border bg-card p-6 sm:grid-cols-2">
        <div><p class="text-xs text-muted-foreground">Nama</p><p class="font-semibold"><?= e($c['name']) ?></p></div>
        <div><p class="text-xs text-muted-foreground">Email</p><p class="font-semibold"><?= e($c['email']) ?></p></div>
        <div><p class="text-xs text-muted-foreground">Telepon</p><p class="font-semibold"><?= e($c['phone'] ?? '—') ?></p></div>
        <div><p class="text-xs text-muted-foreground">Bergabung</p><p class="font-semibold"><?= e(date_id($c['createdAt'] ?? null)) ?></p></div>
      </div>
      <p class="mt-4 text-sm text-muted-foreground">Perlu ubah data atau password? <?= icon('message', 'inline h-4 w-4') ?> <a class="text-primary hover:underline" href="<?= e(wa_link()) ?>">hubungi support</a> — diproses <5 menit.</p>
    <?php endif; ?>
    </div>
  </div>
</section>
