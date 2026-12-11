import type { ReactNode } from "react";
import { buildMetadata, serviceJsonLd, breadcrumbJsonLd } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Cloud Hosting Indonesia Terkelola — Auto-Scaling, SLA 99,99%, Mulai Rp 149.000/bulan",
  description:
    "Cloud hosting terkelola mulai Rp 149.000/bulan dengan auto-scaling, high availability, SLA uptime 99,99%, NVMe storage, daily backup, dan priority support. Solusi cloud untuk bisnis dengan traffic tinggi.",
  path: "/cloud",
  keywords: [
    "cloud hosting indonesia",
    "cloud vps",
    "hosting auto scaling",
    "cloud murah",
    "managed cloud hosting",
  ],
});

export default function CloudLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={serviceJsonLd({
          name: "Cloud Hosting Indonesia Terkelola — Auto-Scaling & SLA 99,99%",
          description:
            "Cloud hosting terkelola mulai Rp 149.000/bulan dengan auto-scaling, high availability, SLA uptime 99,99%, NVMe storage, dan daily backup.",
          path: "/cloud",
          price: 149000,
          priceLabel: "Rp 149.000/bulan",
        })}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Cloud Hosting", path: "/cloud" },
        ])}
      />
      {children}
    </>
  );
}
