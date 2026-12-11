#!/bin/bash
# ============================================================
# deploy.sh — JuraganWebsite autodeploy cPanel (STATIC EXPORT)
# Dipanggil .cpanel.yml setiap repositori ter-update.
# Tanpa Node server: build static export lalu salin out/ ke public_html.
# Override lewat .deploy.env: STATIC_TARGET, SKIP_INSTALL=1, SKIP_BUILD=1, SKIP_COPY=1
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

# ---------- 1. Node.js & npm (hanya untuk build) ----------
NODE_OK=""
for ACT in $(ls /home/juraganw/nodevenv/*/bin/activate 2>/dev/null | sort -r); do
  # shellcheck disable=SC1090
  . "$ACT" 2>/dev/null
  if command -v node >/dev/null 2>&1; then NODE_OK="venv"; log "Node virtualenv: $(node -v)"; break; fi
done
if [ -z "$NODE_OK" ] && command -v node >/dev/null 2>&1; then
  NODE_OK="path"; log "Node sistem: $(node -v)"
fi
if [ -z "$NODE_OK" ]; then
  for DIR in /opt/alt/alt-nodejs22/root/usr /opt/alt/alt-nodejs20/root/usr; do
    if [ -x "$DIR/bin/node" ]; then
      export PATH="$DIR/bin:$PATH"; NODE_OK="alt"; log "Node alt: $(node -v)"; break
    fi
  done
fi
if [ -z "$NODE_OK" ]; then
  log "ERROR: Node.js tidak ditemukan — build butuh Node >= 20.9. Buat lewat cPanel → Setup Node.js App (tanpa perlu menjalankan app)."
  exit 1
fi
command -v npm >/dev/null 2>&1 || { log "ERROR: npm tidak ditemukan."; exit 1; }
export NODE_OPTIONS="${NODE_OPTIONS:---max-old-space-size=1536}"

# ---------- 2. Dependensi ----------
if [ "${SKIP_INSTALL:-0}" != "1" ]; then
  log "Instal dependensi (npm ci, fallback npm install)..."
  if npm ci --include=dev --no-audit --no-fund >>"$LOG" 2>&1; then
    log "npm ci selesai."
  elif npm install --include=dev --no-audit --no-fund >>"$LOG" 2>&1; then
    log "npm install selesai (fallback)."
  else
    log "ERROR: instalasi dependensi gagal."
    exit 1
  fi
fi

# ---------- 3. Build static export ----------
if [ "${SKIP_BUILD:-0}" != "1" ]; then
  log "Generate Prisma client (build-time; runtime 100% PHP)..."
  DATABASE_URL="${DATABASE_URL:-file:./db/custom.db}" npx prisma generate >>"$LOG" 2>&1 \
    && log "Prisma client siap." \
    || log "PERINGATAN: prisma generate gagal — data build jatuh ke seed."

  log "Build static export..."
  npm run build >>"$LOG" 2>&1 || { log "ERROR: build gagal — lihat log di atas."; exit 1; }
  [ -f out/index.html ] || { log "ERROR: out/index.html tidak ada — export tidak lengkap."; exit 1; }
  log "Build sukses: $(find out -type f | wc -l) file di out/."
fi

# ---------- 4. Salin ke public_html ----------
if [ "${SKIP_COPY:-0}" != "1" ]; then
  [ -d "$STATIC_TARGET" ] || mkdir -p "$STATIC_TARGET" || { log "ERROR: $STATIC_TARGET tidak dapat dibuat."; exit 1; }
  log "Salin out/ → $STATIC_TARGET ..."
  cp -r out/. "$STATIC_TARGET/" || { log "ERROR: salin gagal."; exit 1; }
  log "Salin selesai (hosting-api PHP ikut tersalin)."
fi

log "=== Deploy sukses → $STATIC_TARGET ==="
