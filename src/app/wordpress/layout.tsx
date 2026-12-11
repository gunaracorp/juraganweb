import type { ReactNode } from "react";
import { buildMetadata, serviceJsonLd, breadcrumbJsonLd } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "WordPress Hosting Cepat — LiteSpeed Cache, Mulai Rp 29.900/bulan",
  description:
    "WordPress hosting dioptimasi mulai Rp 29.900/bulan: LiteSpeed web server, LSCache, install WordPress 1-klik via Softaculous, auto-update, backup harian, SSL gratis, dan staging environment. Bisnis jasa install & optimasi WordPress juga tersedia.",
  path: "/wordpress",
  keywords: [
    "wordpress hosting",
    "hosting wordpress indonesia",
    "jasa install wordpress",
    "wordpress murah",
    "jasa wordpress",
    "optimasi wordpress",
  ],
});

export default function WordpressLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={serviceJsonLd({
          name: "WordPress Hosting Dioptimasi — LiteSpeed & LSCache",
          description:
            "WordPress hosting mulai Rp 29.900/bulan dengan LiteSpeed server, install 1-klik, auto-update, backup harian, SSL gratis, dan staging.",
          path: "/wordpress",
          price: 29900,
          priceLabel: "Rp 29.900/bulan",
        })}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "WordPress Hosting", path: "/wordpress" },
        ])}
      />
      {children}
    </>
  );
}
