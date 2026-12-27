#!/bin/bash
# ═══════════════════════════════════════════════════════════════
# JURAGANWEBSITE — deploy isi repo → $HOME/public_html (v3)
# ═══════════════════════════════════════════════════════════════
# Aman untuk instalasi produksi. TIDAK menyentuh:
#   config.local.php     (kredensial DB hasil installer)
#   db/*.sqlite*         (database SQLite produksi)
#   storage/uploads/ storage/ratelimit.json storage/logs/ (file runtime)
#   .git/                (repo internal)
# Tanda deploy sukses: $DEST/.last-deploy.txt
#
# Paritas komprenusa v2: sebelum menulis rilis baru, public_html diarsipkan
#   ke $HOME/juraganweb-releases/<YYYYMMDD-HHMMSS>/ (retensi 5 rilis).
#   Pemulihan: .cpanel/rollback.sh [id]
# Paritas komprenusa v3 — mode opsional:
#   ./deploy.sh                     → produksi (default)
#   ./deploy.sh --branch staging    → checkout branch dulu, lalu deploy
#   ./deploy.sh --dest ~/staging    → deploy ke folder lain
#   ./deploy.sh --staging           → mode staging lengkap:
#       DEST=$HOME/staging · .htaccess noindex di-ensure
#       · config.local.php diambil dari $HOME/config-staging.local.php
#       · rollback TIDAK mengarsipkan staging (produksi tak terganggu)
set -euo pipefail

REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DEST="${JW_DEST:-$HOME/public_html}"; DEST="${DEST/#\~/$HOME}"
REL="${JW_REL:-$HOME/juraganweb-releases}"; REL="${REL/#\~/$HOME}"
BRANCH=""
STAGING=0

# ═══ Argumen CLI ═══
while [ $# -gt 0 ]; do
    case "$1" in
        --branch)  BRANCH="${2:-}"; shift 2 ;;
        --dest)    DEST="${2:-}"; DEST="${DEST/#\~/$HOME}"; shift 2 ;;
        --staging) STAGING=1; shift ;;
        *) echo "deploy: argumen tak dikenal: $1 (dukungan: --branch B --dest D --staging)"; exit 1 ;;
    esac
done
if [ "$STAGING" = "1" ]; then
    [ "$DEST" = "$HOME/public_html" ] && DEST="$HOME/staging"   # staging tak pernah menimpa produksi
fi
cd "$REPO"
mkdir -p "$DEST"

# ═══ Checkout branch (opsional) — repo cPanel harus punya branch tsb ═══
if [ -n "$BRANCH" ]; then
    git rev-parse --verify "$BRANCH" >/dev/null 2>&1 || git fetch --quiet origin "$BRANCH" || true
    git rev-parse --verify "$BRANCH" >/dev/null 2>&1 || { echo "deploy: branch '$BRANCH' tidak ditemukan"; exit 1; }
    git checkout --quiet "$BRANCH"
    echo "deploy: checkout branch $BRANCH"
fi

COMMIT="$(git rev-parse --short HEAD 2>/dev/null || echo unknown)"
MODE_TAG="$([ "$STAGING" = "1" ] && echo "STAGING" || echo "PRODUKSI")"

# ═══ Arsipkan rilis aktif SEBELUM deploy (rollback 1-klik) ═══
if [ "$STAGING" != "1" ] && [ -f "$DEST/index.php" ] && [ -d "$DEST/includes" ]; then
    TS="$(date +%Y%m%d-%H%M%S)"
    SNAP="$REL/$TS"
    mkdir -p "$SNAP"
    if command -v rsync >/dev/null 2>&1; then
        rsync -a \
        --exclude='.git/' \
        --exclude='.github/' \
        --exclude='.cpanel/' \
        --exclude='tests/' \
        --exclude='config.local.php' \
        --exclude='deploy.log' \
        --exclude='*.sqlite' \
        --exclude='*.sqlite-journal' \
        --exclude='*.sqlite-wal' \
        --exclude='*.sqlite-shm' \
        --exclude='storage/uploads/' \
        --exclude='storage/logs/' \
        --exclude='storage/ratelimit.json' \
            --exclude='.last-deploy.txt' \
            --exclude='.last-rollback.txt' \
            "$DEST/" "$SNAP/"
    else
        # Fallback tanpa rsync — salin eksplisit per item (tanpa wildcard)
        for item in index.php install.php .htaccess robots.txt sitemap.php rss.php admin assets content hosting-api includes pages; do
            [ -e "$DEST/$item" ] || continue
            if [ -d "$DEST/$item" ]; then
                mkdir -p "$SNAP/$item"
                cp -a "$DEST/$item/." "$SNAP/$item/"
            else
                cp -a "$DEST/$item" "$SNAP/$item"
            fi
        done
    fi
    printf 'JURAGANWEB arsip rilis %s (sebelum deploy commit %s)\n' "$TS" "$COMMIT" > "$SNAP/.release-info.txt"
    # Retensi: simpan 5 arsip terbaru
    ls -1d "$REL"/20* 2>/dev/null | sort -r | tail -n +6 | while read -r old; do
        rm -rf "$old"
    done
    echo "deploy: rilis aktif diarsipkan → juraganweb-releases/$TS (rollback: .cpanel/rollback.sh $TS)"
fi

printf 'JURAGANWEB deploy %s (%s) | commit %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$MODE_TAG" "$COMMIT" > "$DEST/.last-deploy.txt"

if command -v rsync >/dev/null 2>&1; then
    rsync -a \
        --exclude='.git/' \
        --exclude='.github/' \
        --exclude='.cpanel/' \
        --exclude='tests/' \
        --exclude='config.local.php' \
        --exclude='deploy.log' \
        --exclude='*.sqlite' \
        --exclude='*.sqlite-journal' \
        --exclude='*.sqlite-wal' \
        --exclude='*.sqlite-shm' \
        --exclude='storage/uploads/' \
        --exclude='storage/logs/' \
        --exclude='storage/ratelimit.json' \
            --exclude='backups/' \
            "$REPO/" "$DEST/"
    MODE="rsync"
else
    # Fallback tanpa rsync: salin eksplisit per item (tanpa wildcard!)
    for item in index.php install.php .htaccess robots.txt sitemap.php rss.php admin assets content hosting-api includes pages; do
        [ -e "$item" ] || continue
        if [ -d "$item" ]; then
            mkdir -p "$DEST/$item"
            cp -a "$item/." "$DEST/$item/"
        else
            cp -a "$item" "$DEST/"
        fi
    done
    MODE="cp-fallback"
fi

# ═══ Pastikan storage & db produksi ada + pelindung upload ═══
mkdir -p "$DEST/storage/uploads" "$DEST/db"
if [ ! -f "$DEST/storage/uploads/.htaccess" ]; then
    printf '<FilesMatch "\\.php|\\.phtml|\\.phar$">\n  Require all denied\n</FilesMatch>\nOptions -ExecCGI -Indexes\n' > "$DEST/storage/uploads/.htaccess"
    echo "deploy: .htaccess pelindung storage/uploads dibuat"
fi

# ═══ Staging: noindex otomatis + config terpisah ═══
if [ "$STAGING" = "1" ]; then
    if [ -f "$DEST/.htaccess" ] && ! grep -q "JW-STAGING-NOINDEX" "$DEST/.htaccess"; then
        cat >> "$DEST/.htaccess" << 'HT'

# JW-STAGING-NOINDEX — blok otomatis deploy.sh --staging
<IfModule mod_headers.c>
    Header set X-Robots-Tag "noindex, nofollow"
</IfModule>
HT
        echo "deploy: .htaccess staging diberi blok noindex"
    fi
    if [ -f "$HOME/config-staging.local.php" ]; then
        cp -a "$HOME/config-staging.local.php" "$DEST/config.local.php"
        echo "deploy: config staging disalin dari ~/config-staging.local.php"
    else
        echo "deploy: PERINGATAN — ~/config-staging.local.php belum ada; salin config.local.php staging ke sana agar DB terpisah"
    fi
    echo "deploy: STAGING AKTIF — $DEST dijamin noindex (header .htaccess)"
fi

echo "DEPLOY OK ($MODE_TAG) | mode $MODE | commit $COMMIT | $REPO → $DEST"
