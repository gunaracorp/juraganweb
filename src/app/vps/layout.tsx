import type { ReactNode } from "react";
import { buildMetadata, serviceJsonLd, breadcrumbJsonLd } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "VPS Indonesia KVM — Full Root Access, NVMe SSD, Mulai Rp 99.000/bulan",
  description:
    "VPS Indonesia KVM performa tinggi mulai Rp 99.000/bulan: full root access, NVMe SSD, hingga 8 vCPU & 16 GB RAM, bandwidth hingga 8 TB, snapshot gratis, pilihan OS Ubuntu/Debian/Alma. Cocok untuk developer & aplikasi production.",
  path: "/vps",
  keywords: [
    "vps indonesia",
    "vps murah",
    "vps kvm",
    "cloud vps",
    "vps nvme",
    "vps untuk developer",
    "sewa server indonesia",
  ],
});

export default function VpsLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={serviceJsonLd({
          name: "Jasa VPS Indonesia KVM — Full Root Access & NVMe SSD",
          description:
            "VPS KVM Indonesia mulai Rp 99.000/bulan dengan full root access, NVMe SSD, hingga 8 vCPU dan 16 GB RAM, snapshot gratis, pilihan OS Ubuntu/Debian/Alma.",
          path: "/vps",
          price: 99000,
          priceLabel: "Rp 99.000/bulan",
        })}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "VPS", path: "/vps" },
        ])}
      />
      {children}
    </>
  );
}
