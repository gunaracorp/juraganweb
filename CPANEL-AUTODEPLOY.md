# Autodeploy cPanel — JuraganWebsite (Static Export)

Aplikasi ini **100% berjalan di shared hosting**: `npm run build` menghasilkan folder `out/` (HTML statis + asset + PHP API) yang disalin ke `public_html/`. **Tidak ada Node server di produksi** — Node hanya dipakai sekali per deploy untuk menjalankan build.

Setiap `git push` ke GitHub `main` otomatis: cPanel menarik kode → `deploy.sh` build → hasil dikopi ke `public_html`. Seperti Vercel, tapi di cPanel Anda.

```
git push → GitHub → Webhook → cPanel (git pull) → .cpanel.yml → deploy.sh
                                                                ├─ npm ci
                                                                ├─ npm run build  (→ out/)
                                                                └─ cp out/. → public_html/
```

Berkas penggerak (ada di repo): **`.cpanel.yml`** (dipanggil cPanel tiap update) dan **`deploy.sh`** (build + copy).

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

### 4. Prasyarat server (sekali saja)

| Butuh | Cara |
|---|---|
| **PHP ≥ 8.1 + PDO MySQL** | Standar shared hosting; cek cPanel → Select PHP Version |
| **Node ≥ 20.9 (build saja)** | cPanel → **Setup Node.js App** → buat app (Node 20+). Tidak perlu dijalankan; deploy.sh otomatis memakai Node dari situ |
| **MySQL** | cPanel → MySQL Databases → buat DB + user |
| **Kredensial API** | Buat `public/hosting-api/config.local.php` (lihat bawah) |

`config.local.php` **tidak ikut repo** sehingga aman dari overwrite deploy:

```php
<?php
return ['db' => [
    'host' => 'localhost',
    'name' => 'cpaneluser_juragan',
    'user' => 'cpaneluser_juragan',
    'pass' => 'PASSWORD_ANDA',
]];
```

Lalu buka **sekali** `https://domain/hosting-api/install.php` untuk membuat tabel (sukses → hapus file install.php).

## Verifikasi

1. Push ke `main` (atau klik **Pull or Deploy** di cPanel).
2. Pantau log: `tail -f /home/juraganw/repositories/juraganweb/deploy.log` — tiap tahap ber-stempel waktu, diakhiri `Deploy sukses → /home/juraganw/public_html`.
3. Buka situs: halaman muncul (HTML statis), `https://domain/api/posts` mengembalikan JSON dari PHP.

## Opsi lanjutan (`.deploy.env` di root repo, tidak ikut repo)

```bash
STATIC_TARGET=/home/juraganw/public_html   # tujuan salin (default)
SKIP_INSTALL=1                             # lewati npm ci (hemat waktu)
SKIP_BUILD=1                               # hanya salin out/ yang sudah ada
SKIP_COPY=1                                # build saja, jangan salin
```

## Catatan penting

- **Jangan taruh token** (GitHub/cPanel/DB) di file yang di-commit — kredensial MySQL cukup di `config.local.php`.
- Build di shared hosting terbatas memori: `deploy.sh` sudah set `NODE_OPTIONS=--max-old-space-size=1536`; jika tetap gagal OOM, build lokal lalu push dengan `SKIP_BUILD=1` di server (hasil `out/` dikomit ke branch deploy).
- Deploy gagal tidak merusak situs lama — `public_html` hanya ditimpa setelah build sukses.
- `.htaccess` root (dari `public/.htaccess`) menangani: `/path → path.html`, `/api/* → hosting-api PHP`, cache 1 tahun untuk `_next/`, keamanan header, 404.
