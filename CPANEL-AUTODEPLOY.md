# Autodeploy cPanel — JuraganWebsite

Panduan ini membuat repositori berperilaku **seperti Vercel**: setiap `git push` ke GitHub `main` otomatis diikuti pembaruan di cPanel `/home/juraganw/repositories/juraganweb` — pull kode, instal dependensi, build, dan restart aplikasi, tanpa menyentuh cPanel.

## Cara kerja

```
git push → GitHub → Webhook → cPanel (git pull) → .cpanel.yml → deploy.sh
                                                                ├─ npm ci + prisma generate
                                                                ├─ build (standalone / static)
                                                                └─ restart Node app (tmp/restart.txt)
```

Dua berkas yang menggerakkan semuanya (sudah ada di repo ini):

- **`.cpanel.yml`** — konfigurasi deployment resmi cPanel; dieksekusi setiap kali repositori cPanel ter-update.
- **`deploy.sh`** — skrip build + restart: deteksi Node (virtualenv Application Manager → sistem → CloudLinux alt-nodejs), `npm ci`, `prisma generate`, build, lalu `touch tmp/restart.txt`.

## Setup sekali jalan (± 5 menit)

### 1. Hubungkan repo cPanel ke GitHub

cPanel → **Git Version Control** → buka repositori `juraganweb` → **Manage** → kolom *Remote Git Repository URL* diisi:

```
https://github.com/gunaracorp/juraganweb.git
```

Jika repositori cPanel sudah pernah dibuat dengan remote ini, langsung ke langkah 2.

### 2. Ambil Webhook URL dari cPanel

Masih di halaman **Manage** repositori tersebut, cPanel menampilkan **Webhook URL** (muncul ketika remote sudah terhubung), bentuknya:

```
https://domain-cpanel-anda:2083/execute/Git/update?repo=<cpaneluser%2Fjuraganweb>&token=<TOKEN_RAHASIA>
```

Salin URL itu — di dalamnya sudah ada token akses cPanel, jadi **jangan dibagikan**.

### 3. Pasang webhook di GitHub

GitHub → repo `gunaracorp/juraganweb` → **Settings → Webhooks → Add webhook**:

| Kolom | Nilai |
|---|---|
| Payload URL | Webhook URL dari langkah 2 |
| Content type | `application/x-www-form-urlencoded` |
| Trigger | **Just the push event** |
| Active | ✔ |

Tekan **Add webhook**. Mulai detik ini: setiap push ke `main` → cPanel otomatis pull + deploy.

> Alternatif tanpa webhook: tombol **Pull or Deploy** di cPanel (tab Manage / Home repo) tetap berfungsi kapan pun — webhook hanya membuatnya otomatis.

### 4. Pilih mode deploy (opsional)

Default `deploy.sh` adalah **mode node**: build Next.js standalone + restart aplikasi via `tmp/restart.txt`. Untuk kustomisasi, buat file `.deploy.env` di root repo di server cPanel:

```bash
# /home/juraganw/repositories/juraganweb/.deploy.env
DEPLOY_MODE=node                       # atau: static
APP_ROOT=/home/juraganw/repositories/juraganweb   # root aplikasi di Application Manager
# STATIC_TARGET=/home/juraganw/public_html        # hanya untuk DEPLOY_MODE=static
```

- **node** (default) — untuk aplikasi Node.js di **Setup Node.js App** (Application Manager) dengan *Application startup file* `server.js` dan *Application root* mengarah ke repo. Pastikan Node ≥ 20.9 (Next.js 16).
- **static** — build `SHARED_HOSTING=1` (static export + PHP API di `public/hosting-api`). Isi `STATIC_TARGET` bila ingin hasilnya otomatis dikopi ke `public_html`.

## Verifikasi pertama kali

1. Push apa pun ke `main` (atau klik **Pull or Deploy** di cPanel).
2. Cek `deploy.log` di root repo — setiap tahap tercatat ber-stempel waktu:

   ```
   tail -f /home/juraganw/repositories/juraganweb/deploy.log
   ```

3. Buka situs; bila gagal start, cek log error cPanel → **Metrics → Errors**, dan pastikan di Application Manager: Node ≥ 20.9, startup file `server.js`, *Environment variables* `DATABASE_URL=file:./db/custom.db`.

## Catatan penting

- **Jangan pernah menaruh token** (GitHub PAT / token cPanel) di `.cpanel.yml`, `deploy.sh`, atau file apa pun yang di-commit — keduanya ikut ke repo publik. Token GitHub hanya dipakai saat push dari komputer Anda.
- `deploy.log` dan `tmp/` sudah masuk `.gitignore` sehingga tidak mengotoriti commit.
- Deploy gagal tidak menghentikan aplikasi yang sedang berjalan — build lama tetap aktif sampai build baru sukses dan restart dijalankan.
