import type { ReactNode } from "react";
import { buildMetadata, FAQS, SERVICES, breadcrumbJsonLd, SITE } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Daftar Harga — Jasa Website, Hosting, VPS & Digital Marketing 2026",
  description:
    "Daftar harga lengkap JuraganWebsite: website company profile Rp 1,5 juta, toko online Rp 3,5 juta, aplikasi web Rp 5 juta, hosting mulai Rp 14.900/bulan, VPS mulai Rp 99.000/bulan, SEO & digital marketing mulai Rp 1 juta/bulan. Transparan tanpa biaya tersembunyi.",
  path: "/pricing",
  keywords: [
    "harga pembuatan website",
    "harga jasa website",
    "harga hosting",
    "harga vps",
    "harga toko online",
    "daftar harga juraganwebsite",
  ],
});

// OfferCatalog: seluruh layanan + harga (dari data produk nyata)
function offerCatalogJsonLd(): Record<string, unknown> {
  return {
    "@context": "https://schema.org",
    "@type": "OfferCatalog",
    name: "Layanan & Harga JuraganWebsite",
    url: `${SITE.url}/pricing`,
    itemListElement: SERVICES.map((s) => ({
      "@type": "Offer",
      itemOffered: {
        "@type": "Service",
        name: s.name,
        description: s.description,
      },
      price: s.price,
      priceCurrency: "IDR",
      priceSpecification: {
        "@type": "UnitPriceSpecification",
        price: s.price,
        priceCurrency: "IDR",
        valueAddedTaxIncluded: true,
      },
    })),
  };
}

// FAQPage — dipasangkan dengan konten FAQ di halaman harga
function faqPageJsonLd(): Record<string, unknown> {
  return {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    mainEntity: FAQS.map((f) => ({
      "@type": "Question",
      name: f.question,
      acceptedAnswer: { "@type": "Answer", text: f.answer },
    })),
  };
}

export default function PricingLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd data={offerCatalogJsonLd()} />
      <JsonLd data={faqPageJsonLd()} />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Harga", path: "/pricing" },
        ])}
      />
      {children}
    </>
  );
}
