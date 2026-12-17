#!/bin/bash
# ============================================================
# deploy.sh — JuraganWebsite autodeploy cPanel (Pure PHP 8.3)
# Dipanggil .cpanel.yml setiap repositori ter-update.
# TANPA BUILD: hanya menyalin file aplikasi ke public_html.
# Override lewat .deploy.env: STATIC_TARGET, SKIP_COPY=1
# ============================================================
set -u

REPO="/home/juraganw/repositories/juraganweb"
cd "$REPO" || { echo "Gagal masuk $REPO"; exit 1; }

LOG="$REPO/deploy.log"
ts() { date "+%Y-%m-%d %H:%M:%S"; }
log() { echo "[$(ts)] $*" | tee -a "$LOG"; }

log "=== Deploy dimulai (commit: $(git rev-parse --short HEAD 2>/dev/null || echo '?')) ==="

if [ -f "$REPO/.deploy.env" ]; then
  # shellcheck disable=SC1091
  . "$REPO/.deploy.env"
  log ".deploy.env dimuat"
fi
STATIC_TARGET="${STATIC_TARGET:-/home/juraganw/public_html}"

if [ "${SKIP_COPY:-0}" != "1" ]; then
  [ -d "$STATIC_TARGET" ] || mkdir -p "$STATIC_TARGET" || { log "ERROR: $STATIC_TARGET tidak dapat dibuat."; exit 1; }

  # Salin aplikasi PHP (storage/ & file runtime TIDAK disalin agar data produksi aman)
  log "Menyalin aplikasi PHP → $STATIC_TARGET ..."
  for item in index.php .htaccess robots.txt sitemap.php rss.php install.php admin assets content hosting-api includes pages; do
    cp -r "$REPO/$item" "$STATIC_TARGET/" || { log "ERROR: gagal menyalin $item"; exit 1; }
  done

  # Pastikan folder storage produksi ada + .htaccess pelindung
  mkdir -p "$STATIC_TARGET/storage/uploads"
  [ -f "$STATIC_TARGET/storage/uploads/.htaccess" ] || printf '<FilesMatch "\\.(php|phtml|phar)$">\n  Require all denied\n</FilesMatch>\nOptions -ExecCGI -Indexes\n' > "$STATIC_TARGET/storage/uploads/.htaccess"

  log "Salin selesai → $STATIC_TARGET"
fi

log "=== Deploy sukses (PHP murni — tanpa build, tanpa Node) ==="
