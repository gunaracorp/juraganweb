# 🚀 CPANEL-AUTODEPLOY — JuraganWebsite (paritas komprenusa, v1.7.0)

```
git push → GitHub → Webhook → cPanel (Deploy HEAD commit) → .cpanel.yml → .cpanel/deploy.sh
                                                                          └─ arsip rilis → juraganweb-releases/<timestamp>/ (retensi 5)
```

## Arsitektur (identik dengan repo komprenusa yang terbukti jalan)

| Berkas | Peran |
| --- | --- |
| `.cpanel.yml` | Entry point WAJIB di root repo — **tanpa wildcard** (sesuai peringatan resmi cPanel). Satu task: `/bin/bash .cpanel/deploy.sh` |
| `.cpanel/deploy.sh` | Salin aplikasi → `$HOME/public_html` (rsync; fallback cp eksplisit). Path repo **di-derived dari lokasi skrip** — tidak ada hardcode |
| `.cpanel/rollback.sh` | Rollback 1-klik dari arsip rilis |
| `.cpanel/autopull.sh` | TIER 2 — cron cPanel tiap 15 menit: `git fetch` → bila ada commit baru → hard reset → deploy |

## Yang TIDAK pernah disentuh deploy/rollback (data produksi aman)

- `config.local.php` — kredensial DB hasil installer (di server, bukan di git)
- `db/*.sqlite*` — database produksi
- `storage/uploads/`, `storage/ratelimit.json`, `storage/logs/` — file runtime
- `.git/`, `tests/` (dev-only) — tidak ikut ke public_html

Deploy juga menjamin `storage/uploads/.htaccess` pelindung eksekusi PHP ada.

## Rollback 1-klik (terminal cPanel)

```bash
/bin/bash .cpanel/rollback.sh            # daftar arsip + pilih nomor
/bin/bash .cpanel/rollback.sh 20261227-150506   # restore rilis spesifik
/bin/bash .cpanel/rollback.sh --ya       # restore TERBARU tanpa konfirmasi
```

Sebelum setiap deploy & sebelum restore, keadaan aktif diarsipkan dulu —
rollback juga bisa "maju lagi". Retensi: 5 arsip terbaru.

## Staging (opsional)

```bash
/bin/bash .cpanel/deploy.sh --staging    # → $HOME/staging, noindex otomatis
```
Config staging: taruh `~/config-staging.local.php` (di luar repo — rahasia tak masuk git).

## TIER 2 — autopull cron (tanpa klik "Deploy" di cPanel)

cPanel → Cron Jobs (tiap 15 menit):
```
/bin/bash /home/USER/repositories/juraganweb/.cpanel/autopull.sh
```
Aman dipanggil sering: bila sudah sinkron, keluar tanpa melakukan apa-apa.

## Uji lokal (tanpa menyentuh HOME asli)

```bash
bash .cpanel/deploy.sh --dest /tmp/uji/public_html
JW_DEST=/tmp/uji/public_html JW_REL=/tmp/uji/rel bash .cpanel/rollback.sh --ya
```
Terverifikasi lokal (v1.7.0): eksklusi ✓, arsip ✓, runtime selamat ✓,
rollback memulihkan file ✓, retensi tepat 5 arsip ✓, autopull skip-sinkron ✓.

## Migrasi dari skema lama (v ≤ 1.6.0)

- `.cpanel.yml` lama memakai `DEPLOYPATH=/home/juraganw/repositories/juraganweb`
  (hardcode) + `deploy.sh` di root — **dihapus**, diganti skrip self-locating di
  `.cpanel/`. Jika cPanel masih memegang deploy lama, cukup klik "Deploy HEAD
  Commit" sekali setelah pull — `.cpanel.yml` baru yang akan jalan.
- Override lama `.deploy.env` (STATIC_TARGET/SKIP_COPY) digantikan flag
  `--dest` / mode `--staging`.
