<?php
/**
 * Bootstrap — muat semua modul, tangani error, dan berisi controller
 * halaman + handler POST (pola PRG: Post-Redirect-Get).
 */
declare(strict_types=1);

namespace JW;

// Guard versi: aplikasi ditargetkan PHP >= 8.2 (diverifikasi di 8.2 & 8.3)
if (PHP_VERSION_ID < 80200) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    exit('JuraganWebsite memerlukan PHP >= 8.2. Aktifkan via cPanel → Select PHP Version → 8.2 atau 8.3.');
}

// Versi aplikasi (SemVer) — WAJIB naik di setiap perubahan; catat di WORKLOG.md
const JW_VERSION = '1.6.0';

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/content.php';
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/components.php';

error_reporting(E_ALL);
ini_set('display_errors', config('app.debug') ? '1' : '0');
ini_set('log_errors', '1');

// ---------- Flash message ----------
function flash(?string $ok = null, ?string $err = null): void
{
    if ($ok !== null || $err !== null) {
        $_SESSION['flash'] = ['ok' => $ok, 'err' => $err];
    }
}

function take_flash(): array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f ?? [];
}

// ---------- Keranjang (session) ----------
function cart(): array
{
    return $_SESSION['cart'] ?? [];
}

function cart_add(string $slug): void
{
    $c = cart();
    $c[$slug] = ($c[$slug] ?? 0) + 1;
    $_SESSION['cart'] = $c;
}

function cart_remove(string $slug): void
{
    $c = cart();
    unset($c[$slug]);
    $_SESSION['cart'] = $c;
}

function cart_clear(): void
{
    $_SESSION['cart'] = [];
}

// ================= Controller halaman =================
/** Render template pages/{name}.php di dalam layout publik. */
function page(string $name, array $seoOver = []): void
{
    $file = __DIR__ . '/../pages/' . $name . '.php';
    if (!is_file($file)) {
        http_response_code(404);
        $name = '404';
        $file = __DIR__ . '/../pages/404.php';
    }
    $SEO = [];
    ob_start();
    try {
        require $file;
    } catch (\Throwable $e) {
        ob_end_clean();
        if (config('app.debug')) throw $e;
        error_log('page ' . $name . ': ' . $e->getMessage());
        http_response_code(500);
        $SEO = [];
        ob_start();
        require __DIR__ . '/../pages/404.php';
        $inner = ob_get_clean();
        render_layout($inner, seo(['title' => 'Terjadi Kesalahan', 'path' => '/', 'noindex' => true]));
        return;
    }
    $inner = ob_get_clean();
    render_layout($inner, array_merge(seo(), $SEO, $seoOver));
}

/** Halaman layanan data-driven (hosting, vps, cloud, ssl, domain, email, wordpress, website-builder, ai-builder). */
function page_service(string $slug): void
{
    $all = require __DIR__ . '/../pages/_services.php';
    $svc = $all[$slug] ?? null;
    if ($svc === null) {
        http_response_code(404);
        page('404');
        return;
    }
    $svc['slug'] = $slug;
    $svc['packages'] = Content::packages($svc['packageCategory'] ?? $slug);
    $SEO = $svc['seo'] ?? [];
    unset($svc['seo']);
    $file = __DIR__ . '/../pages/service.php';
    $SEO = array_merge(seo(), $SEO);
    ob_start();
    require $file;
    $inner = ob_get_clean();
    render_layout($inner, $SEO);
}

function page_blog_detail(string $slug): void
{
    $post = Content::post($slug);
    $SEO = $post
        ? seo([
            'title'       => $post['metaTitle'] ?: (string) $post['titleId'],
            'description' => $post['metaDescription'] ?: str_limit((string) $post['excerptId'], 160),
            'path'        => '/blog/' . $post['slug'],
            'ogType'      => 'article',
            'ogImage'     => $post['coverImage'] ? url(ltrim((string) $post['coverImage'], '/')) : asset('img/og-default.png'),
            'keywords'    => array_filter(array_map('trim', explode(',', (string) ($post['tags'] ?? '')))),
            'breadcrumbs' => ['Beranda' => '/', 'Blog' => '/blog', (string) $post['titleId'] => '/blog/' . $post['slug']],
            'article'     => $post,
        ])
        : seo(['title' => 'Artikel Tidak Ditemukan', 'path' => '/blog', 'noindex' => true]);
    $file = __DIR__ . '/../pages/blog-detail.php';
    ob_start();
    require $file;
    render_layout(ob_get_clean(), $SEO);
}

function page_knowledge_detail(string $slug): void
{
    $kb = Content::knowledgeArticle($slug);
    $SEO = $kb
        ? seo([
            'title'       => (string) $kb['titleId'],
            'description' => str_limit((string) ($kb['excerptId'] ?? $kb['titleId']), 160),
            'path'        => '/knowledge/' . $kb['slug'],
            'ogType'      => 'article',
            'breadcrumbs' => ['Beranda' => '/', 'Knowledge Base' => '/knowledge', (string) $kb['titleId'] => '/knowledge/' . $kb['slug']],
            'article'     => $kb,
        ])
        : seo(['title' => 'Artikel Tidak Ditemukan', 'path' => '/knowledge', 'noindex' => true]);
    $file = __DIR__ . '/../pages/knowledge-detail.php';
    ob_start();
    require $file;
    render_layout(ob_get_clean(), $SEO);
}

function page_provider_detail(string $slug): void
{
    $c = Content::competitor($slug);
    $SEO = $c
        ? seo([
            'title'       => 'JuraganWebsite vs ' . $c['name'] . ' — Perbandingan Harga & Fitur Hosting',
            'description' => 'Perbandingan lengkap layanan JuraganWebsite dengan ' . $c['name'] . ': harga paket, fitur, performa, dukungan bahasa Indonesia, dan nilai yang Anda dapatkan.',
            'path'        => '/providers/' . $c['slug'],
            'keywords'    => [strtolower((string) $c['name']), 'perbandingan hosting', 'hosting terbaik indonesia'],
            'breadcrumbs' => ['Beranda' => '/', 'Perbandingan Provider' => '/providers', (string) $c['name'] => '/providers/' . $c['slug']],
            'provider'    => $c,
        ])
        : seo(['title' => 'Provider Tidak Ditemukan', 'path' => '/providers', 'noindex' => true]);
    $file = __DIR__ . '/../pages/provider-detail.php';
    ob_start();
    require $file;
    render_layout(ob_get_clean(), $SEO);
}

function page_client(string $tab): void
{
    $allowed = ['dashboard', 'invoices', 'tickets', 'profile'];
    if (!in_array($tab, $allowed, true)) $tab = 'dashboard';
    $c = Auth::customer();
    $data = [
        'customer' => $c,
        'orders'   => Content::customerOrders((string) $c['email']),
        'invoices' => Content::customerInvoices((string) $c['email']),
        'tickets'  => Content::customerTickets((string) $c['email']),
        'tab'      => $tab,
    ];
    $names = ['dashboard' => 'Dashboard', 'invoices' => 'Tagihan', 'tickets' => 'Tiket Support', 'profile' => 'Profil'];
    $SEO = seo(['title' => 'Client Area — ' . $names[$tab], 'path' => '/client', 'noindex' => true]);
    $file = __DIR__ . '/../pages/client.php';
    ob_start();
    require $file;
    render_layout(ob_get_clean(), $SEO);
}

// ================= Handler POST (PRG) =================
function routes_post(string $path): void
{
    if (!csrf_check()) {
        http_response_code(419);
        flash(null, 'Sesi kedaluwarsa — coba lagi.');
        redirect($path === '/' ? '/' : $path);
    }

    switch (rtrim($path, '/')) {
        case '/contact':
            $name = post('name'); $email = post('email');
            $subject = post('subject') ?: 'Pesan dari website';
            $body = post('message');
            if ($name === '' || !is_valid_email($email) || $body === '') {
                flash(null, 'Nama, email, dan pesan wajib diisi.');
                redirect('contact');
            }
            if (!Auth::throttle('contact', 8)) {
                flash(null, 'Terlalu banyak pesan dari sesi ini — coba lagi dalam 10 menit.');
                redirect('contact');
            }
            $saved = Content::saveMessage($name, $email, $subject, $body);
            if (!$saved) @mail(config('contact.email'), '[Website] ' . $subject, "Dari: {$name} <{$email}>\n\n{$body}");
            flash('Terima kasih, ' . $name . '! Pesan Anda sudah kami terima — tim kami membalas maks. 1×24 jam kerja.');
            redirect('contact');

        case '/newsletter':
            $email = post('email');
            if (!is_valid_email($email)) { flash(null, 'Email tidak valid.'); redirect('blog'); }
            if (!Auth::throttle('newsletter', 5)) {
                flash(null, 'Terlalu banyak langganan dari sesi ini — coba lagi dalam 10 menit.');
                redirect('blog');
            }
            if (!Content::saveSubscriber($email)) {
                flash(null, 'Email ' . $email . ' sudah terdaftar di newsletter kami — tidak perlu daftar lagi.');
                redirect('blog');
            }
            flash('Berhasil berlangganan! Artikel terbaru akan dikirim ke ' . $email . '.');
            redirect('blog');

        case '/login':
            if (Auth::customerLogin(post('email'), post('password'))) {
                $to = $_SESSION['after_login'] ?? 'client';
                unset($_SESSION['after_login']);
                redirect($to);
            }
            flash(null, 'Email atau password salah (coba lagi maks. 5×/10 menit).');
            redirect('login');

        case '/register':
            $r = Auth::customerRegister(post('name'), post('email'), post('phone'), post('password'));
            if ($r['ok'] && Auth::customerLogin(post('email'), post('password'))) {
                flash('Selamat datang di JuraganWebsite, ' . post('name') . '!');
                redirect('client');
            }
            flash(null, $r['error'] ?? 'Pendaftaran gagal.');
            redirect('register');

        case '/cart':
            $act = post('action');
            if ($act === 'add' && post('slug') !== '') cart_add(post('slug'));
            if ($act === 'remove') cart_remove(post('slug'));
            if ($act === 'clear') cart_clear();
            redirect('cart');

        case '/checkout':
            $c = Auth::customer();
            if ($c === null) { $_SESSION['after_login'] = 'checkout'; redirect('login'); }
            $cart = cart();
            if (!$cart) redirect('cart');
            $items = [];
            $total = 0;
            foreach ($cart as $slug => $qty) {
                $p = Content::package($slug);
                if (!$p) continue;
                $items[] = ['slug' => $p['slug'], 'name' => $p['nameId'] ?? $p['name'], 'price' => (int) $p['price'], 'qty' => (int) $qty];
                $total += ((int) $p['price']) * (int) $qty;
            }
            if (!$items) redirect('cart');
            $method = post('paymentMethod') ?: 'transfer';
            $now = date('Y-m-d H:i:s');
            $invNum = 'INV-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $orderOk = DB::driver() !== 'none';
            if ($orderOk) {
                $orderId = uid('ord_');
                DB::insert('orders', [
                    'id' => $orderId, 'invoice' => $invNum, 'customerId' => $c['id'],
                    'customerName' => $c['name'], 'customerEmail' => $c['email'],
                    'items' => json_encode($items, JSON_UNESCAPED_UNICODE), 'subtotal' => $total,
                    'discount' => 0, 'tax' => 0, 'total' => $total, 'currency' => 'IDR',
                    'paymentMethod' => $method, 'paymentStatus' => 'pending', 'status' => 'pending',
                    'notes' => post('notes'), 'createdAt' => $now, 'updatedAt' => $now,
                ]);
                DB::insert('invoices', [
                    'id' => uid('inv_'), 'number' => $invNum, 'orderId' => $orderId,
                    'customerId' => $c['id'], 'customerName' => $c['name'], 'customerEmail' => $c['email'],
                    'items' => json_encode($items, JSON_UNESCAPED_UNICODE), 'subtotal' => $total,
                    'discount' => 0, 'tax' => 0, 'total' => $total, 'currency' => 'IDR',
                    'status' => 'unpaid', 'dueDate' => date('Y-m-d H:i:s', strtotime('+3 days')),
                    'notes' => '', 'createdAt' => $now, 'updatedAt' => $now,
                ]);
            }
            cart_clear();
            if ($orderOk) {
                flash('Pesanan dibuat! Tagihan ' . $invNum . ' menunggu pembayaran — cek Client Area.');
                redirect('client/invoices');
            }
            flash('Pesanan Anda dicatat. Tim kami akan menghubungi via WhatsApp untuk konfirmasi pembayaran.');
            redirect('client');

        case '/client/tickets':
            $c = Auth::customer();
            if ($c === null) redirect('login');
            $subject = post('subject'); $msg = post('message');
            if ($subject === '' || $msg === '') { flash(null, 'Subjek dan pesan wajib diisi.'); redirect('client/tickets'); }
            if (!Auth::throttle('ticket', 10)) {
                flash(null, 'Terlalu banyak tiket dari sesi ini — coba lagi dalam 10 menit.');
                redirect('client/tickets');
            }
            $num = 'TKT-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
            $now = date('Y-m-d H:i:s');
            if (DB::driver() !== 'none') {
                DB::insert('tickets', [
                    'id' => uid('tkt_'), 'number' => $num, 'customerId' => $c['id'],
                    'customerName' => $c['name'], 'customerEmail' => $c['email'],
                    'subject' => $subject, 'category' => post('category') ?: 'umum',
                    'priority' => 'normal', 'status' => 'open', 'department' => 'support',
                    'message' => $msg, 'tags' => '', 'createdAt' => $now, 'updatedAt' => $now,
                ]);
                flash('Tiket ' . $num . ' dibuat — tim support membalas maks. 1 jam (jam kerja).');
            } else {
                flash('Mode tanpa database: tiket dicatat sementara. Jalankan install.php di server.');
            }
            redirect('client/tickets');

        case '/admin/login':
            if (Auth::adminLogin(post('username'), post('password'))) {
                redirect('admin');
            }
            flash(null, 'Username atau password salah, atau melebihi batas percobaan.');
            redirect('admin/login');

        default:
            flash(null, 'Aksi tidak dikenal.');
            redirect('/');
    }
}
