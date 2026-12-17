<?php
/**
 * Konfigurasi JuraganWebsite — override lewat /config.local.php (tidak ikut repo).
 * Urutan: default → config.local.php (kredensial produksi cPanel).
 */
declare(strict_types=1);

namespace JW;

function config(?string $key = null, mixed $default = null): mixed
{
    static $cfg = null;
    if ($cfg === null) {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['SERVER_PORT'] ?? null) == 443)
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $base = 'http' . ($https ? 's' : '') . '://' . $host;

        $cfg = [
            'app' => [
                'name'     => 'JuraganWebsite',
                'company'  => 'PT Digital Bisnis Manajemen (Digiman)',
                'since'    => 2007,
                'env'      => 'production',
                'timezone' => 'Asia/Jakarta',
                'debug'    => false,
            ],
            'url' => [
                'base'   => getenv('SITE_URL') ?: $base, // dipakai canonical/sitemap; set di config.local.php
            ],
            'db' => [
                // 'driver' => auto: mysql bila kredensial ada, lalu sqlite (lokal/dev), lalu JSON seed
                'mysql' => [
                    'host'    => 'localhost',
                    'name'    => '',
                    'user'    => '',
                    'pass'    => '',
                    'charset' => 'utf8mb4',
                ],
                'sqlite' => __DIR__ . '/../db/jw.sqlite',
                'prefix' => 'jw_',
            ],
            'admin' => [
                'username'        => 'admin',
                'email'           => 'juraganwebsite10@gmail.com',
                'name'            => 'Administrator JuraganWebsite',
                // WAJIB diganti lewat config.local.php saat install produksi
                'password'        => getenv('ADMIN_PASSWORD') ?: 'Juragan2007!',
            ],
            'contact' => [
                'whatsapp' => '6281234567890',
                'email'    => 'juraganwebsite10@gmail.com',
                'phone'    => '+62 812-3456-7890',
                'address'  => 'Jakarta, Indonesia',
                'hours'    => 'Senin–Sabtu, 09.00–18.00 WIB',
            ],
            'social' => [
                'instagram' => 'https://instagram.com/juraganwebsite',
                'facebook'  => 'https://facebook.com/juraganwebsite',
                'youtube'   => '',
                'tiktok'    => '',
                'linkedin'  => '',
            ],
            'seo' => [
                'titleSuffix'  => ' | JuraganWebsite',
                'defaultTitle' => 'JuraganWebsite — Jasa Pembuatan Website, Hosting & Domain Profesional Sejak 2007',
                'defaultDesc'  => 'Mitra digital bisnis Indonesia sejak 2007: jasa pembuatan website, hosting murah, VPS cloud, domain, email bisnis, WordPress, dan website builder AI. Bergaransi & support lokal 24/7.',
                'twitter'      => '@juraganwebsite',
                'verification' => ['google' => '', 'bing' => ''],
                'analytics'    => '', // GA4 Measurement ID
            ],
        ];

        $local = __DIR__ . '/../config.local.php';
        if (is_file($local)) {
            $cfg = array_replace_recursive($cfg, require $local);
        }
        date_default_timezone_set($cfg['app']['timezone']);
    }
    if ($key === null) return $cfg;
    $cur = $cfg;
    foreach (explode('.', $key) as $k) {
        if (!is_array($cur) || !array_key_exists($k, $cur)) return $default;
        $cur = $cur[$k];
    }
    return $cur;
}
