import type { ReactNode } from "react";
import { buildMetadata, serviceJsonLd, breadcrumbJsonLd } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Registrasi Domain Murah — .com, .id, .web.id & Semua TLD Populer",
  description:
    "Registrasi domain murah untuk semua ekstensi populer: .com, .id, .web.id, .net, .org, dan puluhan TLD lain. Cek ketersediaan domain instan, WHOIS privacy, manajemen DNS mudah, dan transfer domain tanpa ribet.",
  path: "/domain",
  keywords: [
    "domain murah",
    "beli domain",
    "registrasi domain",
    "domain .id",
    "domain .web.id",
    "cek domain",
    "transfer domain",
  ],
});

export default function DomainLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={serviceJsonLd({
          name: "Registrasi Domain Murah — Semua TLD Populer",
          description:
            "Registrasi domain .com, .id, .web.id, dan puluhan TLD lain dengan cek ketersediaan instan, WHOIS privacy, dan manajemen DNS mudah.",
          path: "/domain",
        })}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Domain", path: "/domain" },
        ])}
      />
      {children}
    </>
  );
}
