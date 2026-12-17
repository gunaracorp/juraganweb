<?php
/**
 * DB wrapper — PDO dengan dua driver:
 *  - MySQL   (produksi cPanel, tabel berprefiks jw_*, dari hosting-api/schema.sql)
 *  - SQLite  (lokal/dev/testing, tabel CamelCase seperti db/custom.db)
 * Bila tidak ada koneksi → null, dan ContentStore otomatis jatuh ke JSON seed.
 */
declare(strict_types=1);

namespace JW;

final class DB
{
    private static ?\PDO $pdo = null;
    private static string $driver = '';

    public static function pdo(): ?\PDO
    {
        if (self::$pdo !== null || self::$driver === 'none') return self::$pdo;

        $cfg = config('db');

        // 1) MySQL — hanya bila nama DB diisi (config.local.php)
        $m = $cfg['mysql'];
        if (!empty($m['name']) && !empty($m['user'])) {
            try {
                self::$pdo = new \PDO(
                    "mysql:host={$m['host']};dbname={$m['name']};charset={$m['charset']}",
                    $m['user'],
                    $m['pass'],
                    [
                        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                        \PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
                self::$driver = 'mysql';
                return self::$pdo;
            } catch (\Throwable) { /* lanjut ke sqlite */ }
        }

        // 2) SQLite (dev/testing) — bila file ada
        $sq = $cfg['sqlite'];
        if (is_file($sq)) {
            try {
                self::$pdo = new \PDO('sqlite:' . $sq, null, null, [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                ]);
                self::$pdo->exec('PRAGMA journal_mode = WAL');
                self::$driver = 'sqlite';
                return self::$pdo;
            } catch (\Throwable) { /* lanjut ke JSON */ }
        }

        self::$driver = 'none';
        return null;
    }

    public static function driver(): string
    {
        self::pdo();
        return self::$driver;
    }

    /** Pemetaan tabel logis → fisik per driver. */
    private const MYSQL_TABLES = [
        'posts' => 'jw_posts', 'knowledge' => 'jw_knowledge_articles',
        'knowledge_categories' => 'jw_knowledge_categories', 'competitors' => 'jw_competitors',
        'service_packages' => 'jw_service_packages', 'services' => 'jw_services',
        'portfolios' => 'jw_portfolios', 'testimonials' => 'jw_testimonials',
        'settings' => 'jw_settings', 'domain_tlds' => 'jw_domain_tlds',
        'customers' => 'jw_customers', 'orders' => 'jw_orders', 'invoices' => 'jw_invoices',
        'tickets' => 'jw_tickets', 'ticket_replies' => 'jw_ticket_replies',
        'admins' => 'jw_admins', 'media' => 'jw_media', 'messages' => 'jw_messages',
        'subscribers' => 'jw_subscribers', 'coupons' => 'jw_coupons', 'pages' => 'jw_pages',
    ];
    private const SQLITE_TABLES = [
        'posts' => 'Post', 'knowledge' => 'KnowledgeArticle',
        'knowledge_categories' => 'KnowledgeCategory', 'competitors' => 'Competitor',
        'service_packages' => 'ServicePackage', 'services' => 'Service',
        'portfolios' => 'Portfolio', 'testimonials' => 'Testimonial',
        'settings' => 'Setting', 'domain_tlds' => 'DomainTld',
        'customers' => 'Customer', 'orders' => 'Order', 'invoices' => 'Invoice',
        'tickets' => 'Ticket', 'ticket_replies' => 'TicketReply',
        'admins' => 'Admin', 'media' => 'Media', 'messages' => 'Message',
        'subscribers' => 'Subscriber', 'coupons' => 'Coupon', 'pages' => 'Page',
    ];

    public static function t(string $logical): string
    {
        self::pdo();
        $map = self::$driver === 'mysql' ? self::MYSQL_TABLES : self::SQLITE_TABLES;
        return $map[$logical] ?? $logical;
    }

    /** Query helper; kembalikan rows atau null bila DB tidak tersedia. */
    public static function rows(string $sql, array $params = []): ?array
    {
        $pdo = self::pdo();
        if ($pdo === null) return null;
        try {
            $st = $pdo->prepare($sql);
            $st->execute($params);
            return $st->fetchAll();
        } catch (\Throwable $e) {
            if (config('app.debug')) error_log('DB rows: ' . $e->getMessage());
            return null;
        }
    }

    public static function row(string $sql, array $params = []): ?array
    {
        $rows = self::rows($sql, $params);
        return $rows[0] ?? null;
    }

    /** Eksekusi tulis (insert/update/delete); kembalikan affected rows / null. */
    public static function exec(string $sql, array $params = []): ?int
    {
        $pdo = self::pdo();
        if ($pdo === null) return null;
        try {
            $st = $pdo->prepare($sql);
            $st->execute($params);
            return $st->rowCount();
        } catch (\Throwable $e) {
            if (config('app.debug')) error_log('DB exec: ' . $e->getMessage());
            return null;
        }
    }

    public static function insert(string $logical, array $data): ?bool
    {
        $pdo = self::pdo();
        if ($pdo === null) return null;
        $table = self::t($logical);
        $cols = array_keys($data);
        $ph = array_map(fn ($c) => ':' . $c, $cols);
        $sql = "INSERT INTO {$table} (" . implode(',', $cols) . ') VALUES (' . implode(',', $ph) . ')';
        try {
            $st = $pdo->prepare($sql);
            return $st->execute($data);
        } catch (\Throwable $e) {
            if (config('app.debug')) error_log('DB insert: ' . $e->getMessage());
            return null;
        }
    }

    public static function lastId(): ?string
    {
        $pdo = self::pdo();
        return $pdo === null ? null : (string) $pdo->lastInsertId();
    }
}
