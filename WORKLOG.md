# 📜 WORKLOG — JuraganWebsite

> **Kebijakan resmi proyek:** setiap perubahan — sekecil apa pun — WAJIB dicatat di file ini
> pada hari yang sama, disertai kenaikan versi ([SemVer](https://semver.org/lang/id/)):
>
> | Tingkat | Kapan | Contoh |
> |---|---|---|
> | **MAJOR** | perubahan besar / breaking | migrasi Next.js → PHP murni |
> | **MINOR** | fitur baru / hardening keamanan | guard versi, modul baru |
> | **PATCH** | bugfix kecil / copy / dokumen | path gambar, typo |
>
> Sumber versi: konstanta `\JW\JW_VERSION` di `includes/bootstrap.php` — tampil di footer
> publik dan header CMS. Badge versi README diupdate bersamaan.

---

## v1.7.1 — 2026-12-27 · Fix "The system cannot deploy" (cPanel)

**Status:** ✅ sisi repo bersih total — hanya `main` di remote, tree lokal clean, `.cpanel.yml` valid identik referensi komprenusa.

### 🐛 Akar masalah & penanganan
- cPanel menolak deploy saat tree repo SERVER kotor. `deploy.sh` LAMA
  (pra-v1.7.0) menulis `deploy.log` KE DALAM folder repo server → file
  tak-terlacak → "perubahan yang tidak terikat pada cabang yang di-check-out".
- **`.gitignore` diperkuat**: `.deploy.env`, `nohup.out`, `.last-deploy.txt`,
  `.last-rollback.txt`, `deploy.log` (plus `*.log` global sudah ada) → setelah
  server menarik commit ini, sisa file deploy lama otomatis tak dihitung lagi.
- **`PANDUAN-FIX-DEPLOY.txt`** (root, pola repo komprenusa) — langkah perbaikan
  server: Update from Remote; bila tetap menolak → `git checkout -f main &&
  git reset --hard origin/main && git clean -fd` (aman: config.local.php,
  db/*.sqlite, storage/ tak dilacak git → tak tersentuh), lalu Deploy HEAD Commit.

### 🔍 Verifikasi sisi remote (god mode)
- `git ls-remote --heads` → **hanya refs/heads/main** (tidak ada cabang lain
  untuk dihapus; bila UI cPanel menampilkan cabang lain = kondisi server lama,
  langkah B panduan mengembalikannya).
- `.cpanel.yml` live: format v3 identik referensi yang berhasil (deployment →
  satu task `/bin/bash .cpanel/deploy.sh`, tanpa wildcard).

### 📁 File berubah (4)
`.gitignore` · `PANDUAN-FIX-DEPLOY.txt` (baru) · `includes/bootstrap.php` ·
`README.md` (+ WORKLOG.md ini)

---

## v1.7.0 — 2026-12-27 · Autodeploy Paritas Komprenusa (arsip rilis + rollback 1-klik + autopull)

**Status:** ✅ diuji lokal penuh — sintaks 4 file OK, E2E **65/65 PASS** (PHP 8.2.32), siklus deploy/rollback/retensi tervalidasi simulasi.

### 🚀 Infrastruktur Deploy (mengikuti mekanisme komprenusa yang TERBUKTI berhasil)
1. **`.cpanel.yml` tunggal** — satu task `/bin/bash .cpanel/deploy.sh`, tanpa
   wildcard (peringatan resmi cPanel), tanpa hardcode path.
2. **`.cpanel/deploy.sh` (v3)** — path repo derived dari lokasi skrip; arsip
   rilis aktif SEBELUM deploy → `$HOME/juraganweb-releases/<ts>/` (retensi 5);
   rsync + fallback cp eksplisit; `--branch` / `--dest` / `--staging`
   (noindex otomatis + config dari `~/config-staging.local.php`); menjamin
   `storage/uploads/.htaccess` pelindung. Runtime TIDAK tersentuh:
   `config.local.php`, `db/*.sqlite*`, `storage/uploads/`, `storage/ratelimit.json`.
3. **`.cpanel/rollback.sh`** — rollback 1-klik (`--ya` / `<id>` / interaktif),
   snapshot pre-rollback (bisa maju lagi), runtime tak tersentuh.
4. **`.cpanel/autopull.sh`** — TIER 2 cron 15 menit: fetch → bila behind →
   hard reset → deploy; skip bila sinkron.
5. **`deploy.sh` root lama DIHAPUS** (hardcode `/home/juraganw/...`,
   `set -u`, tanpa arsip/rollback — penyebab skema lama rapuh).

### 🧪 Validasi Lokal God-Mode (HOME simulasi)
- Deploy 1 (DEST kosong): copy rsync ✓ · config.local.php/db/tests TIDAK ikut ✓
  · pelindung uploads dibuat ✓ · marker `.last-deploy.txt` ✓
- Deploy 2: arsip `juraganweb-releases/<ts>` + `.release-info.txt` ✓
- Runtime seed (DB/config/upload) SELAMAT setelah deploy ✓
- STALE-MARKER → `rollback --ya` → file pulih (0 marker) ✓ runtime utuh ✓
- Retensi: 6 deploy → **tepat 5 arsip** tersisa ✓
- autopull: "sudah sinkron origin/main — skip" ✓ · E2E 65/65 ✓

### 📁 File berubah (7 + 3 baru)
`.cpanel.yml` · `.cpanel/deploy.sh` (baru) · `.cpanel/rollback.sh` (baru) ·
`.cpanel/autopull.sh` (baru) · `deploy.sh` (DIHAPUS) · `CPANEL-AUTODEPLOY.md` ·
`includes/bootstrap.php` · `README.md` (+ WORKLOG.md ini)

---

## v1.6.0 — 2026-12-18 · Fix Kebocoran Draft + Anti-Collision Slug Knowledge

**Status:** ✅ terverifikasi — lint 98 file OK, **65/65 tes E2E PASS** di PHP 8.2.32 dan PHP 8.3.32.

### 🐛 Bugfix (3)
1. **Kebocoran draft via URL langsung** — `Content::post($slug)` dan
   `Content::knowledgeArticle($slug)` (mode DB) tidak menyaring `published`:
   artikel/knowledge berstatus draft tampil penuh di `/blog/{slug}` &
   `/knowledge/{slug}` (lengkap dengan Article schema & ogType=article) hanya
   dengan tahu URL-nya. Kini keduanya menerima `bool $publishedOnly = true` —
   publik hanya melihat terbitan; daftar blog/RSS/sitemap sudah aman sejak awal.
2. **Slug knowledge bisa duplikat** — simpanan post admin punya anti-collision
   (`-2`, `-3`), tapi knowledge TIDAK → dua artikel bisa berebut satu URL.
   Kini loop setara ditambahkan di simpanan knowledge admin.
3. **Throttle tiket support** — `/client/tickets` kini maks. 10 tiket/10 menit
   per sesi (`Auth::throttle('ticket', 10)`), konsisten dengan contact/newsletter
   (v1.5.0).

### 🔧 Dampak Admin (perilaku baru yang benar)
- Anti-collision admin kini memakai `publishedOnly=false`: draft PUN mengunci
  slug — post terbit tidak bisa merebut slug draft yang ada.
- Fallback JSON-mode `knowledgeArticle` tetap published-only (mode JSON tanpa
  penulisan admin → draft tidak eksis) — didokumentasikan inline.

### 🔍 Hasil Audit Round-5 (yang terbukti SEHAT — tidak diubah)
Upload media: filename server-generated random + mime whitelist + cap 5MB ✓ ·
endpoint cron `require_auth()` ✓ · escaping tiket `e()` penuh ✓ ·
`Content::posts()` sudah publishedOnly default ✓.

### 🧪 Tes Baru (+2, total 65)
- Draft dibuat via admin (published=0) → `/blog/draft-leak-test` →
  "Artikel Tidak Ditemukan" (bukan konten draft).
- 11 POST tiket → ke-11 ditahan (grep flash).
- (Fix harness: variabel checkout bernama `TOKEN3`, bukan `TOK3` — `set -u`
  langsung menangkapnya.)

### 📁 File berubah (5)
`includes/content.php` · `admin/index.php` · `includes/bootstrap.php` ·
`tests/e2e.sh` · `README.md` (+ WORKLOG.md ini)

---

## v1.5.0 — 2026-12-18 · Anti-Spam Form Publik + Cap Email Schema-Safe

**Status:** ✅ terverifikasi — lint 98 file OK, **63/63 tes E2E PASS** di PHP 8.2.32 dan PHP 8.3.32.

### 🐛 Bugfix / Hardening (2)
1. **Form publik tanpa pembatas laju** — `/contact` dan `/newsletter` bisa di-spam
   tanpa batas (hanya login yang punya rate limiter sejak v1.2.0). Kini
   `Auth::throttle($scope, $max, $window)`: contact maks. 8 pesan/10 menit,
   newsletter maks. 5 langganan/10 menit per sesi — lebih dari itu ditahan dengan
   flash ramah "Terlalu banyak … coba lagi dalam 10 menit". Berbeda dari
   `allowAttempt` (login): hit sukses TIDAK mereset counter — murni pembatas laju.
2. **Email > 160 karakter menghilang diam-diam** — kolom schema `VARCHAR(160)`;
   MySQL non-strict memotong tanpa pesan. `is_valid_email()` kini menolak
   `strlen > 160` sebelum insert (konsisten semua jalur: contact, newsletter,
   register, client).

### 🔍 Hasil Audit Round-4 (yang terbukti SEHAT — tidak diubah)
- `robots.txt` lengkap (admin/client disallowed + AI bots + Sitemap) ✓ ·
  slug postingan admin sudah anti-collision (`-2`, `-3`) ✓ · `cart_add` qty
  internal +1 tak bisa dinipu ✓ · `is_valid_email` filter_var ✓.

### 🧪 Tes Baru (+2, total 63)
- 9 POST contact → ke-9 ditahan (grep flash) · 6 POST newsletter → ke-6 ditahan.
- Kedua tes menghapus `storage/ratelimit.json` dulu → deterministik lintas run.
- (Fix harness: handler membaca `post('message')`, tes awal mengirim `body=` —
  gagal validasi sebelum throttle; ditemukan lewat bedah handler.)

### 📁 File berubah (5)
`includes/auth.php` · `includes/bootstrap.php` · `includes/helpers.php` ·
`tests/e2e.sh` · `README.md` (+ WORKLOG.md ini)

---

## v1.4.0 — 2026-12-18 · Guard Installer, security.txt RFC 8615, Timeout Sesi Admin

**Status:** ✅ terverifikasi — lint 98 file OK, **61/61 tes E2E PASS** di PHP 8.2.32 dan PHP 8.3.32.

### ✨ Fitur & Hardening (3)
1. **Guard installer** (`install.php`) — bila admin default sudah ada di database,
   installer menampilkan banner "✅ Sistem sudah terinstal" dan menolak form
   (bypass sadar: `?force=1`; data aman — seed hanya mengisi tabel kosong).
2. **`/.well-known/security.txt`** (RFC 8615) — Contact, Expires (wajib dirotasi
   sebelum 2027-12-31), Preferred-Languages, Canonical. Dilayani sebagai file
   statis (Apache `!-f` ✓, php -S ✓).
3. **Timeout sesi admin** (`Auth::adminIdleGuard()`) — sesi CMS idle > 2 jam
   → auto-logout + flash; dipasang di `admin/index.php` (semua halaman CMS).

### 🔍 Hasil Audit Round-3 (yang terbukti SEHAT — tidak diubah)
- Footer tahun kini `date('Y')` dinamis ✓ · timezone Asia/Jakarta efektif ✓ ·
  seed installer idempoten (skip tabel terisi + INSERT IGNORE) ✓ ·
  rewrite `.htaccess` mengecualikan file nyata (`!-f`/`!-d`) ✓.

### 🧪 Tes Baru (+3, total 61)
- security.txt 200 + berisi `Contact:` · guard installer tampil · `?force=1`
  membuka form. Suite kini multi-worker (`PHP_CLI_SERVER_WORKERS=4`) + semua
  cek curl ber-retry — imun flakiness connection-refused.

### 🛠️ Catatan Kejujuran Rekayasa (sesi debugging rilis ini)
1. **Anchor rilis tak-idempoten**: skrip rerun menyisipkan `adminIdleGuard` dua
   kali (anchor `a` tetap ada karena `b` memuatnya ulang) → "Cannot redeclare".
   → dedupe by-signature; pelajaran: marker unik, bukan teks anchor, untuk cek
   sudah-terpasang.
2. **Bug argumen tes sendiri**: `check "" "nama" …` — padahal `check()` sudah
   prepend jar kosong → nama tes kosong & URL menjadi teks berspasi → (000)
   misterius 3 tes. Diagnosa via output format ✗ + cat -A; aplikasi tidak
   pernah bermasalah.

### 📁 File berubah (7 + 1 baru)
`install.php` · `includes/auth.php` · `admin/index.php` · `.well-known/security.txt`
(baru) · `tests/e2e.sh` · `includes/bootstrap.php` · `README.md` (+ WORKLOG.md ini)

---

## v1.3.0 — 2026-12-18 · Bugfix Data & UX + Hardening + Cache Perf

**Status:** ✅ terverifikasi — lint 97 file OK, **58/58 tes E2E PASS** di PHP 8.2.32 dan PHP 8.3.32.

### 🐛 Bugfix (2)
1. **RSS `pubDate` salah** (`rss.php`) — semua artikel memakai tanggal *sekarang* karena
   `createdAt` ISO-string tidak diparsing (`is_numeric()` gagal → fallback `date('r')`).
   Kini diparsing `strtotime()` dengan fallback aman `time()`.
2. **Newsletter duplikat memberi umpan palsu** (`includes/content.php` +
   `includes/bootstrap.php`) — email sudah UNIQUE di schema, tapi handler selalu
   flash "Berhasil berlangganan!". Kini cek-dulu-then-insert: pelanggan lama mendapat
   pesan netral "sudah terdaftar", bukan janji palsu.

### 🛡️ Hardening (1)
3. **Rate limiter login** (`includes/auth.php`) — pembacaan `ratelimit.json` kini
   memakai `flock(LOCK_SH)`; sebelumnya read-modify-write tanpa lock bisa melewatkan
   batas 5 percobaan saat login paralel.

### ⚡ Performa (1)
4. **Cache header aset statis** (`.htaccess` `mod_expires`) — woff2 1 tahun,
   gambar 30 hari, CSS/JS 7 hari. Aman untuk LiteSpeed/cPanel (`IfModule`).

### 🧪 Tes Baru (+1, total 58)
- Subscribe newsletter 2× → tetap 302, tidak crash, flash jujur.
- Tes badge versi kini **dinamis**: versi diekstrak dari `JW_VERSION` di bootstrap
  (tak perlu diubah lagi saat bump versi berikutnya).

### 📁 File berubah (6)
`rss.php` · `includes/content.php` · `includes/bootstrap.php` · `includes/auth.php` ·
`.htaccess` · `tests/e2e.sh` (+ README.md, WORKLOG.md ini)

---

## v1.2.0 — 2026-12-17 · Hardening Keamanan + Sistem Versi & Worklog

**Status:** ✅ terverifikasi — lint 97 file OK, **57/57 tes E2E PASS** di PHP 8.2.32 dan 8.3.32.

### 🔐 Keamanan (2 perbaikan + 1 hardening)
1. **Logout portal client kini wajib token CSRF** (`index.php` route `logout`) — sebelumnya GET
   tanpa token memungkinkan *logout-forcing lintas situs* (`<img src="…/logout">` di situs lain
   memaksa logout korban). Token salah/absen → sesi dipertahankan, redirect ke `/client`.
   — *file: `index.php`, `pages/client.php`*
2. **Logout CMS admin kini wajib token CSRF** (`admin/index.php?logout=1`) — pola yang sama,
   token salah → tetap di dashboard. — *file: `admin/index.php`, `admin/inc/layout.php`*
3. **SVG upload di-sandbox** — `storage/uploads/.htaccess` kini memasang
   `Content-Security-Policy: default-src 'none'; sandbox` khusus file `.svg`, memblokir script
   bawaan SVG bila file dibuka langsung. — *file: `storage/uploads/.htaccess`*

### 🏷️ Sistem Versi & Proses
- Konstanta `\JW\JW_VERSION = '1.2.0'` di `includes/bootstrap.php` (sumber kebenaran versi).
- Badge versi tampil di **footer publik** (`includes/components.php`) dan **header CMS**
  (`admin/inc/layout.php`) + badge shields.io di README.
- **WORKLOG.md dibuat** — kebijakan pencatatan perubahan + retrospektif v0.x → v1.2.0.
- README: badge Versi, seksi *Catatan Perubahan*, jumlah tes 54 → **57**.

### 🧪 Tes Baru (+3, total 57)
- Logout tanpa token ditolak (sesi client bertahan, redirect ke `/client`).
- Sesi client masih aktif setelah penolakan.
- Badge versi `v1.2.0` tampil di footer beranda (curl `--retry 3 --retry-connrefused`
  — tahan terhadap transien connection-refused dari built-in server).
- **Cleanup anti-zombi** di akhir suite: server dev milik suite dimatikan via
  `SERVER_PID` — mencegah proses liar memegang port 8099 antar sesi.

### 🛠️ Catatan Kejujuran Rekayasa (sesi debugging rilis ini)
Tiga kejanggalan ditemukan & diakarinya saat verifikasi (bukan bug aplikasi):
1. **Server zombi**: `pkill -f "php -S …"` tidak pernah match karena binary bernama
   `php82` — server lama tetap memegang port dan menjawab tes dengan kode basi.
   → dibunuh by-PID (`ss -tlnp`) + cleanup `SERVER_PID` di suite.
2. **Duplikat konstanta**: rerun skrip rilis menyisipkan `const JW_VERSION` dua kali
   → warning PHP mencemari output sebelum header → semua redirect rusak. → dedupe;
   pelajaran: skrip rilis wajib idempoten-true (cek konten hasil, bukan anchor).
3. **Namespace**: `admin/inc/layout.php` & `pages/client.php` hanya mengimpor
   sebagian fungsi (`use function JW\{e, url, …}`) tanpa `csrf_token` — pemanggilan
   unqualified fatal. → solusi antizamannya: panggil fully-qualified `\JW\…`.

### 📁 File berubah (9 + 1 baru)
`includes/bootstrap.php` · `index.php` · `pages/client.php` · `admin/index.php` ·
`admin/inc/layout.php` · `includes/components.php` · `storage/uploads/.htaccess` ·
`tests/e2e.sh` · `README.md` (+ **`WORKLOG.md`** baru — file ini)

---

## v1.1.0 — 2026-12-17 · Target PHP 8.2 + Pembersihan Repo (`12c6c07`)

- **Verifikasi dengan PHP 8.2 asli** (static binary 8.2.32): lint 97 file + 54/54 tes E2E PASS —
  kompatibilitas terbukti, bukan asumsi. Audit fitur 8.3-only: nol.
- 19 referensi versi 8.3 → 8.2 (README, .htaccess, deploy.sh, .cpanel.yml, docs, footer,
  copy marketing menjadi "PHP 8.2/8.3").
- **Guard versi** di `bootstrap.php`: PHP < 8.2 → pesan jelas (cPanel → Select PHP Version).
- **Fix bug path gambar** (ditemukan saat audit): `coverImage` post & gambar portfolio kini
  `/assets/img/…` (sebelumnya `/blog|/portfolio/…jpg` yang 404 pasca-migrasi) + rewrite
  `.htaccess` untuk kompatibilitas data lama di DB produksi (teruji HTTP 200).
- Cleanup: hapus 3 seed JSON kosong (`coupons`, `faqs`, `knowledge_categories`),
  sinkronkan `mk_test_admin`, bersihkan runtime lokal (`db/`, `ratelimit.json`),
  normalisasi file mode 644/755.
- `tests/e2e.sh` mendukung env `PHP_BIN` (fallback default: PHP 8.2).

## v1.0.0 — 2026-12-17 · Rewrite Total: Pure PHP (`ddd25f4`)

- Migrasi total Next.js → **PHP murni tanpa build step** (97 file PHP, 0 dependensi runtime).
- Website lengkap: home, pricing, layanan (hosting/VPS/domain/builder AI), blog 5 artikel,
  portfolio 7 karya, tentang, kontak — desain shadcn purple/gold, responsif penuh.
- **CMS admin** (login bcrypt + rate limit): posts, knowledge base, media, customers,
  orders, invoices, tickets, settings — CSRF di semua form POST.
- **Portal client**: register/login, dashboard, invoice, tiket dukungan.
- **Cart → checkout → invoice** (nomor INV acak anti-race), rate limit kontak,
  SEO lengkap (JSON-LD, sitemap 45 URL, RSS), autodeploy cPanel (`.cpanel.yml` + `deploy.sh`),
  API REST `hosting-api/` (50 endpoint, 40 tabel).
- Suite E2E pertama: **54 tes PASS**.

## v0.x — Era Next.js (warisan)

- `565a44b` baseline awal · `021eff0` · `522f009` — iterasi pipeline & konten era Next.js.
- Diarsipkan sebagai sejarah; runtime Node.js telah dihapus sepenuhnya sejak v1.0.0.
