#!/bin/bash
# ============================================================
# deploy.sh — JuraganWebsite autodeploy untuk cPanel
# Dipanggil oleh .cpanel.yml setiap kali repo ter-update.
#
# Dua mode deploy (atur lewat file .deploy.env di root repo):
#   DEPLOY_MODE=node   (default) → build Next.js standalone + restart Passenger
#   DEPLOY_MODE=static           → build static export (SHARED_HOSTING=1)
#
# Contoh .deploy.env:
#   DEPLOY_MODE=node
#   APP_ROOT=/home/juraganw/repositories/juraganweb
#   # STATIC_TARGET=/home/juraganw/public_html   (hanya untuk mode static)
# ============================================================
set -u

REPO="/home/juraganw/repositories/juraganweb"
cd "$REPO" || { echo "Gagal masuk $REPO"; exit 1; }

LOG="$REPO/deploy.log"
ts() { date "+%Y-%m-%d %H:%M:%S"; }
log() { echo "[$(ts)] $*" | tee -a "$LOG"; }

log "=== Deploy dimulai (commit: $(git rev-parse --short HEAD 2>/dev/null || echo 'unknown')) ==="

# ---------- 0. Opsional: file .deploy.env ----------
if [ -f "$REPO/.deploy.env" ]; then
  # shellcheck disable=SC1091
  . "$REPO/.deploy.env"
  log ".deploy.env dimuat (mode: ${DEPLOY_MODE:-node})"
fi
DEPLOY_MODE="${DEPLOY_MODE:-node}"
APP_ROOT="${APP_ROOT:-$REPO}"

# ---------- 1. Deteksi Node.js & npm ----------
NODE_OK=""
# 1a. Virtualenv cPanel Application Manager (pola: ~/nodevenv/<app>/<ver>/bin/activate)
for ACT in $(ls /home/juraganw/nodevenv/*/bin/activate 2>/dev/null | sort -r); do
  # shellcheck disable=SC1090
  . "$ACT" 2>/dev/null
  if command -v node >/dev/null 2>&1; then NODE_OK="venv"; log "Node dari virtualenv: $(node -v) ($ACT)"; break; fi
done
# 1b. Node di PATH sistem
if [ -z "$NODE_OK" ] && command -v node >/dev/null 2>&1; then
  NODE_OK="path"; log "Node sistem: $(node -v)"
fi
# 1c. Node alt (CloudLinux) — coba versi terbaru dulu
if [ -z "$NODE_OK" ]; then
  for DIR in /opt/alt/alt-nodejs22/root/usr /opt/alt/alt-nodejs20/root/usr /opt/alt/alt-nodejs18/root/usr; do
    if [ -x "$DIR/bin/node" ]; then
      export PATH="$DIR/bin:$PATH"
      NODE_OK="alt"; log "Node alt: $(node -v) ($DIR)"
      break
    fi
  done
fi
if [ -z "$NODE_OK" ]; then
  log "ERROR: Node.js tidak ditemukan. Buat aplikasi Node via cPanel → Setup Node.js App (Application Manager), lalu jalankan deploy ulang."
  exit 1
fi
if ! command -v npm >/dev/null 2>&1; then
  log "ERROR: npm tidak ditemukan di lingkungan Node ($NODE_OK)."
  exit 1
fi

# Batas memori build (shared hosting biasanya terbatas)
export NODE_OPTIONS="${NODE_OPTIONS:---max-old-space-size=1536}"

# ---------- 2. Instal dependensi ----------
log "Menginstal dependensi (npm ci, fallback npm install)..."
if npm ci --include=dev --no-audit --no-fund >>"$LOG" 2>&1; then
  log "npm ci selesai."
elif npm install --include=dev --no-audit --no-fund >>"$LOG" 2>&1; then
  log "npm install selesai (fallback)."
else
  log "ERROR: instalasi dependensi gagal. Lihat log di atas."
  exit 1
fi

# ---------- 3. Prisma client ----------
log "Generate Prisma client..."
DATABASE_URL="${DATABASE_URL:-file:./db/custom.db}" npx prisma generate >>"$LOG" 2>&1 \
  && log "Prisma client siap." \
  || log "PERINGATAN: prisma generate gagal (build mungkin tetap jalan bila client sudah ada)."

# ---------- 4. Build ----------
if [ "$DEPLOY_MODE" = "static" ]; then
  log "Build static export (SHARED_HOSTING=1)..."
  if SHARED_HOSTING=1 npm run build >>"$LOG" 2>&1; then
    log "Static export selesai → $REPO/out"
    if [ -n "${STATIC_TARGET:-}" ] && [ -d "$STATIC_TARGET" ]; then
      log "Menyalin hasil build ke $STATIC_TARGET ..."
      cp -r "$REPO/out/." "$STATIC_TARGET/" && log "Salin selesai."
    else
      log "STATIC_TARGET tidak diatur — hasil build tidak disalin. Atur di .deploy.env bila ingin auto-copy."
    fi
  else
    log "ERROR: static export gagal."
    exit 1
  fi
else
  log "Build Next.js standalone (produksi)..."
  if npm run build >>"$LOG" 2>&1; then
    log "Build standalone selesai → $REPO/.next/standalone"
  else
    log "ERROR: build gagal. Periksa log di atas."
    exit 1
  fi

  # ---------- 5. Restart aplikasi Node (Passenger) ----------
  mkdir -p "$APP_ROOT/tmp" 2>/dev/null
  touch "$APP_ROOT/tmp/restart.txt"
  log "Restart app (tmp/restart.txt di $APP_ROOT)."
fi

log "=== Deploy selesai sukses ==="
