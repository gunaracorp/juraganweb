<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=6,11,20&height=180&section=header&text=JuraganWebsite&fontSize=52&fontColor=ffffff&animation=fadeIn&desc=Super%20Web%20App%20PHP%208.2%20%C2%B7%20Shared%20Hosting%20Native%20%C2%B7%20Sejak%202007&descSize=18&descAlignY=68" width="100%" alt="JuraganWebsite"/>

<a href="https://juraganwebsite.web.id"><img src="https://readme-typing-svg.demolab.com?font=Plus+Jakarta+Sans:wght@700;800&size=26&duration=2800&pause=900&color=7C3AED&center=true&vCenter=true&random=false&width=760&height=70&lines=Bukan+HTML+statis.+Bukan+Node+server.+PHP+8.2+MURNI.;Website+%2B+Hosting+%2B+CMS+Terrangin+di+Satu+Repo;Push+GitHub+%E2%86%92+Langsung+Live+di+cPanel" alt="Typing SVG"/></a>

[![Versi](https://img.shields.io/badge/Versi-1.5.0-7C3AED?style=for-the-badge)](WORKLOG.md)
[![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.2/)
[![No Node.js](https://img.shields.io/badge/Node.js-Tidak%20Dibutuhkan-cb3837?style=for-the-badge&logo=nodedotjs&logoColor=white)](#-arsitektur)
[![Hosting](https://img.shields.io/badge/Shared%20Hosting-cPanel-F5A623?style=for-the-badge&logo=cpanel&logoColor=white)](#-deploy)
[![Tests](https://img.shields.io/badge/E2E%20Tests-54%2F54%20PASS-22C55E?style=for-the-badge&logo=checkmarx&logoColor=white)](#-testing)

**Gabungan terbaik Hostinger + IDCloudHost + GoDaddy — dibangun 100% PHP murni untuk bisnis Indonesia.**

[🌐 Live Demo](https://juraganwebsite.web.id) · [🛠️ CMS Admin](#️-cms-admin) · [🚀 Deploy 5 Menit](#-deploy) · [📖 API](#-api)

---

</div>

## 📑 Daftar Isi

| | | |
|---|---|---|
| [✨ Fitur](#-fitur-unggulan) | [🏗️ Arsitektur](#️-arsitektur) | [🛠️ CMS Admin](#️-cms-admin) |
| [📁 Struktur](#-struktur-project) | [🚀 Deploy](#-deploy) | [🔌 API](#-api) |
| [🔐 Keamanan](#-keamanan) | [🧪 Testing](#-testing) | [🗺️ Roadmap](#️-roadmap) |

<br>

## 🌟 Tentang

**JuraganWebsite** adalah platform all-in-one — jasa pembuatan website, hosting, VPS, domain, SSL, email bisnis, dan website builder AI — yang berjalan **100% PHP 8.2 murni di shared hosting/cPanel**. Tanpa Node.js, tanpa build step, tanpa VPS: upload → langsung jalan.

<div align="center">

| Kebutuhan | JuraganWebsite |
|:---|:---|
| 🖥️ Server | Apache + **PHP ≥ 8.2** (8.2 & 8.3 keduanya didukung) — standar semua cPanel |
| 🗄️ Database | MySQL (produksi) · SQLite (dev) · **JSON seed (tanpa DB pun jalan!)** |
| 💾 Build step | **NOL** — `git push` = langsung deploy |
| 💰 Biaya infra | Cukup hosting biasa Rp 30–50 ribu/bulan |

</div>

## ✨ Fitur Unggulan

### 🏠 Website Publik — 31 Route
<details open>
<summary><b>Lihat semua halaman</b></summary>

| Kategori | Route |
|---|---|
| **Layanan (9)** | `/hosting` `/vps` `/cloud` `/ssl` `/domain` `/email` `/wordpress` `/website-builder` `/ai-builder` |
| **Komersial** | `/pricing` (7 kategori paket + filter) · `/compare` · `/providers` + 16 halaman perbandingan |
| **Konten** | `/blog` + detail · `/knowledge` + detail · `/portfolio` |
| **Transaksi** | Keranjang (session) → `/checkout` → invoice otomatis |
| **Portal** | `/register` `/login` `/client` (dashboard, tagihan, tiket support, profil) |
| **Company** | `/about` (timeline 2007→2026) · `/contact` (form + WhatsApp) |
| **SEO feeds** | `/sitemap.xml` (dinamis) · `/rss.xml` · `/robots.txt` |

</details>

### 🔍 SEO & AI Answer Engines — Level Enterprise
- ✅ Meta lengkap per-halaman: title, canonical, Open Graph, Twitter Card
- ✅ **JSON-LD**: Organization, WebSite + SearchAction, Service, Article, BreadcrumbList, FAQPage
- ✅ Sitemap XML dinamis dari DB (fallback seed) — 45+ URL
- ✅ `robots.txt` mengizinkan **GPTBot, ClaudeBot, PerplexityBot, Google-Extended** — supaya jawaban AI menyebut website-mu
- ✅ RSS 2.0 feed otomatis

### 🛠️ CMS Admin
CMS lengkap di `/admin` — tulis artikel, upload media, atur situs, tanpa sentuh kode:

| Modul | Kemampuan |
|---|---|
| 📝 **Blog** | CRUD + publish/unpublish 1 klik, SEO meta per artikel, featured, pagination, pencarian |
| 📚 **Knowledge** | CRUD panduan (markdown sederhana) |
| 🖼️ **Media** | Upload gambar (validasi MIME, maks 5MB), galeri, hapus |
| 💬 **Pesan** | Inbox form kontak — tandai dibaca / hapus |
| 👥 **Customers** | Daftar pelanggan + statistik belanja |
| ⚙️ **Pengaturan** | Identitas situs, kontak, sosmed, Google Analytics — tanpa edit file |
| 🔐 **Profil** | Ganti password (bcrypt) |

> 🔒 Dilengkapi: CSRF token per-form, rate limit login (5×/10 menit), password bcrypt, session regeneration, upload anti-PHP-exec.

<br>

## 🏗️ Arsitektur

```mermaid
flowchart LR
    A[Browser] -->|Apache .htaccess| B{Router}
    B -->|/| C[index.php<br/>Front Controller]
    B -->|/api/*| D[hosting-api/<br/>50 endpoint PHP]
    B -->|file statis| E[assets/ CSS·JS·IMG·Font]
    B -->|/sitemap.xml /rss.xml| F[Feed dinamis]
    C --> G[includes/<br/>Content·SEO·Auth·DB]
    G --> H{Sumber Data}
    H -->|produksi| I[(MySQL · jw_*)]
    H -->|dev| J[(SQLite)]
    H -->|fallback| K[content/seed/*.json]
    C --> L[pages/ 20+ template]
    C --> M[admin/ CMS]
    M --> G
    D --> I
```

**Kunci desain — *Graceful Degradation*:** `ContentStore` mencoba MySQL → SQLite → **JSON seed**. Website tetap tampil penuh bahkan sebelum database di-install — praktis mustahil "white screen" di shared hosting.

<div align="center">

| Layer | Teknologi | Keterangan |
|---|---|---|
| **Frontend** | PHP 8.2 template + Tailwind (pre-compiled) | Desain shadcn purple/gold, responsif penuh |
| **Interaksi** | Vanilla JS (`jw.js`) | Menu mobile, filter paket, flash toast |
| **Backend** | Front controller + `ContentStore` | Router PRG, sesi, CSRF |
| **Database** | MySQL `jw_*` (40 tabel) | Sama dengan API — satu sumber kebenaran |
| **CMS** | `/admin` — 10 modul | CRUD, media, settings |
| **SEO** | Meta + JSON-LD + Feed | Site-wide & per-halaman |

</div>

## 📁 Struktur Project

```
juraganweb/
├── 🌐 index.php            # Front controller + router (PRG)
├── 🔒 .htaccess            # Rewrite, keamanan, cache, blok folder sensitif
├── ⚙️ install.php          # Installer 1-klik: schema + seed + admin
├── 🗺️ sitemap.php / rss.php / robots.txt
│
├── 📂 includes/            # Inti aplikasi
│   ├── bootstrap.php       # Boot + controller + handler POST
│   ├── config.php          # Default + override config.local.php
│   ├── db.php              # PDO dual-driver (MySQL/SQLite) + graceful
│   ├── content.php         # ContentStore: DB → seed JSON fallback
│   ├── seo.php             # Meta builder + JSON-LD lengkap
│   ├── auth.php            # Sesi admin & customer + rate limit
│   ├── components.php      # Navbar, footer, kartu, pricing, FAQ, CTA
│   ├── icons.php           # 40+ ikon SVG inline (lucide)
│   └── helpers.php         # e(), money(), md(), csrf, slugify
│
├── 📂 pages/               # 20+ template (home, service, blog, ...)
│   └── _services.php       # Data 9 halaman layanan + FAQ
├── 📂 admin/               # CMS (router, 10 view, layout)
├── 📂 hosting-api/         # API PHP — 50 file, 40 tabel jw_*
├── 📂 content/seed/        # 15 JSON: konten awal + fallback
├── 📂 assets/              # CSS compiled · fonts · gambar · jw.js
├── 📂 storage/             # Upload + rate limit (di-protect .htaccess)
├── 🚀 deploy.sh + .cpanel.yml
└── 📖 CPANEL-AUTODEPLOY.md
```

## 🚀 Deploy

### Opsi 1 — cPanel Autodeploy (Direkomendasikan) ⚡
<div align="center">

**`git push` → GitHub → Webhook → cPanel pull → live. Seperti Vercel, di hosting Rp 30rb.**

</div>

```mermaid
sequenceDiagram
    participant D as Developer
    participant G as GitHub
    participant C as cPanel
    participant P as public_html
    D->>G: git push origin main
    G->>C: Webhook
    C->>C: git pull (auto)
    C->>P: .cpanel.yml → deploy.sh (copy, tanpa build!)
    Note over P: Website update ±10 detik
```

Panduan lengkap webhook + kredensial: **[CPANEL-AUTODEPLOY.md](./CPANEL-AUTODEPLOY.md)**

### Opsi 2 — Manual
Upload seluruh isi repo ke `public_html/` (File Manager / FTP / Git Version Control → Pull or Deploy). Selesai — **tidak ada build**.

### Setup Database (opsional tapi disarankan)
1. cPanel → **MySQL Databases** → buat database + user
2. Buat `config.local.php` (tidak ikut repo, aman dari deploy):
```php
<?php
return ['db' => ['mysql' => [
    'host' => 'localhost', 'name' => 'cpaneluser_juragan',
    'user' => 'cpaneluser_juragan', 'pass' => 'RAHASIA',
]], 'admin' => ['password' => 'PASSWORD_CMS_KAMU']];
```
3. Buka **`install.php`** sekali → tabel + seed + admin dibuat otomatis → **hapus file-nya**.

> 💡 **Tanpa database?** Website tetap 100% berfungsi dalam mode JSON seed — hanya CMS write & portal yang butuh DB.

## 🔌 API

Backend `hosting-api/` — kontrak URL tetap `/api/*` (rewrite .htaccess). 40 tabel `jw_*`, auth HMAC.

```http
GET  /api/posts?published=1     # artikel blog
GET  /api/packages?category=vps # paket & harga
POST /api/messages              # form kontak
POST /api/auth/login            # admin (HMAC token)
GET  /api/competitors           # data 16 provider
```

## 🔐 Keamanan

| Lapisan | Implementasi |
|---|---|
| **SQL Injection** | PDO prepared statements 100% (tanpa string concat) |
| **XSS** | `e()` = htmlspecialchars di setiap output; markdown di-strip dulu |
| **CSRF** | Token per-session, divalidasi semua POST |
| **Brute force** | Rate limit file-based 5 percobaan / 10 menit |
| **Password** | bcrypt (`password_hash`), legacy sha256 di-upgrade otomatis |
| **Session** | `httponly` + `SameSite=Lax` + regeneration saat login |
| **Upload** | Whitelist MIME, maks 5MB, eksekusi PHP dimatikan di folder upload |
| **Folder sensitif** | `includes/`, `content/`, `storage/`, `config*` diblokir .htaccess |

## 🧪 Testing

```bash
# Lint seluruh aplikasi (95 file PHP)
php -l index.php

# Server lokal
PHP_BIN=/path/php82 php -S 127.0.0.1:8099 tests/router-local.php

# Suite end-to-end (PHP_BIN opsional; default: php di PATH)
PHP_BIN=/path/php82 bash tests/e2e.sh   # 63 pengujian
```

<div align="center">

**63/63 PASS di PHP 8.2 & 8.3** — 31 halaman · JSON-LD · sitemap 45 URL · RSS · CMS login→modul · portal client · cart→checkout→invoice · API

</div>

## 📋 Catatan Perubahan (Changelog)

Setiap perubahan — sekecil apa pun — dicatat rapi di **[WORKLOG.md](WORKLOG.md)** menggunakan [Semantic Versioning](https://semver.org/lang/id/): **MAJOR.MINOR.PATCH**. Versi berjalan: **v1.5.0** (konstanta `\JW\JW_VERSION` di `includes/bootstrap.php`, tampil di footer publik & CMS).

## 🗺️ Roadmap

- [x] Migrasi total Next.js → **PHP 8.2 murni**
- [x] CMS admin 10 modul + keamanan berlapis
- [x] Portal client + checkout + invoice otomatis
- [x] SEO level enterprise + AI crawler
- [x] Autodeploy cPanel (webhook, tanpa build)
- [ ] AI endpoint PHP (`hosting-api/ai.php`) untuk AI Builder
- [ ] Payment gateway otomatis (Midtrans/QRIS)
- [ ] Multi-bahasa (id/en) via settings

---

<div align="center">

### 💬 Hubungi Kami

[![WhatsApp](https://img.shields.io/badge/WhatsApp-Konsultasi_Gratis-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/6281234567890)
[![Email](https://img.shields.io/badge/Email-juraganwebsite10%40gmail.com-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:juraganwebsite10@gmail.com)

**PT Digital Bisnis Manajemen (Digiman)** · Sejak 2007 · 🇮🇩

<img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=6,11,20&height=120&section=footer" width="100%" alt="footer"/>

</div>
