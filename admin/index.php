<?php
/**
 * CMS Admin — router & aksi. Guard: sesi admin (JW\Auth).
 * URL: /admin?page=posts  |  /admin?page=post-form&id=...  |  dst.
 */
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

JW\Auth::boot();
JW\Auth::adminIdleGuard(); // sesi admin idle > 2 jam → logout

use function JW\{e, url, asset, redirect, post, csrf_check, flash, uid, slugify, config, money};
use JW\Auth, JW\Content, JW\DB;

$page = (string) ($_GET['page'] ?? 'dashboard');

// logout
if (isset($_GET['logout'])) {
    if (hash_equals(csrf_token(), (string) ($_GET['t'] ?? ''))) {
        Auth::adminLogout();
        redirect('admin/login');
    }
    redirect('admin'); // token salah/absen → tetap login
}

// guard
if (!Auth::admin()) redirect('admin/login');

// ---------- aksi POST ----------
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) { flash(null, 'Sesi kedaluwarsa — coba lagi.'); redirect('admin?page=' . $page); }

    $action = post('action');
    $now = date('Y-m-d H:i:s');

    // ---- posts ----
    if ($page === 'posts') {
        if ($action === 'save') {
            $id = post('id');
            $title = post('titleId');
            if ($title === '') { flash(null, 'Judul wajib diisi.'); redirect('admin?page=post-form' . ($id ? "&id={$id}" : '')); }
            $data = [
                'titleId' => $title, 'titleEn' => post('titleEn') ?: $title,
                'excerptId' => post('excerptId'), 'excerptEn' => post('excerptId'),
                'contentId' => post('contentId'), 'contentEn' => post('contentId'),
                'category' => post('category') ?: 'Umum', 'tags' => post('tags'),
                'coverImage' => post('coverImage') ?: null,
                'author' => Auth::admin()['name'] ?? 'Admin',
                'published' => isset($_POST['published']) ? 1 : 0,
                'featured' => isset($_POST['featured']) ? 1 : 0,
                'status' => 'published',
                'metaTitle' => post('metaTitle') ?: null, 'metaDescription' => post('metaDescription') ?: null,
                'updatedAt' => $now,
            ];
            $slug = slugify(post('slug') ?: $title);
            // pastikan slug unik
            $n = 2;
            while (Content::post($slug, false) !== null && Content::post($slug, false)['id'] !== $id) {
                $slug = slugify(post('slug') ?: $title) . '-' . $n++;
            }
            if ($id !== '') {
                DB::exec('UPDATE ' . DB::t('posts') . ' SET slug = ?, titleId = ?, titleEn = ?, excerptId = ?, excerptEn = ?, contentId = ?, contentEn = ?, category = ?, tags = ?, coverImage = ?, author = ?, published = ?, featured = ?, status = ?, metaTitle = ?, metaDescription = ?, updatedAt = ? WHERE id = ?',
                    [$slug, ...array_values($data), $id]);
                flash('Artikel "' . $title . '" diperbarui.');
            } else {
                $data['id'] = uid('post_'); $data['slug'] = $slug; $data['createdAt'] = $now; $data['views'] = 0;
                $cols = array_keys($data);
                DB::insert('posts', $data);
                flash('Artikel "' . $title . '" dipublikasikan!');
            }
            redirect('admin?page=posts');
        }
        if ($action === 'delete' && post('id') !== '') {
            DB::exec('DELETE FROM ' . DB::t('posts') . ' WHERE id = ?', [post('id')]);
            flash('Artikel dihapus.'); redirect('admin?page=posts');
        }
        if ($action === 'toggle' && post('id') !== '') {
            $r = DB::row('SELECT published FROM ' . DB::t('posts') . ' WHERE id = ?', [post('id')]);
            if ($r) DB::exec('UPDATE ' . DB::t('posts') . ' SET published = ? WHERE id = ?', [$r['published'] ? 0 : 1, post('id')]);
            redirect('admin?page=posts');
        }
    }

    // ---- knowledge ----
    if ($page === 'knowledge') {
        if ($action === 'save') {
            $id = post('id'); $title = post('titleId');
            if ($title === '') { flash(null, 'Judul wajib diisi.'); redirect('admin?page=knowledge-form' . ($id ? "&id={$id}" : '')); }
            $slug = slugify(post('slug') ?: $title);
            // anti-collision slug (setara posts) — draft pun mengunci slug
            $n = 2;
            while (Content::knowledgeArticle($slug, false) !== null && Content::knowledgeArticle($slug, false)['id'] !== $id) {
                $slug = slugify(post('slug') ?: $title) . '-' . $n++;
            }
            $data = [
                'titleId' => $title, 'titleEn' => post('titleEn') ?: $title,
                'excerptId' => post('excerptId'), 'excerptEn' => post('excerptId'),
                'contentId' => post('contentId'), 'contentEn' => post('contentId'),
                'category' => post('category') ?: 'Umum', 'tags' => post('tags'),
                'published' => isset($_POST['published']) ? 1 : 0,
                'featured' => isset($_POST['featured']) ? 1 : 0,
                'updatedAt' => $now,
            ];
            if ($id !== '') {
                DB::exec('UPDATE ' . DB::t('knowledge') . ' SET slug = ?, titleId = ?, titleEn = ?, excerptId = ?, excerptEn = ?, contentId = ?, contentEn = ?, category = ?, tags = ?, published = ?, featured = ?, updatedAt = ? WHERE id = ?',
                    [$slug, ...array_values($data), $id]);
                flash('Panduan diperbarui.');
            } else {
                $data['id'] = uid('kb_'); $data['slug'] = $slug; $data['createdAt'] = $now; $data['views'] = 0; $data['helpful'] = 0; $data['unhelpful'] = 0;
                DB::insert('knowledge', $data);
                flash('Panduan ditambahkan!');
            }
            redirect('admin?page=knowledge');
        }
        if ($action === 'delete' && post('id') !== '') {
            DB::exec('DELETE FROM ' . DB::t('knowledge') . ' WHERE id = ?', [post('id')]);
            flash('Panduan dihapus.'); redirect('admin?page=knowledge');
        }
    }

    // ---- media ----
    if ($page === 'media') {
        if ($action === 'upload' && !empty($_FILES['file'])) {
            $f = $_FILES['file'];
            $exts = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif', 'svg' => 'image/svg+xml'];
            $ext = strtolower(pathinfo((string) $f['name'], PATHINFO_EXTENSION));
            if ($f['error'] !== UPLOAD_ERR_OK) { flash(null, 'Upload gagal (kode ' . $f['error'] . ').'); }
            elseif (!isset($exts[$ext]) || !in_array(mime_content_type((string) $f['tmp_name']), $exts, true) && mime_content_type((string) $f['tmp_name']) !== $exts[$ext]) {
                flash(null, 'Tipe file tidak diizinkan (hanya gambar).');
            } elseif ((int) $f['size'] > 5 * 1024 * 1024) {
                flash(null, 'Maksimal 5 MB.');
            } else {
                $name = date('ym') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
                $dir = __DIR__ . '/../storage/uploads';
                @mkdir($dir, 0755, true);
                if (move_uploaded_file((string) $f['tmp_name'], $dir . '/' . $name)) {
                    DB::insert('media', [
                        'id' => uid('med_'), 'filename' => $name, 'url' => '/storage/uploads/' . $name,
                        'mimeType' => $exts[$ext], 'size' => (int) $f['size'],
                        'alt' => post('alt') ?: $name, 'folder' => 'uploads',
                        'uploadedBy' => Auth::admin()['name'] ?? 'admin',
                        'createdAt' => $now,
                    ]);
                    flash('Gambar ter-upload: ' . $name);
                } else flash(null, 'Gagal menyimpan file ke storage/uploads.');
            }
            redirect('admin?page=media');
        }
        if ($action === 'delete' && post('id') !== '') {
            $r = DB::row('SELECT filename, url FROM ' . DB::t('media') . ' WHERE id = ?', [post('id')]);
            if ($r) {
                if (!empty($r['filename'])) @unlink(__DIR__ . '/../storage/uploads/' . $r['filename']);
                DB::exec('DELETE FROM ' . DB::t('media') . ' WHERE id = ?', [post('id')]);
            }
            flash('Media dihapus.'); redirect('admin?page=media');
        }
    }

    // ---- settings ----
    if ($page === 'settings' && $action === 'save') {
        $keys = ['siteName', 'tagline', 'description', 'whatsapp', 'phone', 'email', 'address', 'hours',
                 'instagram', 'facebook', 'youtube', 'tiktok', 'analyticsId', 'metaGoogleVerification'];
        $n = 0;
        foreach ($keys as $k) {
            $val = post($k);
            $ex = DB::row('SELECT id FROM ' . DB::t('settings') . ' WHERE `key` = ?', [$k]);
            if ($ex) {
                DB::exec('UPDATE ' . DB::t('settings') . ' SET valueId = ?, updatedAt = ? WHERE `key` = ?', [$val, $now, $k]);
            } else {
                DB::insert('settings', ['id' => uid('set_'), 'key' => $k, 'valueId' => $val, 'valueEn' => $val, 'updatedAt' => $now]);
            }
            $n++;
        }
        flash($n . ' pengaturan disimpan. Mode: ' . (DB::driver() === 'none' ? 'JSON (belum ada DB!)' : DB::driver()));
        redirect('admin?page=settings');
    }

    // ---- messages ----
    if ($page === 'messages') {
        if ($action === 'read' && post('id') !== '') { DB::exec("UPDATE " . DB::t('messages') . " SET status = 'read' WHERE id = ?", [post('id')]); redirect('admin?page=messages'); }
        if ($action === 'delete' && post('id') !== '') { DB::exec('DELETE FROM ' . DB::t('messages') . ' WHERE id = ?', [post('id')]); flash('Pesan dihapus.'); redirect('admin?page=messages'); }
    }

    // ---- customers ----
    if ($page === 'customers' && $action === 'delete' && post('id') !== '') {
        DB::exec('DELETE FROM ' . DB::t('customers') . ' WHERE id = ?', [post('id')]);
        flash('Customer dihapus.'); redirect('admin?page=customers');
    }

    // ---- profile ----
    if ($page === 'profile' && $action === 'password') {
        $cur = post('current'); $new = post('new');
        $admin = Content::adminByUsername(Auth::admin()['username']);
        if (!$admin || !password_verify($cur, (string) $admin['password'])) flash(null, 'Password sekarang salah.');
        elseif (strlen($new) < 8) flash(null, 'Password baru minimal 8 karakter.');
        else { Auth::changeAdminPassword($new); flash('Password berhasil diganti.'); }
        redirect('admin?page=profile');
    }

    redirect('admin?page=' . $page);
}

// ---------- render view ----------
require __DIR__ . '/inc/layout.php';

$view = [
    'dashboard' => 'Dashboard',
    'posts' => 'Blog / Artikel',
    'post-form' => 'Editor Artikel',
    'knowledge' => 'Knowledge Base',
    'knowledge-form' => 'Editor Panduan',
    'media' => 'Media & Gambar',
    'messages' => 'Pesan Masuk',
    'customers' => 'Customers',
    'settings' => 'Pengaturan Situs',
    'profile' => 'Profil & Keamanan',
][$page] ?? null;
if ($view === null) { flash(null, 'Halaman tidak dikenal.'); redirect('admin'); }

admin_header($view, explode('-', $page)[0]);
$V = __DIR__ . '/views/' . str_replace('-form', '', $page) . ($page === 'post-form' || $page === 'knowledge-form' ? '-form' : '') . '.php';
// file naming: views/{dashboard,posts,post-form,knowledge,knowledge-form,media,messages,customers,settings,profile}.php
$V = __DIR__ . '/views/' . $page . '.php';
if (is_file($V)) require $V; else { echo '<p>View tidak ditemukan: ' . e($page) . '</p>'; }
admin_footer();
