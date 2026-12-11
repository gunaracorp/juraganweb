import type { ReactNode } from "react";
import { buildMetadata, breadcrumbJsonLd, SITE } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Portfolio — Contoh Website & Aplikasi yang Telah Dibuat",
  description:
    "Lihat portfolio JuraganWebsite: contoh website company profile, toko online, aplikasi web custom, dan landing page yang telah kami bangun untuk klien dari berbagai industri di Indonesia.",
  path: "/portfolio",
  keywords: [
    "portfolio website",
    "contoh website perusahaan",
    "contoh toko online",
    "hasil jasa pembuatan website",
  ],
});

export default function PortfolioLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={{
          "@context": "https://schema.org",
          "@type": "CollectionPage",
          name: "Portfolio JuraganWebsite",
          url: `${SITE.url}/portfolio`,
          description:
            "Contoh website company profile, toko online, aplikasi web custom, dan landing page buatan JuraganWebsite.",
          isPartOf: { "@id": `${SITE.url}/#website` },
        }}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Portfolio", path: "/portfolio" },
        ])}
      />
      {children}
    </>
  );
}
