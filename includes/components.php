<?php
/**
 * Komponen UI — satu bahasa desain untuk seluruh site, portal & CMS.
 * Memakai kelas Tailwind yang sudah ter-compile di assets/css/jw-app.css
 * (token desain shadcn: primary purple, accent gold, card/border/muted).
 */
declare(strict_types=1);

namespace JW;

function wa_link(string $text = 'Halo JuraganWebsite! Saya ingin konsultasi.'): string
{
    return 'https://wa.me/' . preg_replace('/\D/', '', (string) config('contact.whatsapp')) . '?text=' . rawurlencode($text);
}

// ================= LAYOUT =================
function render_layout(string $inner, array $s): void
{
    $flash = take_flash();
    $customer = Auth::customer();
    $cartCount = array_sum(cart());
    $analytics = (string) config('seo.analytics');
    ?><!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php render_seo($s); ?>
<link rel="preload" as="style" href="<?= e(asset('css/jw-base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/jw-base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/jw-app.css')) ?>">
<script defer src="<?= e(asset('js/jw.js')) ?>"></script>
<?php if ($analytics !== ''): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($analytics) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?= e($analytics) ?>');</script>
<?php endif; ?>
<?php ld_script(ld_organization()); ld_script(ld_website());
if (!empty($s['breadcrumbs'])) ld_script(ld_breadcrumb($s['breadcrumbs']));
if (!empty($s['faqs'])) ld_script(ld_faq($s['faqs']));
if (!empty($s['article'])) ld_script(ld_article($s['article']));
if (!empty($s['service'])) ld_script(ld_service($s['service']));
?>
</head>
<body class="min-h-screen bg-background font-sans text-foreground antialiased">
<a href="#main" class="sr-only focus:not-sr-only">Lewati ke konten</a>
<?= navbar($customer, $cartCount) ?>
<main id="main"><?= $inner ?></main>
<?= footer($customer) ?>
<?php if ($flash): ?>
<div id="flash" class="fixed inset-x-4 bottom-4 z-[100] mx-auto max-w-md rounded-xl border border-border bg-card p-4 shadow-xl <?= !empty($flash['err']) ? 'border-red-300' : 'border-emerald-300' ?>" role="status">
  <div class="flex items-start gap-3">
    <span class="mt-0.5 <?= !empty($flash['err']) ? 'text-red-500' : 'text-emerald-500' ?>"><?= icon(!empty($flash['err']) ? 'x' : 'check', 'h-5 w-5') ?></span>
    <p class="text-sm text-foreground"><?= e($flash['err'] ?: $flash['ok']) ?></p>
    <button onclick="this.closest('#flash').remove()" class="ml-auto text-muted-foreground hover:text-foreground"><?= icon('x', 'h-4 w-4') ?></button>
  </div>
</div>
<?php endif; ?>
</body>
</html><?php
}

// ================= NAVBAR =================
function navbar(?array $customer = null, int $cartCount = 0): string
{
    $services = [
        ['hosting', 'Web Hosting', 'server'], ['vps', 'VPS Cloud', 'cpu'], ['cloud', 'Cloud Server', 'cloud'],
        ['ssl', 'SSL Certificate', 'lock'], ['domain', 'Domain', 'globe'], ['email', 'Email Bisnis', 'mail'],
        ['wordpress', 'WordPress', 'wordpress'], ['website-builder', 'Website Builder', 'layout'],
    ];
    $drop = '';
    foreach ($services as [$slug, $label, $ic]) {
        $drop .= '<a href="' . e(url($slug)) . '" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-foreground transition hover:bg-muted">'
            . '<span class="text-primary">' . icon($ic, 'h-4 w-4') . '</span>' . e($label) . '</a>';
    }
    $links = [
        ['pricing', 'Harga'], ['blog', 'Blog'], ['knowledge', 'Knowledge'], ['portfolio', 'Portfolio'], ['about', 'Tentang'],
    ];
    $nav = '';
    foreach ($links as [$href, $label]) {
        $nav .= '<a href="' . e(url($href)) . '" class="text-sm font-medium text-muted-foreground transition hover:text-foreground">' . e($label) . '</a>';
    }
    $right = '<a href="' . e(wa_link()) . '" target="_blank" rel="noopener" class="hidden items-center gap-2 rounded-full bg-emerald-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-600 sm:inline-flex">'
        . icon('message', 'h-4 w-4') . 'WhatsApp</a>'
        . '<a href="' . e($customer ? 'client' : 'login') . '" class="inline-flex items-center gap-2 rounded-full border border-border px-4 py-2 text-sm font-semibold transition hover:bg-muted">'
        . icon('users', 'h-4 w-4') . e($customer ? 'Client Area' : 'Masuk') . '</a>'
        . ($cartCount > 0 ? '<a href="' . e(url('cart')) . '" class="relative inline-flex items-center rounded-full bg-primary px-3 py-2 text-sm font-semibold text-primary-foreground">' . icon('cart', 'h-4 w-4') . '<span class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-gold text-[11px] font-bold text-primary-foreground">' . $cartCount . '</span></a>' : '');
    $m = '';
    foreach ($services as [$slug, $label, $ic]) $m .= '<a href="' . e(url($slug)) . '" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-muted"><span class="text-primary">' . icon($ic, 'h-4 w-4') . '</span>' . e($label) . '</a>';
    foreach ($links as [$href, $label]) $m .= '<a href="' . e(url($href)) . '" class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-muted">' . e($label) . '</a>';

    return '<header class="sticky top-0 z-50 border-b border-border bg-background/80 backdrop-blur-lg">
<nav class="container mx-auto flex h-16 items-center gap-6 px-4">
  <a href="' . e(url('/')) . '" class="flex items-center gap-2.5">
    <img src="' . e(asset('img/logo.svg')) . '" alt="' . e(config('app.name')) . '" class="h-9 w-9">
    <span class="text-lg font-bold tracking-tight">Juragan<span class="text-primary">Website</span></span>
  </a>
  <div class="hidden items-center gap-1 rounded-full border border-border bg-card/60 p-1 lg:flex">
    <div class="group relative">
      <button type="button" class="flex items-center gap-1 rounded-full px-4 py-2 text-sm font-medium text-foreground hover:bg-muted">Layanan ' . icon('chevron-down', 'h-3.5 w-3.5') . '</button>
      <div class="invisible absolute left-0 top-full w-60 pt-2 opacity-0 transition group-hover:visible group-hover:opacity-100">
        <div class="rounded-2xl border border-border bg-card p-2 shadow-xl">' . $drop . '</div>
      </div>
    </div>'
    . implode('', array_map(fn ($l) => '<a href="' . e(url($l[0])) . '" class="rounded-full px-4 py-2 text-sm font-medium text-muted-foreground transition hover:text-foreground">' . e($l[1]) . '</a>', [['pricing', 'Harga'], ['blog', 'Blog'], ['knowledge', 'Knowledge'], ['portfolio', 'Portfolio']]))
    . '</div>
  <div class="ml-auto flex items-center gap-2">' . $right . '
    <button type="button" id="menu-btn" class="inline-flex items-center justify-center rounded-full border border-border p-2 lg:hidden" aria-label="Menu">' . icon('menu') . '</button>
  </div>
</nav>
<div id="mobile-menu" class="hidden border-t border-border bg-background px-4 py-3 lg:hidden">
  <div class="grid gap-1">' . $m . '
    <a href="' . e(url('contact')) . '" class="mt-2 rounded-lg bg-primary px-3 py-2.5 text-center text-sm font-semibold text-primary-foreground">Konsultasi Gratis</a>
  </div>
</div>
</header>';
}

// ================= FOOTER =================
function footer(?array $customer = null): string
{
    $year = date('Y');
    $soc = '';
    foreach (['instagram' => 'instagram', 'facebook' => 'facebook', 'youtube' => 'youtube', 'linkedin' => 'linkedin'] as $key => $ic) {
        $u = (string) config('social.' . $key);
        if ($u === '') continue;
        $soc .= '<a href="' . e($u) . '" target="_blank" rel="noopener" aria-label="' . e($key) . '" class="rounded-full border border-border p-2 text-muted-foreground transition hover:text-foreground">' . icon($ic, 'h-4 w-4') . '</a>';
    }
    $col = function (string $title, array $links): string {
        $h = '<h3 class="mb-3 text-sm font-semibold text-foreground">' . e($title) . '</h3><ul class="space-y-2">';
        foreach ($links as $label => $href) $h .= '<li><a href="' . e(url($href)) . '" class="text-sm text-muted-foreground transition hover:text-foreground">' . e($label) . '</a></li>';
        return $h . '</ul>';
    };
    return '<footer class="border-t border-border bg-muted/40">
<div class="container mx-auto grid gap-10 px-4 py-14 md:grid-cols-2 lg:grid-cols-5">
  <div class="lg:col-span-2">
    <a href="' . e(url('/')) . '" class="flex items-center gap-2.5"><img src="' . e(asset('img/logo.svg')) . '" class="h-9 w-9" alt="Logo"><span class="text-lg font-bold">Juragan<span class="text-primary">Website</span></span></a>
    <p class="mt-4 max-w-sm text-sm leading-relaxed text-muted-foreground">' . e(config('seo.defaultDesc')) . '</p>
    <div class="mt-4 flex gap-2">' . $soc . '</div>
    <p class="mt-4 text-xs text-muted-foreground">' . e(config('app.company')) . ' · Sejak ' . e(config('app.since')) . '</p>
  </div>
  ' . $col('Layanan', ['Web Hosting' => 'hosting', 'VPS Cloud' => 'vps', 'Cloud Server' => 'cloud', 'SSL Certificate' => 'ssl', 'Domain' => 'domain', 'Email Bisnis' => 'email']) . '
  ' . $col('Perusahaan', ['Tentang Kami' => 'about', 'Harga & Paket' => 'pricing', 'Portfolio' => 'portfolio', 'Perbandingan Provider' => 'providers', 'Kontak' => 'contact']) . '
  ' . $col('Resource', ['Blog' => 'blog', 'Knowledge Base' => 'knowledge', 'Client Area' => 'login', 'RSS Feed' => 'rss.xml', 'Sitemap' => 'sitemap.xml']) . '
</div>
<div class="border-t border-border">
  <div class="container mx-auto flex flex-col items-center justify-between gap-3 px-4 py-6 text-center text-xs text-muted-foreground sm:flex-row">
    <p>© ' . $year . ' ' . e(config('app.name')) . ' — ' . e(config('app.company')) . '. Seluruh hak cipta.</p>
    <p>Dibangun dengan <span class="font-semibold text-foreground">PHP 8.2 murni</span> · 100% shared hosting · tanpa Node.js · v' . e(JW_VERSION) . ' · <a class="underline hover:text-foreground" href="' . e(url('admin/login')) . '">CMS</a></p>
  </div>
</div>
</footer>';
}

// ================= BLOK KOMPONEN =================
function badge(string $text, string $class = 'bg-primary/10 text-primary'): string
{
    return '<span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ' . e($class) . '">' . $text . '</span>';
}

function btn_primary(string $href, string $label, string $extra = ''): string
{
    return '<a href="' . e($href) . '" class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-semibold text-primary-foreground shadow transition hover:bg-primary/90 ' . e($extra) . '">' . $label . icon('arrow-right', 'h-4 w-4') . '</a>';
}

function btn_outline(string $href, string $label, string $extra = ''): string
{
    return '<a href="' . e($href) . '" class="inline-flex items-center justify-center gap-2 rounded-full border border-border bg-card px-6 py-3 text-sm font-semibold transition hover:bg-muted ' . e($extra) . '">' . $label . '</a>';
}

function section_head(string $eyebrow, string $title, string $desc = ''): string
{
    return '<div class="mx-auto mb-12 max-w-2xl text-center">
  <div class="mb-3">' . badge(e($eyebrow)) . '</div>
  <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">' . e($title) . '</h2>'
  . ($desc !== '' ? '<p class="mt-4 text-muted-foreground">' . e($desc) . '</p>' : '') . '</div>';
}

function feature_item(string $icon, string $title, string $desc): string
{
    return '<div class="rounded-2xl border border-border bg-card p-6 transition hover:shadow-lg">
  <div class="mb-4 inline-flex rounded-xl bg-primary/10 p-3 text-primary">' . icon($icon, 'h-6 w-6') . '</div>
  <h3 class="font-semibold">' . e($title) . '</h3>
  <p class="mt-2 text-sm leading-relaxed text-muted-foreground">' . e($desc) . '</p>
</div>';
}

function check_list(array $items, int $max = 0): string
{
    $out = '<ul class="space-y-2">';
    $i = 0;
    foreach ($items as $it) {
        if ($max > 0 && $i++ >= $max) break;
        $out .= '<li class="flex items-start gap-2 text-sm"><span class="mt-0.5 text-emerald-500">' . icon('check', 'h-4 w-4') . '</span><span class="text-muted-foreground">' . e((string) $it) . '</span></li>';
    }
    return $out . '</ul>';
}

function package_card(array $p): string
{
    $popular = ($p['popular'] ?? 0) == 1;
    $features = is_array($p['features'] ?? null) ? $p['features'] : (json_decode((string) ($p['features'] ?? '[]'), true) ?: []);
    return '<div class="relative flex flex-col rounded-3xl border border-border bg-card p-6 ' . ($popular ? 'border-primary shadow-lg ring-2 ring-primary/30' : 'hover:shadow-lg') . '">
  ' . ($popular ? '<div class="absolute -top-3 left-1/2 -translate-x-1/2">' . badge('★ Paling Laris', 'bg-gold text-primary-foreground') . '</div>' : '') . '
  <h3 class="text-lg font-bold">' . e((string) $p['nameId']) . '</h3>
  <p class="mt-1 min-h-10 text-sm text-muted-foreground">' . e(str_limit((string) $p['descId'], 90)) . '</p>
  <div class="mt-4 flex items-baseline gap-1">
    <span class="text-3xl font-extrabold tracking-tight">' . e(money((int) $p['price'])) . '</span>
    <span class="text-sm text-muted-foreground">/bulan</span>
  </div>
  ' . ((int) ($p['priceYearly'] ?? 0) > 0 ? '<p class="mt-1 text-xs text-emerald-600">Tahunan ' . e(money((int) $p['priceYearly'])) . ' — hemat!</p>' : '') . '
  <div class="mt-5 flex-1">' . check_list($features, 7) . '</div>
  <form method="post" action="' . e(url('cart')) . '" class="mt-6">' . csrf_field() . '
    <input type="hidden" name="action" value="add"><input type="hidden" name="slug" value="' . e($p['slug']) . '">
    <button type="submit" class="w-full rounded-full ' . ($popular ? 'bg-primary text-primary-foreground hover:bg-primary/90' : 'border border-border hover:bg-muted') . ' px-4 py-2.5 text-sm font-semibold transition">' . icon('cart', 'inline h-4 w-4') . ' Pilih Paket</button>
  </form>
</div>';
}

function post_card(array $p): string
{
    $img = $p['coverImage'] ? url(ltrim((string) $p['coverImage'], '/')) : asset('img/og-default.png');
    return '<a href="' . e(url('blog/' . $p['slug'])) . '" class="group overflow-hidden rounded-3xl border border-border bg-card transition hover:shadow-xl">
  <div class="aspect-video overflow-hidden bg-muted"><img src="' . e($img) . '" alt="' . e($p['titleId']) . '" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"></div>
  <div class="p-6">
    <div class="mb-2 flex items-center gap-2">' . badge(e($p['category'] ?? 'Blog'), 'bg-primary/10 text-primary') . '<span class="text-xs text-muted-foreground">' . e(ago($p['createdAt'] ?? null)) . '</span></div>
    <h3 class="font-bold leading-snug group-hover:text-primary">' . e($p['titleId']) . '</h3>
    <p class="mt-2 line-clamp-2 text-sm text-muted-foreground">' . e(str_limit((string) $p['excerptId'], 110)) . '</p>
  </div>
</a>';
}

function portfolio_card(array $p): string
{
    $img = $p['image'] ? url(ltrim((string) $p['image'], '/')) : asset('img/og-default.png');
    return '<a href="' . e($p['url'] ?: url('portfolio')) . '" target="_blank" rel="noopener" class="group overflow-hidden rounded-3xl border border-border bg-card transition hover:shadow-xl">
  <div class="aspect-video overflow-hidden bg-muted"><img src="' . e($img) . '" alt="' . e($p['titleId']) . '" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"></div>
  <div class="p-5">
    ' . badge(e($p['category'] ?? 'Website'), 'bg-gold/20 text-foreground') . '
    <h3 class="mt-2 font-bold group-hover:text-primary">' . e($p['titleId']) . '</h3>
    <p class="mt-1 line-clamp-2 text-sm text-muted-foreground">' . e(str_limit((string) $p['descId'], 100)) . '</p>
  </div>
</a>';
}

function testimonial_card(array $t): string
{
    $starsHtml = str_repeat('★', (int) $t['rating']) . str_repeat('☆', max(0, 5 - (int) $t['rating']));
    return '<figure class="rounded-3xl border border-border bg-card p-6">
  <div class="text-yellow-500">' . e($starsHtml) . '</div>
  <blockquote class="mt-3 text-sm leading-relaxed text-foreground">"' . e(str_limit((string) $t['messageId'], 200)) . '"</blockquote>
  <figcaption class="mt-4 flex items-center gap-3">
    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 font-bold text-primary">' . e(mb_substr((string) $t['name'], 0, 1)) . '</span>
    <div><div class="text-sm font-semibold">' . e($t['name']) . '</div><div class="text-xs text-muted-foreground">' . e($t['role'] . ($t['company'] ? ' · ' . $t['company'] : '')) . '</div></div>
  </figcaption>
</figure>';
}

function faq_list(array $faqs): string
{
    $out = '<div class="mx-auto max-w-3xl space-y-3">';
    foreach ($faqs as $f) {
        $out .= '<details class="group rounded-2xl border border-border bg-card p-5 open:shadow-md">
  <summary class="flex cursor-pointer items-center justify-between gap-4 font-semibold">' . e($f['q']) . '<span class="text-muted-foreground transition group-open:rotate-180">' . icon('chevron-down', 'h-4 w-4') . '</span></summary>
  <p class="mt-3 text-sm leading-relaxed text-muted-foreground">' . e($f['a']) . '</p>
</details>';
    }
    return $out . '</div>';
}

function breadcrumb_nav(array $items): string
{
    $out = '<nav aria-label="Breadcrumb" class="mb-6 text-sm text-muted-foreground">';
    $first = true;
    foreach ($items as $name => $path) {
        if (!$first) $out .= ' <span class="mx-1.5">/</span> ';
        $first = false;
        if ($path === '' || $path === '/') $out .= '<span class="font-medium text-foreground">' . e($name) . '</span>';
        else $out .= '<a href="' . e(url($path)) . '" class="hover:text-foreground">' . e($name) . '</a>';
    }
    return $out . '</nav>';
}

function cta_banner(string $title = '', string $desc = ''): string
{
    $title = $title ?: 'Siap Membawa Bisnismu Online?';
    $desc = $desc ?: 'Konsultasi gratis dengan tim kami — tanpa komitmen. Balasan cepat di jam kerja, garansi uang kembali 30 hari.';
    return '<section class="container mx-auto px-4 py-16">
<div class="relative overflow-hidden rounded-[2.5rem] border border-border bg-gradient-to-br from-primary via-primary to-primary/80 p-10 text-center text-primary-foreground sm:p-16">
  <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-gold/30 blur-3xl"></div>
  <div class="pointer-events-none absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-background/20 blur-3xl"></div>
  <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">' . e($title) . '</h2>
  <p class="mx-auto mt-3 max-w-xl text-primary-foreground/90">' . e($desc) . '</p>
  <div class="mt-8 flex flex-wrap justify-center gap-3">
    <a href="' . e(wa_link()) . '" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-bold text-primary shadow-lg transition hover:scale-105">' . icon('message', 'h-4 w-4') . ' Chat WhatsApp</a>
    ' . btn_outline(url('pricing'), 'Lihat Paket & Harga', 'border-white/40 bg-white/10 text-white hover:bg-white/20') . '
  </div>
</div>
</section>';
}

function contact_form(): string
{
    return '<form method="post" action="' . e(url('contact')) . '" class="space-y-4 rounded-3xl border border-border bg-card p-6 sm:p-8">' . csrf_field() . '
  <div class="grid gap-4 sm:grid-cols-2">
    <div><label class="mb-1.5 block text-sm font-medium" for="cf-name">Nama Lengkap</label>
      <input id="cf-name" name="name" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="Nama Anda"></div>
    <div><label class="mb-1.5 block text-sm font-medium" for="cf-email">Email</label>
      <input id="cf-email" type="email" name="email" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="nama@bisnis.com"></div>
  </div>
  <div><label class="mb-1.5 block text-sm font-medium" for="cf-subject">Subjek</label>
    <select id="cf-subject" name="subject" class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2">
      <option>Website Baru</option><option>Redesign Website</option><option>Hosting / VPS</option><option>Domain & Email</option><option>Kerja Sama / Lainnya</option>
    </select></div>
  <div><label class="mb-1.5 block text-sm font-medium" for="cf-msg">Pesan</label>
    <textarea id="cf-msg" name="message" rows="5" required class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm outline-none ring-primary focus:ring-2" placeholder="Ceritakan kebutuhan bisnismu..."></textarea></div>
  <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-semibold text-primary-foreground transition hover:bg-primary/90">' . icon('send', 'h-4 w-4') . ' Kirim Pesan</button>
</form>';
}
