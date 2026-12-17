# Autodeploy cPanel — JuraganWebsite (Pure PHP 8.2)

Aplikasi ini **100% PHP murni** — tanpa build step, tanpa Node.js, tanpa npm. Deploy = menyalin file. Itu saja.

Setiap `git push` ke GitHub `main` otomatis: cPanel menarik kode → `deploy.sh` menyalin aplikasi ke `public_html` → **live dalam ±10 detik**. Seperti Vercel, tapi di cPanel Anda.

```
git push → GitHub → Webhook → cPanel (git pull) → .cpanel.yml → deploy.sh
                                                                └─ cp aplikasi PHP → public_html/ (tanpa build!)
```

Berkas penggerak (ada di repo): **`.cpanel.yml`** (dipanggil cPanel tiap update) dan **`deploy.sh`** (salin + pastikan storage aman).

## Setup sekali jalan (± 5 menit)

### 1. Hubungkan repo cPanel ke GitHub

cPanel → **Git Version Control** → repositori `juraganweb` → **Manage** → *Remote Git Repository URL*:

```
https://github.com/gunaracorp/juraganweb.git
```

### 2. Salin Webhook URL cPanel

Di halaman **Manage** yang sama, cPanel menampilkan **Webhook URL** (muncul saat remote terhubung):

```
https://domain-cpanel:2083/execute/Git/update?repo=<user%2Fjuraganweb>&token=<RAHASIA>
```

URL itu berisi token cPanel — **jangan dibagikan**.

### 3. Pasang webhook di GitHub

GitHub → repo → **Settings → Webhooks → Add webhook**:

| Kolom | Nilai |
|---|---|
| Payload URL | Webhook URL dari langkah 2 |
| Content type | `application/x-www-form-urlencoded` |
| Trigger | **Just the push event** |

Sejak saat ini: push = deploy otomatis. Tanpa webhook pun tombol **Pull or Deploy** di cPanel tetap bisa dipakai manual.

### 4. Aktifkan CMS penuh (opsional, sekali)

Website **sudah hidup sejak deploy pertama** (mode JSON seed). Untuk CMS write + portal client:

1. cPanel → **MySQL Databases** → buat DB + user (ALL PRIVILEGES)
2. Buat `config.local.php` di root repo di server (**tidak ikut repo** — aman dari deploy):
   ```php
   <?php
   return ['db' => ['mysql' => [
       'host' => 'localhost',
       'name' => 'cpaneluser_juragan',
       'user' => 'cpaneluser_juragan',
       'pass' => 'PASSWORD_MYSQL',
   ]], 'admin' => ['password' => 'PASSWORD_CMS_KAMU']];
   ```
3. Buka **`https://domain/install.php`** sekali → semua tabel + konten seed + akun admin dibuat → **hapus install.php**
4. Masuk CMS: `https://domain/admin/login` (username `admin`)

## Verifikasi

1. Push ke `main` (atau klik **Pull or Deploy** di cPanel).
2. Pantau log: `tail -f /home/juraganw/repositories/juraganweb/deploy.log` — diakhiri `Deploy sukses (PHP murni — tanpa build)`.
3. Buka situs → halaman tampil; `https://domain/api/posts` → JSON.

## Opsi lanjutan (`.deploy.env` di root repo, tidak ikut repo)

```bash
STATIC_TARGET=/home/juraganw/public_html   # tujuan salin (default)
SKIP_COPY=1                                # pull saja, jangan salin
```

## Catatan penting

- **Jangan pernah menaruh kredensial** di file yang di-commit — cukup di `config.local.php`.
- `deploy.sh` menyalin daftar eksplisit (index.php, admin/, assets/, content/, hosting-api/, includes/, pages/, dst.) — folder `storage/` produksi **tidak pernah ditimpa**, jadi upload media & data aman.
- deploy gagal tidak merusak situs lama — file hanya ditimpa setelah pull sukses.
- PHP ≥ 8.2 wajib (cPanel → Select PHP Version → 8.2/8.3). Tidak perlu Node.js sama sekali.
