import type { ReactNode } from "react";
import { buildMetadata, breadcrumbJsonLd, SITE } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Kontak — Konsultasi Gratis via WhatsApp +62 812-3455-9556",
  description:
    "Hubungi JuraganWebsite untuk konsultasi gratis pembuatan website, hosting, dan digital marketing. WhatsApp +62 812-3455-9556, email juraganwebsite10@gmail.com. Tim siap membantu Senin–Jumat 09.00–17.00 WIB.",
  path: "/contact",
  keywords: [
    "kontak juraganwebsite",
    "konsultasi website gratis",
    "jasa website hubungi",
    "customer service juraganwebsite",
  ],
});

export default function ContactLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={{
          "@context": "https://schema.org",
          "@type": "ContactPage",
          name: "Kontak JuraganWebsite",
          url: `${SITE.url}/contact`,
          description: "Hubungi JuraganWebsite untuk konsultasi gratis pembuatan website, hosting, dan digital marketing.",
          mainEntity: { "@id": `${SITE.url}/#localbusiness` },
        }}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Kontak", path: "/contact" },
        ])}
      />
      {children}
    </>
  );
}
