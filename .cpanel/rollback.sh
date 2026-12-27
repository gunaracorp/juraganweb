#!/bin/bash
# ═══════════════════════════════════════════════════════════════
# JURAGANWEBSITE — Rollback 1-klik (paritas komprenusa v2)
# ═══════════════════════════════════════════════════════════════
# Memulihkan public_html dari arsip rilis yang dibuat otomatis oleh
# .cpanel/deploy.sh (folder $HOME/juraganweb-releases/<timestamp>).
#
# Pemakaian di terminal cPanel:
#   /bin/bash .cpanel/rollback.sh            ← daftar arsip + pilih
#   /bin/bash .cpanel/rollback.sh <id>       ← restore rilis spesifik
#   /bin/bash .cpanel/rollback.sh --ya       ← restore TERBARU tanpa konfirmasi
# Override uji lokal: JW_DEST=/tmp/x JW_REL=/tmp/rel
#
# Aman: config.local.php, db/*.sqlite*, storage/uploads/,
# storage/ratelimit.json, storage/logs/ dan .git/ TIDAK PERNAH ditimpa.
set -euo pipefail

DEST="${JW_DEST:-$HOME/public_html}"; DEST="${DEST/#\~/$HOME}"
REL="${JW_REL:-$HOME/juraganweb-releases}"; REL="${REL/#\~/$HOME}"

if [ ! -d "$REL" ]; then
    echo "rollback: belum ada arsip — deploy.sh baru membuat arsip pada deploy berikutnya."
    exit 1
fi

# Daftar arsip terurut terbaru → terlama
mapfile -t SNAP < <(ls -1d "$REL"/20* 2>/dev/null | sort -r)
if [ "${#SNAP[@]}" -eq 0 ]; then
    echo "rollback: arsip kosong."
    exit 1
fi

echo "Arsip rilis tersedia (terbaru dulu):"
i=1
for s in "${SNAP[@]}"; do
    info="$(cat "$s/.release-info.txt" 2>/dev/null || echo '(tanpa info)')"
    echo "  [$i] $(basename "$s") — $info"
    i=$((i + 1))
done

TARGET=""
case "${1:-}" in
    --ya) TARGET="${SNAP[0]}" ;;
    "")
        echo ""
        # read bisa gagal (EOF/closed stdin) — jangan biarkan set -e mematikan skrip
        pick=""
        read -r -p "Nomor arsip untuk di-restore [1-${#SNAP[@]}] (kosongkan = batal): " pick || true
        [ -z "$pick" ] && { echo "rollback: dibatalkan."; exit 0; }
        if ! [[ "$pick" =~ ^[0-9]+$ ]] || [ "$pick" -lt 1 ] || [ "$pick" -gt "${#SNAP[@]}" ]; then
            echo "rollback: nomor tidak valid."; exit 1
        fi
        TARGET="${SNAP[$((pick - 1))]}"
        ;;
    *)
        T="$REL/$1"
        [ -d "$T" ] || { echo "rollback: arsip '$1' tidak ditemukan."; exit 1; }
        TARGET="$T"
        ;;
esac

echo ""
echo "Restore $(basename "$TARGET") → $DEST"
# Snapshot keadaan SEKARANG juga diarsipkan agar setelah rollback masih bisa maju lagi
NOWTS="$(date +%Y%m%d-%H%M%S)"
if [ -f "$DEST/index.php" ]; then
    PRE="$REL/$NOWTS-pre-rollback"
    mkdir -p "$PRE"
    if command -v rsync >/dev/null 2>&1; then
        rsync -a --exclude='.git/' --exclude='config.local.php' --exclude='*.sqlite' --exclude='*.sqlite-journal' \
            --exclude='*.sqlite-wal' --exclude='*.sqlite-shm' --exclude='storage/uploads/' --exclude='storage/logs/' \
            --exclude='storage/ratelimit.json' --exclude='backups/' --exclude='.last-deploy.txt' \
            --exclude='.last-rollback.txt' \
            "$DEST/" "$PRE/" && printf 'JURAGANWEB snapshot pre-rollback %s\n' "$NOWTS" > "$PRE/.release-info.txt"
    fi
fi

if command -v rsync >/dev/null 2>&1; then
    rsync -a \
        --exclude='config.local.php' \
        --exclude='*.sqlite' \
        --exclude='*.sqlite-journal' \
        --exclude='*.sqlite-wal' \
        --exclude='*.sqlite-shm' \
        --exclude='storage/uploads/' \
        --exclude='storage/logs/' \
        --exclude='storage/ratelimit.json' \
        --exclude='backups/' \
        --exclude='.last-deploy.txt' \
        --exclude='.last-rollback.txt' \
        "$TARGET/" "$DEST/"
else
    for item in index.php install.php .htaccess robots.txt sitemap.php rss.php admin assets content hosting-api includes pages; do
        [ -e "$TARGET/$item" ] || continue
        if [ -d "$TARGET/$item" ]; then
            mkdir -p "$DEST/$item"
            cp -a "$TARGET/$item/." "$DEST/$item/"
        else
            cp -a "$TARGET/$item" "$DEST/"
        fi
    done
fi

printf 'JURAGANWEB rollback %s → rilis %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$(basename "$TARGET")" > "$DEST/.last-rollback.txt"
echo ""
echo "ROLLBACK OK → $(basename "$TARGET")"
echo "Uji sehat: buka beranda & CMS login — footer menunjukkan versi."
echo "Catatan: config.local.php & database TIDAK disentuh; rollback hanya berlaku utk file aplikasi."
