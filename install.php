<?php
/**
 * install.php — Setup sekali jalan untuk shared hosting (cPanel):
 *  1. Cek koneksi MySQL dari config.local.php
 *  2. Buat semua tabel (hosting-api/schema.sql)
 *  3. Seed konten awal dari content/seed/*.json
 *  4. Buat akun admin default (username config admin.username, password config admin.password)
 * Setelah sukses → HAPUS FILE INI (atau rename) demi keamanan.
 */
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

use function JW\{config, e, url};
use JW\DB;

// Guard anti-re-run: bila admin default sudah ada di DB, tampilkan banner
// 'sudah terinstal' dan tolak form (bisa dipaksa dengan ?force=1).
$installed = DB::driver() !== 'none'
    && DB::row('SELECT id FROM ' . DB::t('admins') . ' WHERE username = ?', [(string) config('admin.username')]) !== null;
if ($installed && ($_GET['force'] ?? '') !== '1') {
    header('Content-Type: text/html; charset=utf-8');
    exit('<!doctype html><html lang="id"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Instalasi — JuraganWebsite</title></head>'
        . '<body style="font-family:system-ui,sans-serif;max-width:640px;margin:80px auto;padding:0 20px;line-height:1.6">'
        . '<h1>✅ Sistem sudah terinstal</h1>'
        . '<p>Admin default sudah ada di database — tidak ada yang perlu diinstal ulang.</p>'
        . '<ul><li>Masuk CMS: <a href="' . e(url('admin/login')) . '">admin/login</a></li>'
        . '<li><strong>Keamanan:</strong> hapus atau rename <code>install.php</code> dari server.</li></ul>'
        . '<p style="color:#888">Instal ulang paksa? Tambahkan <code>?force=1</code> (data aman: seed hanya mengisi tabel kosong).</p>'
        . '<p style="color:#888">v' . e(\JW\JW_VERSION) . '</p>'
        . '</body></html>');
}

header('Content-Type: text/html; charset=utf-8');
$done = false;
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    try {
        $m = config('db.mysql');
        if (empty($m['name']) || empty($m['user'])) {
            throw new RuntimeException('Isi dulu db.mysql di config.local.php (host, name, user, pass).');
        }
        $pdo = new PDO(
            "mysql:host={$m['host']};dbname={$m['name']};charset={$m['charset']}",
            $m['user'], $m['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // 1) schema
        $sql = (string) file_get_contents(__DIR__ . '/hosting-api/schema.sql');
        foreach (array_filter(array_map('trim', preg_split('/;\s*[\r\n]+/', $sql) ?: [])) as $stmt) {
            if ($stmt !== '' && !str_starts_with($stmt, '--')) $pdo->exec($stmt);
        }

        // 2) seed konten dari JSON (hanya tabel yang masih kosong)
        $seedMap = [
            'settings' => 'jw_settings', 'posts' => 'jw_posts', 'knowledge' => 'jw_knowledge_articles',
            'competitors' => 'jw_competitors', 'service_packages' => 'jw_service_packages',
            'services' => 'jw_services', 'portfolios' => 'jw_portfolios', 'testimonials' => 'jw_testimonials',
            'domain_tlds' => 'jw_domain_tlds', 'customers' => 'jw_customers',
            'orders' => 'jw_orders', 'invoices' => 'jw_invoices', 'tickets' => 'jw_tickets',
        ];
        $seeded = [];
        foreach ($seedMap as $jsonName => $table) {
            $n = (int) $pdo->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();
            if ($n > 0) continue;
            $rows = json_decode((string) @file_get_contents(__DIR__ . "/content/seed/{$jsonName}.json"), true) ?: [];
            foreach ($rows as $row) {
                if (empty($row)) continue;
                $cols = array_keys($row);
                $ph = implode(',', array_fill(0, count($cols), '?'));
                $colsSql = '`' . implode('`,`', $cols) . '`';
                try {
                    $st = $pdo->prepare("INSERT IGNORE INTO `{$table}` ({$colsSql}) VALUES ({$ph})");
                    $st->execute(array_map(fn ($v) => is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : $v, array_values($row)));
                } catch (Throwable $ex) { /* kolom opsional beda — lewati baris */ }
            }
            $seeded[$table] = count($rows);
        }

        // 3) admin default
        $u = config('admin.username');
        $ex = $pdo->prepare('SELECT id FROM jw_admins WHERE username = ?');
        $ex->execute([$u]);
        if (!$ex->fetch()) {
            $st = $pdo->prepare('INSERT INTO jw_admins (id, username, password, name, email, role, createdAt, updatedAt) VALUES (?,?,?,?,?,?,NOW(),NOW())');
            $st->execute([
                'adm_' . bin2hex(random_bytes(10)), $u,
                password_hash((string) config('admin.password'), PASSWORD_DEFAULT),
                (string) config('admin.name'), (string) config('admin.email'), 'superadmin',
            ]);
            $adminMsg = 'Admin dibuat: username <strong>' . e((string) $u) . '</strong> — password dari config.local.php (segera ganti di CMS → Profil).';
        } else {
            $adminMsg = 'Admin "' . e((string) $u) . '" sudah ada — tidak diubah.';
        }

        $done = true;
    } catch (Throwable $ex) {
        $errors[] = $ex->getMessage();
    }
}
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Installer — JuraganWebsite</title><meta name="robots" content="noindex">
<link rel="stylesheet" href="<?= e(url('assets/css/jw-base.css')) ?>?v=1">
<link rel="stylesheet" href="<?= e(url('assets/css/jw-app.css')) ?>?v=1">
</head>
<body class="flex min-h-screen items-center justify-center bg-muted/40 p-4">
<div class="w-full max-w-xl">
  <div class="mb-6 text-center">
    <img src="<?= e(url('assets/img/logo.svg')) ?>" class="mx-auto h-14 w-14" alt="">
    <h1 class="mt-3 text-2xl font-extrabold">Installer Juragan<span class="text-primary">Website</span></h1>
    <p class="mt-1 text-sm text-muted-foreground">Setup database MySQL di shared hosting — sekali jalan.</p>
  </div>

  <?php if ($done): ?>
  <div class="rounded-3xl border border-emerald-300 bg-card p-6">
    <h2 class="text-xl font-bold text-emerald-600">✅ Instalasi Berhasil!</h2>
    <ul class="mt-3 list-inside list-disc space-y-1 text-sm text-muted-foreground">
      <li>Semua tabel dibuat (schema.sql)</li>
      <li>Konten awal di-seed dari content/seed</li>
      <li><?= $adminMsg ?? '' ?></li>
    </ul>
    <div class="mt-5 rounded-xl bg-yellow-50 border border-yellow-300 p-4 text-sm text-yellow-800">
      ⚠️ <strong>Hapus atau rename file install.php sekarang</strong> demi keamanan.
    </div>
    <div class="mt-5 flex flex-wrap gap-3">
      <a href="<?= e(url('/')) ?>" class="rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground">Buka Website</a>
      <a href="<?= e(url('admin/login')) ?>" class="rounded-full border border-border px-5 py-2.5 text-sm font-semibold">Masuk CMS</a>
    </div>
  </div>

  <?php else: ?>
  <div class="rounded-3xl border border-border bg-card p-6">
    <h2 class="font-bold">Prasyarat</h2>
    <ol class="mt-2 list-inside list-decimal space-y-2 text-sm text-muted-foreground">
      <li>cPanel → <strong>MySQL Databases</strong>: buat database + user, beri ALL PRIVILEGES.</li>
      <li>Buat file <code>config.local.php</code> di root repo:</li>
    </ol>
    <pre class="mt-2 overflow-x-auto rounded-xl bg-muted p-4 text-xs">&lt;?php
return ['db' =&gt; ['mysql' =&gt; [
    'host' =&gt; 'localhost',
    'name' =&gt; 'cpaneluser_juragan',
    'user' =&gt; 'cpaneluser_juragan',
    'pass' =&gt; 'PASSWORD_MYSQL',
]]];</pre>
    <ol class="mt-2 list-inside list-decimal space-y-2 text-sm text-muted-foreground" start="3">
      <li>(Opsional) set password admin: <code>'admin' =&gt; ['password' =&gt; 'RAHASIA_KUAT']</code></li>
      <li>Tekan tombol di bawah — tabel & seed dibuat otomatis.</li>
    </ol>
    <?php foreach ($errors as $er): ?>
    <div class="mt-4 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-700"><?= e($er) ?></div>
    <?php endforeach; ?>
    <form method="post" class="mt-5">
      <button type="submit" class="w-full rounded-full bg-primary px-4 py-3 text-sm font-semibold text-primary-foreground hover:bg-primary/90">🚀 Jalankan Instalasi</button>
    </form>
    <p class="mt-4 text-xs text-muted-foreground">Tanpa database pun website tetap hidup (mode JSON seed) — installer hanya perlu untuk CMS penuh & portal client.</p>
    <p class="mt-1 text-xs"><a class="text-primary hover:underline" href="<?= e(url('/')) ?>">← Lihat website (mode JSON)</a></p>
  </div>
  <?php endif; ?>
</div>
</body>
</html>
