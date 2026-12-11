import type { ReactNode } from "react";
import type { Metadata } from "next";
import { SITE } from "@/lib/seo";

export const metadata: Metadata = {
  title: "Keranjang Belanja",
  description: "Keranjang belanja layanan JuraganWebsite.",
  robots: { index: false, follow: false },
  alternates: { canonical: "/cart" },
  openGraph: { url: `${SITE.url}/cart`, siteName: SITE.name, type: "website" },
};

export default function CartLayout({ children }: { children: ReactNode }) {
  return <>{children}</>;
}
