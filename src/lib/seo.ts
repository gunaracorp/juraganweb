// ============================================================
// JuraganWebsite — Central SEO Configuration (single source of truth)
// Digunakan oleh: layout.tsx, sitemap.ts, robots.ts, manifest.ts,
// per-route layouts (metadata + JSON-LD), rss.xml, llms.txt
// ============================================================

import type { Metadata } from "next";

// ---------- Site identity (data nyata perusahaan) ----------
export const SITE = {
  name: "JuraganWebsite",
  legalName: "PT Digital Bisnis Manajemen (Digiman)",
  shortName: "JW",
  url: "https://juraganwebsite.web.id",
  founded: "2007",
  description:
    "JuraganWebsite by PT Digital Bisnis Manajemen (Digiman). Jasa pembuatan website company profile, toko online, aplikasi web, hosting, domain, VPS, cloud, SSL, dan digital marketing sejak 2007.",
  locale: "id_ID",
  alternateLocale: ["en_US"],
  email: "juraganwebsite10@gmail.com",
  phone: "+6281234559556",
  phoneDisplay: "+62 812-3455-9556",
  whatsapp: "6281234559556",
  address: {
    country: "Indonesia",
    country_code: "ID",
  },
  sameAs: [
    "https://twitter.com/juraganwebsite",
    "https://www.facebook.com/juraganwebsite",
    "https://www.instagram.com/juraganwebsite",
    "https://www.linkedin.com/company/juraganwebsite",
    "https://github.com/gunaracorp/juraganweb",
  ],
  logo: "/logo.svg",
} as const;

// ---------- Metadata builder terpusat ----------
export type SeoPageInput = {
  title: string;
  description: string;
  path: string; // "/hosting" (tanpa trailing slash)
  keywords?: string[];
  ogType?: "website" | "article" | "profile";
  noindex?: boolean;
};

export function buildMetadata(input: SeoPageInput): Metadata {
  const url = `${SITE.url}${input.path === "/" ? "" : input.path}`;
  return {
    title: input.title,
    description: input.description,
    keywords: input.keywords,
    alternates: {
      canonical: input.path,
    },
    openGraph: {
      title: `${input.title} | ${SITE.name}`,
      description: input.description,
      url,
      siteName: SITE.name,
      type: input.ogType ?? "website",
      locale: SITE.locale,
    },
    twitter: {
      card: "summary_large_image",
      title: input.title,
      description: input.description,
    },
    robots: input.noindex
      ? { index: false, follow: false }
      : {
          index: true,
          follow: true,
          googleBot: {
            "max-image-preview": "large",
            "max-snippet": -1,
            "max-video-preview": -1,
          },
        },
  };
}

// ---------- JSON-LD builders (schema.org) ----------
type JsonLdObject = Record<string, unknown>;

export function organizationJsonLd(): JsonLdObject {
  return {
    "@context": "https://schema.org",
    "@type": "Organization",
    "@id": `${SITE.url}/#organization`,
    name: SITE.name,
    legalName: SITE.legalName,
    url: SITE.url,
    logo: `${SITE.url}${SITE.logo}`,
    foundingDate: SITE.founded,
    description: SITE.description,
    email: SITE.email,
    telephone: SITE.phone,
    address: {
      "@type": "PostalAddress",
      addressCountry: SITE.address.country_code,
    },
    sameAs: [...SITE.sameAs],
    contactPoint: {
      "@type": "ContactPoint",
      telephone: SITE.phone,
      contactType: "customer service",
      email: SITE.email,
      availableLanguage: ["Indonesian", "English"],
    },
  };
}

export function websiteJsonLd(): JsonLdObject {
  return {
    "@context": "https://schema.org",
    "@type": "WebSite",
    "@id": `${SITE.url}/#website`,
    url: SITE.url,
    name: SITE.name,
    description: SITE.description,
    inLanguage: "id-ID",
    publisher: { "@id": `${SITE.url}/#organization` },
    potentialAction: {
      "@type": "SearchAction",
      target: {
        "@type": "EntryPoint",
        urlTemplate: `${SITE.url}/blog?q={search_term_string}`,
      },
      "query-input": "required name=search_term_string",
    },
  };
}

export function localBusinessJsonLd(): JsonLdObject {
  return {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "@id": `${SITE.url}/#localbusiness`,
    name: SITE.name,
    legalName: SITE.legalName,
    url: SITE.url,
    image: `${SITE.url}${SITE.logo}`,
    email: SITE.email,
    telephone: SITE.phone,
    foundingDate: SITE.founded,
    priceRange: "Rp 350.000 - Rp 5.000.000",
    address: {
      "@type": "PostalAddress",
      addressCountry: SITE.address.country_code,
    },
    areaServed: {
      "@type": "Country",
      name: "Indonesia",
    },
    openingHoursSpecification: {
      "@type": "OpeningHoursSpecification",
      dayOfWeek: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
      opens: "09:00",
      closes: "17:00",
    },
  };
}

export function breadcrumbJsonLd(
  items: { name: string; path: string }[]
): JsonLdObject {
  return {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: items.map((item, i) => ({
      "@type": "ListItem",
      position: i + 1,
      name: item.name,
      item: `${SITE.url}${item.path === "/" ? "" : item.path}`,
    })),
  };
}

export function faqJsonLd(faqs: { question: string; answer: string }[]): JsonLdObject {
  return {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    mainEntity: faqs.map((f) => ({
      "@type": "Question",
      name: f.question,
      acceptedAnswer: { "@type": "Answer", text: f.answer },
    })),
  };
}

export function serviceJsonLd(
  service: { name: string; description: string; path: string; price?: number; priceLabel?: string }
): JsonLdObject {
  const offers =
    service.price != null
      ? {
          "@type": "Offer",
          price: service.price,
          priceCurrency: "IDR",
          description: service.priceLabel,
        }
      : undefined;
  return {
    "@context": "https://schema.org",
    "@type": "Service",
    name: service.name,
    description: service.description,
    url: `${SITE.url}${service.path}`,
    provider: { "@id": `${SITE.url}/#organization` },
    areaServed: { "@type": "Country", name: "Indonesia" },
    ...(offers ? { offers } : {}),
  };
}

export function articleJsonLd(article: {
  slug: string;
  title: string;
  description: string;
  author: string;
  datePublished?: string;
  dateModified?: string;
  section?: string;
  basePath: string;
}): JsonLdObject {
  const url = `${SITE.url}${article.basePath}/${article.slug}`;
  return {
    "@context": "https://schema.org",
    "@type": "Article",
    headline: article.title,
    description: article.description,
    url,
    mainEntityOfPage: { "@type": "WebPage", "@id": url },
    author: { "@type": "Person", name: article.author },
    publisher: { "@id": `${SITE.url}/#organization` },
    inLanguage: "id-ID",
    ...(article.section ? { articleSection: article.section } : {}),
    ...(article.datePublished
      ? { datePublished: article.datePublished, dateModified: article.dateModified ?? article.datePublished }
      : {}),
  };
}

// ---------- Layanan utama (dari seed.ts — data nyata produk) ----------
export const SERVICES = [
  {
    slug: "website-company-profile",
    name: "Jasa Pembuatan Website Company Profile",
    description:
      "Website profesional untuk menampilkan profil perusahaan, layanan, dan portofolio bisnis Anda secara online.",
    price: 1500000,
    priceLabel: "Rp 1.500.000",
  },
  {
    slug: "toko-online",
    name: "Jasa Pembuatan Toko Online / E-Commerce",
    description:
      "Jual produk online dengan sistem keranjang, pembayaran, dan manajemen produk yang mudah.",
    price: 3500000,
    priceLabel: "Rp 3.500.000",
  },
  {
    slug: "aplikasi-web",
    name: "Jasa Pembuatan Aplikasi Web Custom",
    description:
      "Aplikasi web sesuai kebutuhan bisnis: sistem informasi, dashboard, manajemen, dan lainnya.",
    price: 5000000,
    priceLabel: "Rp 5.000.000",
  },
  {
    slug: "hosting-domain",
    name: "Hosting & Domain Indonesia",
    description: "Hosting cepat andal dan registrasi domain murah untuk website Anda.",
    price: 99000,
    priceLabel: "Rp 99.000/bulan",
  },
  {
    slug: "seo-marketing",
    name: "Jasa SEO & Digital Marketing",
    description:
      "Optimasi mesin pencari dan kampanye digital marketing untuk meningkatkan traffic dan penjualan.",
    price: 1000000,
    priceLabel: "Rp 1.000.000/bulan",
  },
  {
    slug: "maintenance",
    name: "Jasa Maintenance & Support Website",
    description:
      "Pemeliharaan website berkala, update konten, backup, dan dukungan teknis 24/7.",
    price: 350000,
    priceLabel: "Rp 350.000/bulan",
  },
] as const;

// ---------- FAQ (jawaban memakai harga/layanan nyata dari data produk) ----------
export const FAQS = [
  {
    question: "Berapa harga jasa pembuatan website di JuraganWebsite?",
    answer:
      "Harga mulai dari Rp 1.500.000 untuk website company profile, Rp 3.500.000 untuk toko online / e-commerce, dan Rp 5.000.000 untuk aplikasi web custom. Sudah termasuk desain custom, mobile responsive, SEO friendly, gratis domain .web.id 1 tahun, dan hosting gratis 6 bulan untuk paket company profile.",
  },
  {
    question: "Apakah JuraganWebsite menyediakan hosting dan domain?",
    answer:
      "Ya. JuraganWebsite menyediakan hosting mulai Rp 99.000/bulan dengan SSD storage, SSL gratis, email bisnis, cPanel lengkap, backup harian, dan uptime 99,9%, serta registrasi domain murah untuk TLD lokal dan internasional.",
  },
  {
    question: "Sudah berapa lama JuraganWebsite beroperasi?",
    answer:
      "JuraganWebsite beroperasi sejak 2007 (lebih dari 18 tahun) dan dikelola oleh PT Digital Bisnis Manajemen (Digiman), melayani pembuatan website company profile, toko online, aplikasi web, hosting, dan digital marketing di seluruh Indonesia.",
  },
  {
    question: "Apakah website yang dibuat SEO friendly?",
    answer:
      "Ya. Setiap website dibangun dengan struktur SEO friendly: metadata lengkap, structured data schema.org, kecepatan loading optimal, mobile responsive, dan dapat dilanjutkan dengan layanan SEO & digital marketing bulanan mulai Rp 1.000.000/bulan (audit SEO, keyword research, on-page optimization, Google Ads, Meta ads).",
  },
  {
    question: "Apakah ada maintenance setelah website selesai dibuat?",
    answer:
      "Ya, tersedia paket maintenance mulai Rp 350.000/bulan yang mencakup update konten, backup berkala, security monitoring, performance tuning, dan dukungan WhatsApp.",
  },
] as const;

// ---------- Fallback konten (dari prisma/seed.ts — dipakai saat DB tidak tersedia, mis. static export) ----------
export type SeedArticle = {
  slug: string;
  title: string;
  description: string;
  author: string;
  category: string;
};

export const BLOG_POSTS_FALLBACK: SeedArticle[] = [
  {
    slug: "5-alasan-website-untuk-bisnis-2025",
    title: "5 Alasan Website Untuk Bisnis 2025",
    description:
      "Alasan pentingnya memiliki website profesional untuk bisnis di tahun 2025 dan bagaimana website membantu pertumbuhan usaha.",
    author: "Tim JuraganWebsite",
    category: "Bisnis Digital",
  },
  {
    slug: "tips-memilih-jasa-pembuatan-website",
    title: "7 Tips Memilih Jasa Pembuatan Website",
    description:
      "7 tips dari tim JuraganWebsite berdasarkan pengalaman 17+ tahun: cek portfolio, testimoni, transparansi harga, dan garansi layanan.",
    author: "Tim JuraganWebsite",
    category: "Tips",
  },
  {
    slug: "panduan-seo-untuk-pemula",
    title: "Panduan SEO Untuk Pemula",
    description:
      "Panduan lengkap SEO dasar untuk pemula: keyword research, on-page optimization, dan strategi meningkatkan peringkat di Google.",
    author: "Tim JuraganWebsite",
    category: "SEO",
  },
  {
    slug: "toko-online-vs-marketplace",
    title: "Toko Online vs Marketplace: Mana yang Lebih Menguntungkan?",
    description:
      "Perbandingan lengkap antara membangun toko online sendiri versus menjual di marketplace untuk bisnis Anda.",
    author: "Tim JuraganWebsite",
    category: "E-Commerce",
  },
  {
    slug: "tutorial-responsive-design",
    title: "Tutorial Responsive Design untuk Pemula",
    description:
      "Tutorial dasar responsive design agar website tampil sempurna di semua perangkat, dari mobile hingga desktop.",
    author: "Tim JuraganWebsite",
    category: "Tutorial",
  },
];

export const KNOWLEDGE_FALLBACK: SeedArticle[] = [
  {
    slug: "cara-daftar-hosting",
    title: "Cara Daftar Hosting di JuraganWebsite",
    description: "Panduan mendaftar hosting dari awal hingga aktif.",
    author: "Tim JuraganWebsite",
    category: "Hosting",
  },
  {
    slug: "cara-point-domain",
    title: "Cara Point Domain ke Hosting",
    description: "Setting DNS agar domain mengarah ke hosting Anda.",
    author: "Tim JuraganWebsite",
    category: "Domain",
  },
  {
    slug: "install-wordpress-cpanel",
    title: "Cara Install WordPress via cPanel",
    description: "Install WordPress cepat lewat cPanel Softaculous.",
    author: "Tim JuraganWebsite",
    category: "WordPress",
  },
  {
    slug: "backup-restore-website",
    title: "Cara Backup & Restore Website",
    description: "Melindungi website dengan backup berkala.",
    author: "Tim JuraganWebsite",
    category: "Security",
  },
  {
    slug: "setup-ssl-gratis",
    title: "Cara Aktivasi SSL Gratis Let's Encrypt",
    description: "Aktivasi SSL gratis untuk domain Anda.",
    author: "Tim JuraganWebsite",
    category: "Security",
  },
  {
    slug: "optimize-wordpress-speed",
    title: "Tips Optimasi Kecepatan WordPress",
    description: "Cara membuat WordPress loading lebih cepat.",
    author: "Tim JuraganWebsite",
    category: "Performance",
  },
];

// 16 kompetitor/provider (dari seed.ts) — untuk sitemap & metadata /providers/[slug]
export const PROVIDERS_FALLBACK: { slug: string; name: string }[] = [
  { slug: "amazon-aws", name: "Amazon Web Services (AWS)" },
  { slug: "godaddy", name: "GoDaddy" },
  { slug: "hostinger", name: "Hostinger" },
  { slug: "shopify", name: "Shopify" },
  { slug: "bluehost", name: "Bluehost" },
  { slug: "siteground", name: "SiteGround" },
  { slug: "ovhcloud", name: "OVHcloud" },
  { slug: "cloudflare-registrar", name: "Cloudflare Registrar" },
  { slug: "namecheap", name: "Namecheap" },
  { slug: "dreamhost", name: "DreamHost" },
  { slug: "idcloudhost", name: "IDCloudHost" },
  { slug: "niagahoster", name: "Niagahoster" },
  { slug: "rumahweb", name: "Rumahweb" },
  { slug: "exabytes-id", name: "Exabytes Indonesia" },
  { slug: "idwebhost", name: "IDwebhost" },
  { slug: "domainesia", name: "DomaiNesia" },
];

// ---------- Data fetching resilient (DB dulu, fallback ke seed) ----------
// Menggunakan React cache() agar generateMetadata + layout render tidak fetch dua kali.
import { cache } from "react";
import { db } from "@/lib/db";

type PostRow = {
  slug: string;
  titleId: string;
  excerptId: string;
  author: string;
  category: string;
  createdAt?: Date;
  updatedAt?: Date;
};

export const getPostBySlug = cache(async (slug: string): Promise<PostRow | null> => {
  try {
    const post = await db.post.findFirst({
      where: { slug, published: true },
      select: {
        slug: true,
        titleId: true,
        excerptId: true,
        author: true,
        category: true,
        createdAt: true,
        updatedAt: true,
      },
    });
    if (post) return post;
  } catch {
    // DB tidak tersedia (mis. static export) — jatuh ke fallback seed
  }
  const fb = BLOG_POSTS_FALLBACK.find((p) => p.slug === slug);
  return fb
    ? { slug: fb.slug, titleId: fb.title, excerptId: fb.description, author: fb.author, category: fb.category }
    : null;
});

export const getKnowledgeBySlug = cache(async (slug: string): Promise<PostRow | null> => {
  try {
    const kb = await db.knowledgeArticle.findFirst({
      where: { slug, published: true },
      select: {
        slug: true,
        titleId: true,
        excerptId: true,
        author: true,
        category: true,
        createdAt: true,
        updatedAt: true,
      },
    });
    if (kb) return kb;
  } catch {
    // fallback ke seed
  }
  const fb = KNOWLEDGE_FALLBACK.find((p) => p.slug === slug);
  return fb
    ? { slug: fb.slug, titleId: fb.title, excerptId: fb.description, author: fb.author, category: fb.category }
    : null;
});

export const getAllPosts = cache(async (): Promise<PostRow[]> => {
  try {
    const posts = await db.post.findMany({
      where: { published: true },
      select: { slug: true, titleId: true, excerptId: true, author: true, category: true, createdAt: true, updatedAt: true },
      orderBy: { createdAt: "desc" },
    });
    if (posts.length > 0) return posts;
  } catch {
    // fallback ke seed
  }
  return BLOG_POSTS_FALLBACK.map((p) => ({
    slug: p.slug,
    titleId: p.title,
    excerptId: p.description,
    author: p.author,
    category: p.category,
  }));
});

export const getAllKnowledge = cache(async (): Promise<PostRow[]> => {
  try {
    const kbs = await db.knowledgeArticle.findMany({
      where: { published: true },
      select: { slug: true, titleId: true, excerptId: true, author: true, category: true, createdAt: true, updatedAt: true },
      orderBy: { createdAt: "desc" },
    });
    if (kbs.length > 0) return kbs;
  } catch {
    // fallback ke seed
  }
  return KNOWLEDGE_FALLBACK.map((p) => ({
    slug: p.slug,
    titleId: p.title,
    excerptId: p.description,
    author: p.author,
    category: p.category,
  }));
});
