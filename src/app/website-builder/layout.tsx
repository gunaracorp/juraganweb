import type { ReactNode } from "react";
import { buildMetadata, serviceJsonLd, breadcrumbJsonLd } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Website Builder Online — Buat Website Sendiri Tanpa Coding",
  description:
    "Website builder drag-and-drop untuk membuat website sendiri tanpa coding: ratusan template siap pakai, mobile responsive, SEO friendly, hosting & SSL terintegrasi. Buat landing page, company profile, hingga toko online dalam hitungan menit.",
  path: "/website-builder",
  keywords: [
    "website builder",
    "buat website sendiri",
    "bikin website gratis",
    "website builder indonesia",
    "buat website tanpa coding",
    "landing page builder",
  ],
});

export default function WebsiteBuilderLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={serviceJsonLd({
          name: "Website Builder Online — Buat Website Tanpa Coding",
          description:
            "Website builder drag-and-drop dengan ratusan template, mobile responsive, SEO friendly, hosting & SSL terintegrasi.",
          path: "/website-builder",
        })}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Website Builder", path: "/website-builder" },
        ])}
      />
      {children}
    </>
  );
}
