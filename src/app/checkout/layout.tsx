import type { ReactNode } from "react";
import type { Metadata } from "next";
import { SITE } from "@/lib/seo";

export const metadata: Metadata = {
  title: "Checkout Pesanan",
  description: "Selesaikan pesanan layanan JuraganWebsite Anda.",
  robots: { index: false, follow: false },
  alternates: { canonical: "/checkout" },
  openGraph: { url: `${SITE.url}/checkout`, siteName: SITE.name, type: "website" },
};

export default function CheckoutLayout({ children }: { children: ReactNode }) {
  return <>{children}</>;
}
