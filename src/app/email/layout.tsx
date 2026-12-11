import type { ReactNode } from "react";
import { buildMetadata, serviceJsonLd, breadcrumbJsonLd } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Email Bisnis & Email Hosting Profesional dengan Domain Sendiri",
  description:
    "Email bisnis profesional dengan domain sendiri (nama@bisnisanda.com): unlimited storage, anti-spam & anti-virus, akses IMAP/POP3/webmail, kalender & kontak tersinkron. Tampil lebih kredibel di mata klien.",
  path: "/email",
  keywords: [
    "email bisnis",
    "email hosting",
    "email domain sendiri",
    "email perusahaan",
    "business email indonesia",
  ],
});

export default function EmailLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={serviceJsonLd({
          name: "Email Bisnis & Email Hosting Profesional",
          description:
            "Email bisnis dengan domain sendiri: unlimited storage, anti-spam & anti-virus, akses IMAP/POP3/webmail, kalender & kontak tersinkron.",
          path: "/email",
        })}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Email Bisnis", path: "/email" },
        ])}
      />
      {children}
    </>
  );
}
