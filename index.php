<?php
/**
 * ============================================================
 * JuraganWebsite — Pure PHP 8.2 · Front Controller & Router
 * 100% shared hosting friendly: Apache + PHP, tanpa Node.js.
 * Semua request non-file masuk ke sini (lihat .htaccess).
 * ============================================================
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use JW\Content;
use JW\Auth;

$path = isset($_GET['p']) ? (string) $_GET['p'] : parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = '/' . trim((string) $path, '/');
if ($path !== '/') {
    $path = preg_replace('/\/+$/', '', $path) ?: '/';
}
$path = rawurldecode($path);

Content::boot();
Auth::boot();

// ---------- Aksi POST (PRG pattern) ----------
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    JW\routes_post($path);
    exit; // routes_post selalu redirect (PRG)
}

// ---------- Routing ----------
$segments = $path === '/' ? [] : explode('/', trim($path, '/'));

switch ($segments[0] ?? '') {
    case '':
        JW\page('home');
        break;

    // Halaman layanan (data-driven dari content/seed/services + packages)
    case 'pricing':      JW\page('pricing');   break;
    case 'compare':      JW\page('compare');   break;
    case 'hosting':      JW\page_service('hosting');        break;
    case 'vps':          JW\page_service('vps');            break;
    case 'cloud':        JW\page_service('cloud');          break;
    case 'ssl':          JW\page_service('ssl');            break;
    case 'domain':       JW\page_service('domain');         break;
    case 'email':        JW\page_service('email');          break;
    case 'wordpress':    JW\page_service('wordpress');      break;
    case 'website-builder': JW\page_service('website-builder'); break;
    case 'ai-builder':   JW\page_service('ai-builder');     break;

    case 'blog':
        isset($segments[1]) ? JW\page_blog_detail($segments[1]) : JW\page('blog');
        break;

    case 'knowledge':
        isset($segments[1]) ? JW\page_knowledge_detail($segments[1]) : JW\page('knowledge');
        break;

    case 'providers':
        isset($segments[1]) ? JW\page_provider_detail($segments[1]) : JW\page('providers');
        break;

    case 'portfolio':    JW\page('portfolio'); break;
    case 'about':        JW\page('about');     break;
    case 'contact':      JW\page('contact');   break;
    case 'login':        JW\page('login');     break;
    case 'register':     JW\page('register');  break;
    case 'cart':         JW\page('cart');      break;
    case 'checkout':     JW\page('checkout');  break;

    case 'client':
        Auth::require_customer();
        $tab = $segments[1] ?? 'dashboard';
        JW\page_client($tab);
        break;

    case 'logout':
        // Anti logout-forcing lintas situs: token CSRF wajib di query string
        if (hash_equals(\JW\csrf_token(), (string) ($_GET['t'] ?? ''))) {
            Auth::logout_customer();
            JW\redirect('/');
        }
        JW\redirect('client'); // token salah/absen → sesi dipertahankan
        break;

    case 'admin':
        // POST /admin?page=… dilayani langsung admin/index.php (Apache DirectoryIndex);
        // GET login = file admin/login.php; selain itu router CMS.
        if (($segments[1] ?? '') === 'login') {
            require __DIR__ . '/admin/login.php';
        } else {
            require __DIR__ . '/admin/index.php';
        }
        break;

    default:
        http_response_code(404);
        JW\page('404');
}
