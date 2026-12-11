import type { ReactNode } from "react";
import { buildMetadata, serviceJsonLd, breadcrumbJsonLd } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "SSL Certificate — Gratis Let's Encrypt hingga Wildcard & EV",
  description:
    "Sertifikat SSL untuk website Anda: Let's Encrypt gratis, SSL domain, wildcard, dan Extended Validation (EV). Aktivasi cepat, padat auto-renewal, keamanan data terenkripsi untuk toko online dan bisnis Anda.",
  path: "/ssl",
  keywords: [
    "ssl murah",
    "ssl gratis",
    "let's encrypt",
    "ssl wildcard",
    "sertifikat ssl",
    "https website",
  ],
});

export default function SslLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={serviceJsonLd({
          name: "Sertifikat SSL — Let's Encrypt, Domain Validation, Wildcard & EV",
          description:
            "Sertifikat SSL lengkap: gratis Let's Encrypt, SSL domain, wildcard, dan Extended Validation dengan aktivasi cepat dan auto-renewal.",
          path: "/ssl",
        })}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "SSL", path: "/ssl" },
        ])}
      />
      {children}
    </>
  );
}
