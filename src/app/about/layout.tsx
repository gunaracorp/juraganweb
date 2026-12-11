import type { ReactNode } from "react";
import { buildMetadata, breadcrumbJsonLd } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Tentang Kami — 18+ Tahun Pengalaman Membangun Website Indonesia",
  description:
    "JuraganWebsite adalah brand jasa digital milik PT Digital Bisnis Manajemen (Digiman), beroperasi sejak 2007. Kenali tim, sejarah, nilai, dan komitmen kami membangun ribuan website bisnis di seluruh Indonesia.",
  path: "/about",
  keywords: [
    "tentang juraganwebsite",
    "PT Digital Bisnis Manajemen",
    "Digiman",
    "jasa website sejak 2007",
  ],
});

export default function AboutLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={{
          "@context": "https://schema.org",
          "@type": "AboutPage",
          name: "Tentang JuraganWebsite",
          url: "https://juraganwebsite.web.id/about",
          description:
            "JuraganWebsite — brand jasa digital PT Digital Bisnis Manajemen (Digiman), beroperasi sejak 2007.",
          mainEntity: { "@id": "https://juraganwebsite.web.id/#organization" },
        }}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Tentang Kami", path: "/about" },
        ])}
      />
      {children}
    </>
  );
}
