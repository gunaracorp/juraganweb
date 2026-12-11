import type { ReactNode } from "react";
import { buildMetadata, serviceJsonLd, breadcrumbJsonLd, SITE } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Hosting Indonesia Cepat — SSD/NVMe, SSL Gratis, Mulai Rp 14.900/bulan",
  description:
    "Hosting Indonesia murah & cepat mulai Rp 14.900/bulan: SSD/NVMe storage, SSL gratis, cPanel, email bisnis unlimited, backup harian, LiteSpeed cache, uptime 99,9%. Hosting Single, Premium, dan Business dari JuraganWebsite.",
  path: "/hosting",
  keywords: [
    "hosting indonesia",
    "hosting murah",
    "hosting cepat",
    "hosting cpanel",
    "hosting ssd",
    "hosting website",
    "web hosting indonesia",
  ],
});

export default function HostingLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={serviceJsonLd({
          name: "Jasa Hosting Indonesia — SSD/NVMe, SSL Gratis, cPanel",
          description:
            "Hosting Indonesia mulai Rp 14.900/bulan dengan SSD/NVMe storage, SSL gratis, cPanel lengkap, email bisnis unlimited, backup harian, LiteSpeed cache, dan uptime 99,9%.",
          path: "/hosting",
          price: 14900,
          priceLabel: "Rp 14.900/bulan",
        })}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Hosting", path: "/hosting" },
        ])}
      />
      {children}
    </>
  );
}
