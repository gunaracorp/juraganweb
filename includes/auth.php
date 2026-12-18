<?php
/**
 * Auth — sesi admin CMS & portal customer.
 * Admin: password_verify (kompatibel hosting-api/auth.php bcrypt).
 * Customer: password_hash/verify juga (kredensial baru); legacy sha256 dari
 * versi Node tetap diterima lalu di-upgrade ke bcrypt saat login sukses.
 * Rate limit login berbasis file (tanpa dependensi) — cocok shared hosting.
 */
declare(strict_types=1);

namespace JW;

final class Auth
{
    public static function boot(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_name('JWSESSID');
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure'   => (($_SERVER['HTTPS'] ?? '') !== '' && ($_SERVER['HTTPS'] ?? '') !== 'off'),
            ]);
            session_start();
        }
    }

    // ================= ADMIN =================
    public static function admin(): ?array
    {
        return $_SESSION['admin'] ?? null;
    }

    public static function adminLogin(string $username, string $password): bool
    {
        if (!self::allowAttempt('admin')) return false;
        $admin = Content::adminByUsername($username) ?? Content::adminByEmail($username);
        if ($admin === null) { self::recordAttempt('admin', false); return false; }

        $hash = (string) $admin['password'];
        $ok = password_verify($password, $hash);
        // legacy sha256 (64 hex) dari era Node — cocokkan lalu upgrade ke bcrypt
        if (!$ok && preg_match('/^[a-f0-9]{64}$/', $hash)) {
            $ok = hash_equals($hash, hash('sha256', $password));
            if ($ok) self::upgradeAdminPassword((string) $admin['id'], $password);
        }
        self::recordAttempt('admin', $ok);
        if (!$ok) return false;

        session_regenerate_id(true);
        $_SESSION['admin'] = [
            'id' => $admin['id'], 'username' => $admin['username'],
            'name' => $admin['name'], 'email' => $admin['email'], 'role' => $admin['role'],
        ];
        Content::updateAdminLogin((string) $admin['id']);
        return true;
    }

    private static function upgradeAdminPassword(string $id, string $plain): void
    {
        DB::exec('UPDATE ' . DB::t('admins') . ' SET password = ? WHERE id = ?', [password_hash($plain, PASSWORD_DEFAULT), $id]);
    }

    public static function adminLogout(): void
    {
        unset($_SESSION['admin']);
    }

    public static function changeAdminPassword(string $plain): ?bool
    {
        $a = self::admin();
        if ($a === null) return null;
        return DB::exec('UPDATE ' . DB::t('admins') . ' SET password = ?, updatedAt = ? WHERE id = ?',
            [password_hash($plain, PASSWORD_DEFAULT), date('Y-m-d H:i:s'), $a['id']]);
    }

    // ================= CUSTOMER =================
    public static function customer(): ?array
    {
        return $_SESSION['customer'] ?? null;
    }

    public static function customerLogin(string $email, string $password): bool
    {
        if (!self::allowAttempt('cust')) return false;
        $c = Content::customerByEmail($email);
        if ($c === null) { self::recordAttempt('cust', false); return false; }

        $hash = (string) $c['password'];
        $ok = password_verify($password, $hash);
        if (!$ok && preg_match('/^[a-f0-9]{64}$/', $hash)) {
            $ok = hash_equals($hash, hash('sha256', $password));
        }
        self::recordAttempt('cust', $ok);
        if (!$ok) return false;

        session_regenerate_id(true);
        $_SESSION['customer'] = ['id' => $c['id'], 'name' => $c['name'], 'email' => $c['email']];
        DB::exec('UPDATE ' . DB::t('customers') . ' SET lastLogin = ? WHERE id = ?', [date('Y-m-d H:i:s'), $c['id']]);
        return true;
    }

    public static function customerRegister(string $name, string $email, string $phone, string $password): array
    {
        // return ['ok'=>bool, 'error'=>?string]
        if (!is_valid_email($email)) return ['ok' => false, 'error' => 'Email tidak valid.'];
        if (strlen($password) < 8) return ['ok' => false, 'error' => 'Password minimal 8 karakter.'];
        if (Content::customerByEmail($email) !== null) return ['ok' => false, 'error' => 'Email sudah terdaftar. Silakan masuk.'];
        if (DB::driver() === 'none') return ['ok' => false, 'error' => 'Database belum diaktifkan. Jalankan install.php di server.'];

        $ok = DB::insert('customers', [
            'id' => uid('cus_'), 'email' => $email, 'name' => $name, 'phone' => $phone,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'status' => 'active', 'country' => 'Indonesia', 'notes' => '',
            'verified' => 1,
            'createdAt' => date('Y-m-d H:i:s'), 'updatedAt' => date('Y-m-d H:i:s'),
        ]);
        if ($ok !== true) return ['ok' => false, 'error' => 'Gagal menyimpan. Coba lagi.'];
        return ['ok' => true, 'error' => null];
    }

    public static function require_customer(): void
    {
        if (self::customer() === null) {
            $_SESSION['after_login'] = $_SERVER['REQUEST_URI'] ?? '/client';
            redirect('login');
        }
    }

    /** Throttle form publik: tiap pemanggilan = 1 hit; true selama hit ke-$max
     * dalam $window detik masih diizinkan. Berbeda dari allowAttempt (login):
     * sukses TIDAK mereset counter — murni pembatas laju. */
    public static function throttle(string $scope, int $max = 5, int $window = 600): bool
    {
        $f = self::rlFile();
        @mkdir(dirname($f), 0755, true);
        $data = [];
        $h = @fopen($f, 'r');
        if ($h) {
            @flock($h, LOCK_SH);
            $data = json_decode((string) stream_get_contents($h), true) ?: [];
            @flock($h, LOCK_UN);
            fclose($h);
        }
        $now = time();
        $hits = array_values(array_filter($data[$scope] ?? [], fn ($t) => ($now - (int) $t) < $window));
        $ok = count($hits) < $max;
        $hits[] = $now;
        $data[$scope] = $hits;
        @file_put_contents($f, json_encode($data), LOCK_EX);
        return $ok;
    }

    /** Sesi admin idle > \$seconds (default 2 jam) → auto-logout + flash. */
    public static function adminIdleGuard(int $seconds = 7200): void
    {
        if (($_SESSION['admin'] ?? null) === null) return;
        $now = time();
        $last = (int) ($_SESSION['admin_last'] ?? $now);
        if ($now - $last > $seconds) {
            self::adminLogout();
            flash(null, 'Sesi berakhir karena tidak aktif — silakan masuk kembali.');
            redirect('admin/login');
        }
        $_SESSION['admin_last'] = $now;
    }


    public static function logout_customer(): void
    {
        unset($_SESSION['customer']);
    }

    public static function logout_all(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    // ================= Rate limit (file-based) =================
    private static function rlFile(): string
    {
        return __DIR__ . '/../storage/ratelimit.json';
    }

    private static function allowAttempt(string $scope): bool
    {
        $f = self::rlFile();
        if (!is_file($f)) return true;
        $data = [];
        $h = @fopen($f, 'r');
        if ($h) {
            @flock($h, LOCK_SH); // baca konsisten saat proses lain menulis
            $data = json_decode((string) stream_get_contents($h), true) ?: [];
            @flock($h, LOCK_UN);
            fclose($h);
        }
        $now = time();
        $hits = array_values(array_filter($data[$scope] ?? [], fn ($t) => ($now - (int) $t) < 600));
        return count($hits) < 5;
    }

    private static function recordAttempt(string $scope, bool $success): void
    {
        $f = self::rlFile();
        @mkdir(dirname($f), 0755, true);
        $data = is_file($f) ? (json_decode((string) @file_get_contents($f), true) ?: []) : [];
        $now = time();
        $hits = array_values(array_filter($data[$scope] ?? [], fn ($t) => ($now - (int) $t) < 600));
        if ($success) {
            $hits = []; // sukses → reset
        } else {
            $hits[] = $now;
        }
        $data[$scope] = $hits;
        @file_put_contents($f, json_encode($data), LOCK_EX);
    }
}
