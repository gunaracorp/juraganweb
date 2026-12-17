<?php
/** /sitemap.xml — URL dinamis: halaman statis + blog + knowledge + providers (DB → seed). */
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

use JW\Content;

header('Content-Type: application/xml; charset=utf-8');
$base = rtrim(JW\url('/'), '/');
$now = date('Y-m-d');
$urls = [];

$statics = [
    ['/', '1.0', 'daily'], ['/pricing', '0.9', 'weekly'], ['/hosting', '0.9', 'weekly'],
    ['/vps', '0.9', 'weekly'], ['/cloud', '0.85', 'weekly'], ['/ssl', '0.85', 'weekly'],
    ['/domain', '0.85', 'weekly'], ['/email', '0.8', 'weekly'], ['/wordpress', '0.85', 'weekly'],
    ['/website-builder', '0.85', 'weekly'], ['/ai-builder', '0.8', 'weekly'],
    ['/portfolio', '0.7', 'monthly'], ['/about', '0.6', 'monthly'], ['/contact', '0.6', 'monthly'],
    ['/compare', '0.7', 'monthly'], ['/blog', '0.8', 'daily'], ['/knowledge', '0.8', 'weekly'],
    ['/providers', '0.8', 'weekly'], ['/login', '0.3', 'yearly'], ['/register', '0.3', 'yearly'],
];
foreach ($statics as [$p, $pr, $ch]) $urls[] = [$base . $p, $now, $ch, $pr];

foreach (Content::posts() as $p) {
    $d = is_numeric($p['updatedAt']) ? date('Y-m-d', (int) $p['updatedAt']) : $now;
    $urls[] = [$base . '/blog/' . $p['slug'], $d, 'weekly', '0.75'];
}
foreach (Content::knowledge() as $k) {
    $d = is_numeric($k['updatedAt']) ? date('Y-m-d', (int) $k['updatedAt']) : $now;
    $urls[] = [$base . '/knowledge/' . $k['slug'], $d, 'monthly', '0.7'];
}
foreach (Content::competitors() as $c) {
    $urls[] = [$base . '/providers/' . $c['slug'], $now, 'monthly', '0.7'];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$loc, $lastmod, $changefreq, $priority]) {
    echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc><lastmod>{$lastmod}</lastmod><changefreq>{$changefreq}</changefreq><priority>{$priority}</priority></url>\n";
}
echo '</urlset>';
