<?php
/** /rss.xml — RSS 2.0 feed blog (DB → seed). */
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

use JW\Content;
use function JW\{config};

header('Content-Type: application/rss+xml; charset=utf-8');
$base = rtrim(JW\url('/'), '/');
$siteName = JW\Content::setting('siteName', config('app.name'));
$desc = JW\Content::setting('description', config('seo.defaultDesc'));

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
echo "<channel>\n";
echo '  <title>' . htmlspecialchars($siteName . ' — Blog', ENT_XML1) . "</title>\n";
echo '  <link>' . htmlspecialchars($base . '/blog', ENT_XML1) . "</link>\n";
echo '  <description>' . htmlspecialchars($desc, ENT_XML1) . "</description>\n";
echo '  <language>id-id</language>' . "\n";
echo '  <atom:link href="' . htmlspecialchars($base . '/rss.xml', ENT_XML1) . '" rel="self" type="application/rss+xml"/>' . "\n";
foreach (Content::posts(20) as $p) {
    $link = $base . '/blog/' . $p['slug'];
    $ts = is_numeric($p['createdAt']) ? (int) $p['createdAt'] : (strtotime((string) $p['createdAt']) ?: time());
    $dt = date('r', $ts);
    echo "  <item>\n";
    echo '    <title>' . htmlspecialchars((string) $p['titleId'], ENT_XML1) . "</title>\n";
    echo '    <link>' . htmlspecialchars($link, ENT_XML1) . "</link>\n";
    echo '    <guid isPermaLink="true">' . htmlspecialchars($link, ENT_XML1) . "</guid>\n";
    echo '    <pubDate>' . $dt . "</pubDate>\n";
    echo '    <category>' . htmlspecialchars((string) ($p['category'] ?? ''), ENT_XML1) . "</category>\n";
    echo '    <description>' . htmlspecialchars((string) ($p['excerptId'] ?? ''), ENT_XML1) . "</description>\n";
    echo "  </item>\n";
}
echo "</channel>\n</rss>";
