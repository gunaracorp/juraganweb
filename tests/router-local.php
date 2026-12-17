<?php
/**
 * Router pengganti .htaccess untuk php -S (tes lokal).
 * Jalankan: php -S 127.0.0.1:8099 tests/router-local.php
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$file = __DIR__ . '/..' . $uri;

// sitemap / rss dinamis
if ($uri === '/sitemap.xml') { require __DIR__ . '/../sitemap.php'; return true; }
if ($uri === '/rss.xml')     { require __DIR__ . '/../rss.php'; return true; }

// API → router hosting-api
if (preg_match('#^/(api|hosting-api)/([a-z0-9\-]+)(?:/([a-z0-9\-]+))?/?$#', $uri, $m)) {
    $_GET['endpoint'] = $m[2] . (isset($m[3]) && $m[3] !== '' ? '-' . $m[3] : '');
    chdir(__DIR__ . '/..');
    require __DIR__ . '/../hosting-api/index.php';
    return true;
}

if ($uri !== '/' && is_file($file)) { return false; }              // aset statis
if ($uri !== '/' && is_dir($file) && is_file($file . '/index.php')) {
    chdir($file);
    require $file . '/index.php';
    return true;
}
$_GET['p'] = ltrim($uri, '/');
chdir(__DIR__ . '/..');
require __DIR__ . '/../index.php';
return true;
