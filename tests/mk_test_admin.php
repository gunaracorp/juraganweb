<?php
/** Bangun db/jw.sqlite dari content/seed/*.json (dev/testing tanpa MySQL) + admin tes.
 *  Nama tabel mengikuti JW\DB::SQLITE_TABLES (singular CamelCase). */
$repo = '/home/z/my-project/juraganweb';
$dbFile = $repo . '/db/jw.sqlite';
@mkdir(dirname($dbFile), 0755, true);
@unlink($dbFile);
@unlink($dbFile . '-wal');
@unlink($dbFile . '-shm');
$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$map = [
    'posts' => 'Post', 'knowledge' => 'KnowledgeArticle', 'knowledge_categories' => 'KnowledgeCategory',
    'competitors' => 'Competitor', 'service_packages' => 'ServicePackage', 'services' => 'Service',
    'portfolios' => 'Portfolio', 'testimonials' => 'Testimonial', 'settings' => 'Setting',
    'domain_tlds' => 'DomainTld', 'coupons' => 'Coupon', 'customers' => 'Customer',
    'orders' => 'Order', 'invoices' => 'Invoice', 'tickets' => 'Ticket',
];
foreach ($map as $name => $table) {
    $f = $repo . '/content/seed/' . $name . '.json';
    $rows = json_decode((string) @file_get_contents($f), true) ?: [];
    if (!$rows) continue;
    $cols = array_keys($rows[0]);
    $defs = [];
    foreach ($cols as $c) {
        $sample = $rows[0][$c];
        $type = is_int($sample) || is_float($sample) ? 'INTEGER' : 'TEXT';
        $defs[] = '"' . $c . '" ' . $type;
    }
    $pdo->exec('CREATE TABLE IF NOT EXISTS "' . $table . '" (' . implode(',', $defs) . ')');
    $ins = $pdo->prepare('INSERT INTO "' . $table . '" ("' . implode('","', $cols) . '") VALUES (' . rtrim(str_repeat('?,', count($cols)), ',') . ')');
    foreach ($rows as $r) {
        $vals = [];
        foreach ($cols as $c) $vals[] = is_array($r[$c]) ? json_encode($r[$c], JSON_UNESCAPED_UNICODE) : $r[$c];
        $ins->execute($vals);
    }
    echo "  ✓ {$table}: " . count($rows) . " baris\n";
}

$hash = password_hash('test1234', PASSWORD_DEFAULT);
$pdo->exec("CREATE TABLE IF NOT EXISTS \"Admin\" (\"id\" TEXT, \"username\" TEXT, \"password\" TEXT, \"name\" TEXT, \"email\" TEXT, \"role\" TEXT)");
$st = $pdo->prepare("INSERT OR REPLACE INTO \"Admin\" VALUES ('test_admin_1','admin',?,'Admin Test','admin@test.local','superadmin')");
$st->execute([$hash]);
$chk = $pdo->query("SELECT password FROM Admin WHERE username='admin'")->fetchColumn();
echo "admin verify: ", password_verify('test1234', (string) $chk) ? 'OK' : 'GAGAL', PHP_EOL;
