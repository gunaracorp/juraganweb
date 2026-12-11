import type { ReactNode } from "react";
import { buildMetadata, breadcrumbJsonLd, SITE } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Blog & Artikel — Tips Website, SEO, Bisnis Digital & Tutorial",
  description:
    "Baca artikel terbaru JuraganWebsite: tips memilih jasa website, panduan SEO untuk pemula, strategi toko online vs marketplace, tutorial responsive design, dan insight bisnis digital Indonesia lainnya.",
  path: "/blog",
  keywords: [
    "blog juraganwebsite",
    "tips website",
    "panduan seo",
    "tutorial website",
    "artikel bisnis digital",
  ],
});

export default function BlogLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={{
          "@context": "https://schema.org",
          "@type": "Blog",
          name: "Blog JuraganWebsite",
          url: `${SITE.url}/blog`,
          description:
            "Tips website, SEO, bisnis digital, dan tutorial dari tim JuraganWebsite — 18+ tahun pengalaman membangun website Indonesia.",
          inLanguage: "id-ID",
          publisher: { "@id": `${SITE.url}/#organization` },
        }}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Blog", path: "/blog" },
        ])}
      />
      {children}
    </>
  );
}
