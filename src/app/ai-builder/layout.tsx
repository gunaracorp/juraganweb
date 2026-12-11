import type { ReactNode } from "react";
import { buildMetadata, serviceJsonLd, breadcrumbJsonLd } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "AI Website Builder — Buat Website Instan dengan AI",
  description:
    "AI website builder JuraganWebsite: cukup deskripsikan bisnis Anda, AI membangun website lengkap secara instan — desain, konten, dan struktur SEO otomatis. Ubah, sesuaikan, dan publikasikan dalam hitungan menit.",
  path: "/ai-builder",
  keywords: [
    "ai website builder",
    "buat website dengan ai",
    "ai builder indonesia",
    "website otomatis ai",
    "generator website ai",
  ],
});

export default function AiBuilderLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={serviceJsonLd({
          name: "AI Website Builder — Buat Website Instan dengan AI",
          description:
            "Deskripsikan bisnis Anda, AI membangun website lengkap secara instan dengan desain, konten, dan struktur SEO otomatis.",
          path: "/ai-builder",
        })}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "AI Website Builder", path: "/ai-builder" },
        ])}
      />
      {children}
    </>
  );
}
