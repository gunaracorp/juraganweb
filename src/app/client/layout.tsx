import type { ReactNode } from "react";
import type { Metadata } from "next";
import { SITE } from "@/lib/seo";

export const metadata: Metadata = {
  title: "Portal Pelanggan",
  description: "Portal pelanggan JuraganWebsite: kelola layanan, invoice, tiket, dan domain Anda.",
  robots: { index: false, follow: false },
  alternates: { canonical: "/client" },
  openGraph: { url: `${SITE.url}/client`, siteName: SITE.name, type: "website" },
};

export default function ClientLayout({ children }: { children: ReactNode }) {
  return <>{children}</>;
}
