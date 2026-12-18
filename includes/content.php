<?php
/**
 * ContentStore — satu pintu konten untuk site, CMS, dan portal.
 * Urutan sumber: MySQL (produksi) → SQLite (dev) → JSON seed (fallback; site tetap hidup
 * sebelum install database — unik untuk shared hosting).
 */
declare(strict_types=1);

namespace JW;

final class Content
{
    private static array $json = [];
    private static array $cache = [];
    private static ?string $mode = null;

    /** 'mysql' | 'sqlite' | 'json' */
    public static function mode(): string
    {
        if (self::$mode === null) {
            $d = DB::driver();
            self::$mode = $d === 'none' ? 'json' : $d;
        }
        return self::$mode;
    }

    public static function boot(): void
    {
        self::settings();
    }

    // ---------- sumber JSON ----------
    private static function json(string $name): array
    {
        if (!isset(self::$json[$name])) {
            $f = __DIR__ . '/../content/seed/' . $name . '.json';
            self::$json[$name] = is_file($f) ? (json_decode((string) file_get_contents($f), true) ?? []) : [];
        }
        return self::$json[$name];
    }

    private static function fromDb(string $table, string $where = '', array $params = [], string $order = '', int $limit = 0): ?array
    {
        if (self::mode() === 'json') return null;
        $sql = "SELECT * FROM " . DB::t($table) . ($where !== '' ? " WHERE {$where}" : '')
            . ($order !== '' ? " ORDER BY {$order}" : '') . ($limit > 0 ? " LIMIT {$limit}" : '');
        return DB::rows($sql, $params);
    }

    private static function pick(string $key, callable $dbFetch, string $jsonName, ?callable $filter = null): array
    {
        if (isset(self::$cache[$key])) return self::$cache[$key];
        $rows = $dbFetch();
        if ($rows === null) {
            $rows = self::json($jsonName);
            if ($filter) $rows = array_values(array_filter($rows, $filter));
        }
        self::$cache[$key] = $rows;
        return $rows;
    }

    // ---------- Settings ----------
    public static function settings(): array
    {
        if (isset(self::$cache['settings'])) return self::$cache['settings'];
        $rows = self::fromDb('settings');
        if ($rows === null) $rows = self::json('settings');
        $out = [];
        foreach ($rows as $r) {
            $k = $r['key'] ?? '';
            if ($k !== '') $out[$k] = $r['valueId'] ?? $r['value'] ?? '';
        }
        return self::$cache['settings'] = $out;
    }

    public static function setting(string $key, string $default = ''): string
    {
        $s = self::settings();
        $v = (string) ($s[$key] ?? '');
        return $v !== '' ? $v : $default;
    }

    // ---------- Blog ----------
    public static function posts(int $limit = 0, bool $publishedOnly = true): array
    {
        return self::pick('posts' . ($publishedOnly ? '_pub' : '_all') . $limit,
            fn () => self::fromDb('posts',
                $publishedOnly ? "published = 1 AND status = 'published'" : '',
                [], 'createdAt DESC', $limit),
            'posts',
            $publishedOnly ? fn ($r) => ($r['published'] ?? 0) == 1 && ($r['status'] ?? '') === 'published' : null
        );
    }

    public static function post(string $slug, bool $publishedOnly = true): ?array
    {
        $slug = strtolower($slug);
        $where = 'LOWER(slug) = ?' . ($publishedOnly ? " AND published = 1 AND status = 'published'" : '');
        $rows = self::fromDb('posts', $where, [strtolower($slug)]);
        if ($rows === null) {
            foreach (self::posts(0, $publishedOnly) as $p) {
                if (strtolower((string) $p['slug']) === $slug) return $p;
            }
            return null;
        }
        return $rows[0] ?? null;
    }

    // ---------- Knowledge base ----------
    public static function knowledge(int $limit = 0): array
    {
        return self::pick('knowledge' . $limit,
            fn () => self::fromDb('knowledge', "published = 1", [], 'createdAt DESC', $limit),
            'knowledge', fn ($r) => ($r['published'] ?? 0) == 1);
    }

    public static function knowledgeArticle(string $slug, bool $publishedOnly = true): ?array
    {
        $slug = strtolower($slug);
        // JSON-mode fallback memakai knowledge() (published saja) — di mode JSON
        // tidak ada penulisan admin, sehingga draft tidak eksis.
        $where = 'LOWER(slug) = ?' . ($publishedOnly ? ' AND published = 1' : '');
        $rows = self::fromDb('knowledge', $where, [strtolower($slug)]);
        if ($rows === null) {
            foreach (self::knowledge() as $k) {
                if (strtolower((string) $k['slug']) === $slug) return $k;
            }
            return null;
        }
        return $rows[0] ?? null;
    }

    // ---------- Kompetitor/provider ----------
    public static function competitors(): array
    {
        return self::pick('competitors', fn () => self::fromDb('competitors', 'active = 1', [], '"order" ASC'), 'competitors', fn ($r) => ($r['active'] ?? 0) == 1);
    }

    public static function competitor(string $slug): ?array
    {
        $slug = strtolower($slug);
        $rows = self::fromDb('competitors', 'LOWER(slug) = ?', [strtolower($slug)]);
        if ($rows === null) {
            foreach (self::competitors() as $c) {
                if (strtolower((string) $c['slug']) === $slug) return $c;
            }
            return null;
        }
        return $rows[0] ?? null;
    }

    // ---------- Paket & layanan ----------
    public static function packages(?string $category = null): array
    {
        $key = 'packages' . ($category ?? '_all');
        return self::pick($key,
            fn () => self::fromDb('service_packages', $category ? 'active = 1 AND category = ?' : 'active = 1',
                $category ? [$category] : [], '"order" ASC'),
            'service_packages',
            function ($r) use ($category) {
                if (($r['active'] ?? 0) != 1) return false;
                return $category === null || strtolower((string) $r['category']) === strtolower($category);
            });
    }

    public static function package(string $slug): ?array
    {
        foreach (self::packages() as $p) {
            if ($p['slug'] === $slug) return $p;
        }
        return null;
    }

    public static function services(): array
    {
        return self::pick('services', fn () => self::fromDb('services', 'active = 1', [], '"order" ASC'), 'services', fn ($r) => ($r['active'] ?? 0) == 1);
    }

    // ---------- Portfolio & testimoni ----------
    public static function portfolios(): array
    {
        return self::pick('portfolios', fn () => self::fromDb('portfolios', 'status = \'published\'', [], 'featured DESC, "order" ASC'), 'portfolios', fn ($r) => ($r['status'] ?? '') === 'published');
    }

    public static function testimonials(): array
    {
        return self::pick('testimonials', fn () => self::fromDb('testimonials', 'active = 1', [], '"order" ASC'), 'testimonials', fn ($r) => ($r['active'] ?? 0) == 1);
    }

    // ---------- Domain TLD ----------
    public static function tlds(): array
    {
        return self::pick('tlds', fn () => self::fromDb('domain_tlds', 'active = 1', [], 'popular DESC, tld ASC'), 'domain_tlds', fn ($r) => ($r['active'] ?? 0) == 1);
    }

    // ---------- Customers (portal) ----------
    public static function customerByEmail(string $email): ?array
    {
        $rows = self::fromDb('customers', 'LOWER(email) = ?', [strtolower($email)]);
        if ($rows === null) {
            foreach (self::json('customers') as $c) {
                if (strtolower((string) $c['email']) === strtolower($email)) return $c;
            }
            return null;
        }
        return $rows[0] ?? null;
    }

    public static function customerOrders(string $email): array
    {
        $rows = self::fromDb('orders', 'LOWER(customerEmail) = ?', [strtolower($email)], 'createdAt DESC');
        if ($rows === null) {
            return array_values(array_filter(self::json('orders'),
                fn ($r) => strtolower((string) ($r['customerEmail'] ?? '')) === strtolower($email)));
        }
        return $rows;
    }

    public static function customerInvoices(string $email): array
    {
        $rows = self::fromDb('invoices', 'LOWER(customerEmail) = ?', [strtolower($email)], 'createdAt DESC');
        if ($rows === null) {
            return array_values(array_filter(self::json('invoices'),
                fn ($r) => strtolower((string) ($r['customerEmail'] ?? '')) === strtolower($email)));
        }
        return $rows;
    }

    public static function customerTickets(string $email): array
    {
        $rows = self::fromDb('tickets', 'LOWER(customerEmail) = ?', [strtolower($email)], 'createdAt DESC');
        if ($rows === null) {
            return array_values(array_filter(self::json('tickets'),
                fn ($r) => strtolower((string) ($r['customerEmail'] ?? '')) === strtolower($email)));
        }
        return $rows;
    }

    // ---------- Pesan & newsletter (untuk CMS) ----------
    public static function saveMessage(string $name, string $email, string $subject, string $body): bool
    {
        if (DB::driver() === 'none') return false;
        return DB::insert('messages', [
            'id' => uid('msg_'), 'name' => $name, 'email' => $email,
            'subject' => $subject, 'message' => $body,
            'status' => 'new', 'createdAt' => date('Y-m-d H:i:s'), 'updatedAt' => date('Y-m-d H:i:s'),
        ]) === true;
    }

    public static function saveSubscriber(string $email): bool
    {
        if (DB::driver() === 'none') return false;
        // anti-duplikat: email UNIQUE di schema — cek dulu agar flash jujur
        if (DB::row('SELECT id FROM ' . DB::t('subscribers') . ' WHERE email = ?', [$email]) !== null) return false;
        return DB::insert('subscribers', [
            'id' => uid('sub_'), 'email' => $email, 'status' => 'active',
            'createdAt' => date('Y-m-d H:i:s'), 'updatedAt' => date('Y-m-d H:i:s'),
        ]) === true;
    }

    // ---------- Admin (CMS) ----------
    public static function adminByUsername(string $username): ?array
    {
        $rows = self::fromDb('admins', 'LOWER(username) = ?', [strtolower($username)]);
        if ($rows === null) return null; // CMS butuh DB
        return $rows[0] ?? null;
    }

    public static function adminByEmail(string $email): ?array
    {
        $rows = self::fromDb('admins', 'LOWER(email) = ?', [strtolower($email)]);
        return $rows[0] ?? null;
    }

    public static function updateAdminLogin(string $id): void
    {
        DB::exec('UPDATE ' . DB::t('admins') . ' SET lastLogin = ? WHERE id = ?', [date('Y-m-d H:i:s'), $id]);
    }

    // ---------- Statistik dashboard ----------
    public static function stats(): array
    {
        $s = ['mode' => self::mode(), 'posts' => 0, 'knowledge' => 0, 'messages' => 0, 'subscribers' => 0, 'customers' => 0, 'orders' => 0, 'media' => 0];
        if (self::mode() === 'json') return $s;
        foreach (['posts' => 'posts', 'knowledge' => 'knowledge', 'customers' => 'customers', 'orders' => 'orders', 'media' => 'media'] as $k => $t) {
            $r = DB::row('SELECT COUNT(*) AS n FROM ' . DB::t($t));
            $s[$k] = (int) ($r['n'] ?? 0);
        }
        foreach (['messages' => "status = 'new'", 'subscribers' => ''] as $k => $where) {
            $r = DB::row('SELECT COUNT(*) AS n FROM ' . DB::t($k === 'messages' ? 'messages' : 'subscribers') . ($where ? " WHERE {$where}" : ''));
            $s[$k] = (int) ($r['n'] ?? 0);
        }
        return $s;
    }
}
