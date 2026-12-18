<?php
/** Helper global — escaping, URL, format, markdown mini, slug, CSRF. */
declare(strict_types=1);

namespace JW;

function e(mixed $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/'): string
{
    return rtrim(config('url.base'), '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/')) . '?v=1.0.0';
}

function money(int|float|null $n): string
{
    return 'Rp ' . number_format((float) ($n ?? 0), 0, ',', '.');
}

function date_id(string|int|null $dt, bool $withTime = false): string
{
    if ($dt === null || $dt === '') return '';
    $ts = is_numeric($dt) ? (int) $dt : strtotime((string) $dt);
    if ($ts <= 0) return '';
    $bln = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $out = (int) date('j', $ts) . ' ' . $bln[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    return $withTime ? $out . ' ' . date('H:i', $ts) . ' WIB' : $out;
}

function ago(string|int|null $dt): string
{
    if ($dt === null || $dt === '') return '';
    $ts = is_numeric($dt) ? (int) $dt : strtotime((string) $dt);
    $d = time() - $ts;
    if ($d < 60) return 'baru saja';
    if ($d < 3600) return floor($d / 60) . ' menit lalu';
    if ($d < 86400) return floor($d / 3600) . ' jam lalu';
    if ($d < 2592000) return floor($d / 86400) . ' hari lalu';
    return date_id($dt);
}

function str_limit(string $s, int $n = 120): string
{
    $s = trim(preg_replace('/\s+/', ' ', strip_tags($s)) ?? '');
    return mb_strlen($s) <= $n ? $s : mb_substr($s, 0, $n - 1) . '…';
}

function slugify(string $s): string
{
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s) ?? '';
    return trim($s, '-') ?: 'untitled-' . substr(md5(uniqid()), 0, 6);
}

function uid(string $prefix = ''): string
{
    return $prefix . bin2hex(random_bytes(12));
}

function redirect(string $to): never
{
    header('Location: ' . (str_starts_with($to, 'http') ? $to : url($to)));
    exit;
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $sent = (string) ($_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
    return $sent !== '' && hash_equals((string) ($_SESSION['csrf'] ?? ''), $sent);
}

function post(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $default));
}

function is_valid_email(string $email): bool
{
    return strlen($email) <= 160 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/** Mini-markdown aman untuk konten artikel (heading, bold, italic, list, link, paragraf). */
function md(string $text): string
{
    $text = str_replace("\r\n", "\n", $text);
    $text = strip_tags($text);
    $lines = explode("\n", $text);
    $html = [];
    $inList = false;
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            if ($inList) { $html[] = '</ul>'; $inList = false; }
            continue;
        }
        // escape dulu, lalu sisipkan markup terbatas
        $safe = e($line);
        // bold & italic
        $safe = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $safe) ?? $safe;
        $safe = preg_replace('/(?<!\*)\*([^*]+)\*(?!\*)/s', '<em>$1</em>', $safe) ?? $safe;
        // link [teks](url) — hanya http(s)
        $safe = preg_replace_callback('/\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/', function ($m) {
            return '<a href="' . $m[2] . '" target="_blank" rel="noopener noreferrer">' . $m[1] . '</a>';
        }, $safe) ?? $safe;
        // heading
        if (preg_match('/^###\s+(.*)$/', $safe, $m)) { $html[] = '<h3>' . $m[1] . '</h3>'; continue; }
        if (preg_match('/^##\s+(.*)$/', $safe, $m))  { $html[] = '<h2>' . $m[1] . '</h2>'; continue; }
        if (preg_match('/^#\s+(.*)$/', $safe, $m))   { $html[] = '<h2>' . $m[1] . '</h2>'; continue; }
        // list
        if (preg_match('/^[-*]\s+(.*)$/', $safe, $m) || preg_match('/^\d+\.\s+(.*)$/', $safe, $m)) {
            if (!$inList) { $html[] = '<ul>'; $inList = true; }
            $html[] = '<li>' . $m[1] . '</li>';
            continue;
        }
        if ($inList) { $html[] = '</ul>'; $inList = false; }
        $html[] = '<p>' . $safe . '</p>';
    }
    if ($inList) $html[] = '</ul>';
    return implode("\n", $html);
}

/** Rating bintang (4.7 → ★★★★½ visual sederhana). */
function stars(float $rating): string
{
    $full = (int) floor($rating);
    $half = ($rating - $full) >= 0.5;
    $out = str_repeat('★', $full) . ($half ? '½' : '');
    return '<span class="text-yellow-500" aria-label="Rating ' . e($rating) . ' dari 5">' . e($out) . '</span>'
        . ' <span class="text-xs text-muted-foreground">' . e(number_format($rating, 1)) . '/5</span>';
}

function json_out(mixed $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
