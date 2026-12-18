#!/bin/bash
# Test suite end-to-end JuraganWebsite PHP (PHP 8.2 static binary + sqlite dev DB)
set -u
PHP="${PHP_BIN:-$(command -v php || echo /home/z/my-project/scripts/php-bin/php82)}"
REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PORT=8099
BASE="http://127.0.0.1:$PORT"
PASS=0; FAIL=0

# --- DB test: copy custom.db → jw.sqlite via helper PHP (tanpa interpolasi shell) ---
cd "$REPO"
$PHP "$REPO/tests/mk_test_admin.php"

# --- server ---
if curl -s -o /dev/null "$BASE" 2>/dev/null; then :; else
  PHP_CLI_SERVER_WORKERS=4 $PHP -S 127.0.0.1:$PORT tests/router-local.php > /tmp/phpserver.log 2>&1 &
  SERVER_PID=$!
  sleep 1.2
fi

check() { checkjar "" "$@"; }

checkjar() { # $1 jar(kosong=publik), $2 nama, $3 url, $4 grep-opsional, $5 http-code-opsional
  local jar="${1:-}" name="$2" url="$3" grep_="${4:-}" expect="${5:-200}" code ok=1
  local args=(-s -o /tmp/last.html -w "%{http_code}" --retry 3 --retry-connrefused --retry-delay 1)
  [ -n "$jar" ] && args+=(-b "$jar" -c "$jar")
  code=$(curl "${args[@]}" "$BASE$url")
  [ "$code" = "$expect" ] || ok=0
  if [ $ok -eq 1 ] && [ -n "$grep_" ]; then grep -q "$grep_" /tmp/last.html || ok=0; fi
  if [ $ok -eq 1 ]; then PASS=$((PASS+1)); echo "  ✓ $name ($code)";
  else FAIL=$((FAIL+1)); echo "  ✗ $name ($code) ${grep_:-}"; head -c 200 /tmp/last.html; echo; fi
}

echo "=== HALAMAN PUBLIK ==="
check "Beranda"                    "/" "JuraganWebsite"
check "SEO meta og:title"          "/" "og:title"
check "SEO canonical"              "/" "rel=\"canonical\""
check "JSON-LD Organization"       "/" '"@type":"Organization"'
check "Pricing"                    "/pricing" "Web Hosting"
check "Hosting"                    "/hosting" "LiteSpeed"
check "VPS"                        "/vps" "KVM"
check "Cloud"                      "/cloud" "Autoscaling"
check "SSL"                        "/ssl" "SSL"
check "Domain"                     "/domain" ".com"
check "Email"                      "/email" "Email Bisnis"
check "WordPress"                  "/wordpress" "WordPress"
check "Website Builder"            "/website-builder" "Drag"
check "AI Builder"                 "/ai-builder" "AI"
check "Blog"                       "/blog" "Blog"
check "Blog detail"                "/blog/5-alasan-website-untuk-bisnis-2025" "2025"
check "Blog JSON-LD Article"       "/blog/5-alasan-website-untuk-bisnis-2025" '"@type":"Article"'
check "Knowledge"                  "/knowledge" "Knowledge"
check "Providers"                  "/providers" "Amazon"
check "Provider detail"            "/providers/amazon-aws" "JuraganWebsite vs"
check "Portfolio"                  "/portfolio" "Karya"
check "About"                      "/about" "2007"
check "Contact"                    "/contact" "Konsultasi Gratis"
check "Compare"                    "/compare" "Perbandingan"
check "Login"                      "/login" "Client Area"
check "Register"                   "/register" "Daftar"
check "Cart kosong"                "/cart" "Keranjang"
checkjar "" "404 page" "/halaman-tak-ada" "Halaman Ilang" "404"

echo "=== SEO FILES ==="
check "sitemap.xml"                "/sitemap.xml" "urlset"
check "sitemap 45+ URL"            "/sitemap.xml" "providers/amazon-aws"
check "rss.xml"                    "/rss.xml" "rss version"
check "robots.txt"                 "/robots.txt" "GPTBot"

echo "=== ASET ==="
check "CSS app"                    "/assets/css/jw-app.css" ""
check "CSS base (fonts)"           "/assets/css/jw-base.css" "@font-face"
check "Logo SVG"                   "/assets/img/logo.svg" "svg"
check "Gambar blog"                "/assets/img/blog/panduan-seo-untuk-pemula.jpg" ""

echo "=== CMS ADMIN ==="
TOKEN=$(curl -s -c /tmp/jar.txt "$BASE/admin/login" | grep -oE 'name="_csrf" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
echo "  csrf token: ${TOKEN:0:8}…"
CODE=$(curl -s -b /tmp/jar.txt -c /tmp/jar.txt -o /dev/null -w "%{http_code}" -X POST "$BASE/admin/login" \
  --data-urlencode "username=admin" --data-urlencode "password=test1234" --data-urlencode "_csrf=$TOKEN")
if [ "$CODE" = "302" ] || [ "$CODE" = "303" ]; then PASS=$((PASS+1)); echo "  ✓ Login admin (302)"; else FAIL=$((FAIL+1)); echo "  ✗ Login admin ($CODE)"; fi
checkjar /tmp/jar.txt "Dashboard CMS" "/admin" "CMS JuraganWebsite"
checkjar /tmp/jar.txt "CMS Posts" "/admin?page=posts" "Artikel Baru"
checkjar /tmp/jar.txt "CMS Knowledge" "/admin?page=knowledge" "Panduan"
checkjar /tmp/jar.txt "CMS Media" "/admin?page=media" "Upload"
checkjar /tmp/jar.txt "CMS Settings" "/admin?page=settings" "Identitas"
checkjar /tmp/jar.txt "CMS Messages" "/admin?page=messages" "Pesan"
checkjar /tmp/jar.txt "CMS Customers" "/admin?page=customers" "Customer"
checkjar /tmp/jar.txt "CMS Profile" "/admin?page=profile" "Ganti Password"

EMAIL="budi$RANDOM@test.local"
echo "=== PORTAL CLIENT === (email: $EMAIL)"
TOKEN2=$(curl -s -c /tmp/jar2.txt "$BASE/register" | grep -oE 'name="_csrf" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
LOC=$(curl -s -b /tmp/jar2.txt -c /tmp/jar2.txt -o /dev/null -w "%{http_code} %{redirect_url}" -X POST "$BASE/register" --data-urlencode "name=Budi Testimoni" --data-urlencode "email=$EMAIL" --data-urlencode "phone=08123" --data-urlencode "password=rahasia123" --data-urlencode "_csrf=$TOKEN2")
echo "$LOC" | grep -q "/client" && { PASS=$((PASS+1)); echo "  ✓ Register client ($LOC)"; } || { FAIL=$((FAIL+1)); echo "  ✗ Register ($LOC)"; curl -s -b /tmp/jar2.txt "$BASE/register" | grep -oE '(role="status"|border-red-300)[^<]{0,40}<[^>]*>[^<]{0,160}' | head -2; }
checkjar /tmp/jar2.txt "Client dashboard" "/client" "Halo,"
checkjar /tmp/jar2.txt "Client invoices" "/client/invoices" "Tagihan"
CODE=$(curl -s -b /tmp/jar2.txt -c /tmp/jar2.txt -o /dev/null -w "%{http_code}" -X POST "$BASE/client/tickets" \
  --data-urlencode "subject=Saya butuh bantuan" --data-urlencode "message=Test tiket otomatis" --data-urlencode "_csrf=$TOKEN2")
[ "$CODE" = "302" ] && { PASS=$((PASS+1)); echo "  ✓ Buat tiket (302)"; } || { FAIL=$((FAIL+1)); echo "  ✗ Tiket ($CODE)"; }
checkjar /tmp/jar2.txt "Tiket tampil" "/client/tickets" "Saya butuh bantuan"

echo "=== KERANJANG & CHECKOUT ===
"
TOKEN3=$(curl -s -b /tmp/jar2.txt -c /tmp/jar2.txt "$BASE/pricing" | grep -oE 'name="_csrf" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
curl -s -b /tmp/jar2.txt -c /tmp/jar2.txt -o /dev/null -X POST "$BASE/cart" \
  --data-urlencode "action=add" --data-urlencode "slug=hosting-single" --data-urlencode "_csrf=$TOKEN3"
checkjar /tmp/jar2.txt "Cart berisi" "/cart" "Hosting Single"
CODE=$(curl -s -b /tmp/jar2.txt -c /tmp/jar2.txt -o /dev/null -w "%{http_code} %{redirect_url}" -X POST "$BASE/checkout" --data-urlencode "paymentMethod=transfer" --data-urlencode "_csrf=$TOKEN3")
echo "$CODE" | grep -q "/client" && { PASS=$((PASS+1)); echo "  ✓ Checkout → invoice ($CODE)"; } || { FAIL=$((FAIL+1)); echo "  ✗ Checkout ($CODE)"; }
checkjar /tmp/jar2.txt "Invoice muncul" "/client/invoices" "INV-"

# --- SECURITY.TXT (RFC 8615) + GUARD INSTALLER ---
check "security.txt RFC 8615" "/.well-known/security.txt" "Contact:"
check "install.php: guard sudah-terinstal" "/install.php" "sudah terinstal"
check "install.php: force=1 buka form" "/install.php?force=1" "Jalankan Instalasi"

# --- DRAFT-LEAK + TICKET-THROTTLE ---
TOKA=$(curl -s -b /tmp/jar.txt -c /tmp/jar.txt "$BASE/admin?page=post-form" | grep -oE 'name="_csrf" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
curl -s -b /tmp/jar.txt -c /tmp/jar.txt -o /dev/null -X POST "$BASE/admin?page=posts" \
  --data-urlencode "action=save" --data-urlencode "id=" \
  --data-urlencode "titleId=Draft Leak Test" --data-urlencode "contentId=Isi draft rahasia" \
  --data-urlencode "_csrf=$TOKA"
curl -s -o /tmp/last.html "$BASE/blog/draft-leak-test"
grep -q "Artikel Tidak Ditemukan" /tmp/last.html \
  && { PASS=$((PASS+1)); echo "  ✓ Draft tak terlihat publik (artikel 404)"; } \
  || { FAIL=$((FAIL+1)); echo "  ✗ DRAFT LEAK!"; }

for i in 1 2 3 4 5 6 7 8 9 10 11; do
  curl -s -b /tmp/jar2.txt -c /tmp/jar2.txt -o /dev/null -X POST "$BASE/client/tickets" \
    --data-urlencode "subject=Tiket uji $i" --data-urlencode "message=Isi tiket uji ke-$i" \
    --data-urlencode "_csrf=$TOKEN3"
done
grep -q "Terlalu banyak" <(curl -s -b /tmp/jar2.txt -c /tmp/jar2.txt "$BASE/client/tickets") \
  && { PASS=$((PASS+1)); echo "  ✓ Tiket throttle aktif (11 tiket → ditahan)"; } \
  || { FAIL=$((FAIL+1)); echo "  ✗ Ticket throttle"; }

# --- CONTACT-THROTTLE + NEWSLETTER-THROTTLE (rate limit form publik) ---
rm -f storage/ratelimit.json
curl -s -c /tmp/jar5.txt "$BASE/contact" > /dev/null
TOK5=$(curl -s -b /tmp/jar5.txt -c /tmp/jar5.txt "$BASE/contact" | grep -oE 'name="_csrf" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
for i in 1 2 3 4 5 6 7 8 9; do
  curl -s -b /tmp/jar5.txt -c /tmp/jar5.txt -o /dev/null -X POST "$BASE/contact" \
    --data-urlencode "name=Uji Throttle" --data-urlencode "email=throttle-$i@example.com" \
    --data-urlencode "subject=Uji" --data-urlencode "message=Pesan uji throttling $i" \
    --data-urlencode "_csrf=$TOK5"
done
grep -q "Terlalu banyak" <(curl -s -b /tmp/jar5.txt -c /tmp/jar5.txt "$BASE/contact") \
  && { PASS=$((PASS+1)); echo "  ✓ Contact throttle aktif (9 pesan → ditahan)"; } \
  || { FAIL=$((FAIL+1)); echo "  ✗ Contact throttle"; }

rm -f storage/ratelimit.json
curl -s -c /tmp/jar6.txt "$BASE/blog" > /dev/null
TOK6=$(curl -s -b /tmp/jar6.txt -c /tmp/jar6.txt "$BASE/blog" | grep -oE 'name="_csrf" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
for i in 1 2 3 4 5 6; do
  curl -s -b /tmp/jar6.txt -c /tmp/jar6.txt -o /dev/null -X POST "$BASE/newsletter" \
    --data-urlencode "email=nlthrottle-$i@example.com" --data-urlencode "_csrf=$TOK6"
done
grep -q "Terlalu banyak" <(curl -s -b /tmp/jar6.txt -c /tmp/jar6.txt "$BASE/blog") \
  && { PASS=$((PASS+1)); echo "  ✓ Newsletter throttle aktif (6 langganan → ditahan)"; } \
  || { FAIL=$((FAIL+1)); echo "  ✗ Newsletter throttle"; }

# --- NEWSLETTER: anti-duplikat (subscribe 2x tetap aman) ---
curl -s -c /tmp/jar4.txt "$BASE/blog" > /dev/null
TOKEN4=$(curl -s -b /tmp/jar4.txt -c /tmp/jar4.txt "$BASE/blog" | grep -oE 'name="_csrf" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
curl -s -b /tmp/jar4.txt -c /tmp/jar4.txt -o /dev/null -X POST "$BASE/newsletter" --data-urlencode "email=dup-test@example.com" --data-urlencode "_csrf=$TOKEN4"
CODE=$(curl -s -b /tmp/jar4.txt -c /tmp/jar4.txt -o /dev/null -w "%{http_code}" -X POST "$BASE/newsletter" --data-urlencode "email=dup-test@example.com" --data-urlencode "_csrf=$TOKEN4")
[ "$CODE" = "302" ] && { PASS=$((PASS+1)); echo "  ✓ Newsletter duplikat aman ($CODE)"; } || { FAIL=$((FAIL+1)); echo "  ✗ Newsletter dup ($CODE)"; }

# --- HARDENING: logout wajib token CSRF + badge versi ---
CODE=$(curl -s -b /tmp/jar2.txt -c /tmp/jar2.txt -o /dev/null -w "%{http_code} %{redirect_url}" "$BASE/logout")
echo "$CODE" | grep -q "/client" && { PASS=$((PASS+1)); echo "  ✓ Logout tanpa token ditolak ($CODE)"; } || { FAIL=$((FAIL+1)); echo "  ✗ Logout guard ($CODE)"; }
checkjar /tmp/jar2.txt "Sesi client masih aktif" "/client" "Dashboard"
CODE=$(curl -s --retry 3 --retry-connrefused --retry-delay 1 -o /tmp/last.html -w "%{http_code}" "$BASE/")
APPV=$(grep -oE "JW_VERSION = '[^']+'" "$REPO/includes/bootstrap.php" | grep -oE "'[^']+'" | tr -d "'")
[ "$CODE" = "200" ] && grep -q "v$APPV" /tmp/last.html && { PASS=$((PASS+1)); echo "  ✓ Badge versi v$APPV di footer (200)"; } || { FAIL=$((FAIL+1)); echo "  ✗ Badge versi ($CODE)"; }

echo "=== API PHP (hosting-api) ==="
checkjar "" "API posts (JSON terkontrol)" "/api/posts" "\"ok\""

echo
# Beres-beres: matikan server dev milik suite (anti-zombi)
[ -n "${SERVER_PID:-}" ] && kill "$SERVER_PID" 2>/dev/null
echo "=== HASIL: $PASS PASS, $FAIL FAIL ==="
exit $FAIL
