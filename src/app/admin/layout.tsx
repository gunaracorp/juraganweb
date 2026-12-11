import type { ReactNode } from "react";
import type { Metadata } from "next";
import { SITE } from "@/lib/seo";

export const metadata: Metadata = {
  title: "Panel Admin",
  description: "Panel administrasi JuraganWebsite.",
  robots: { index: false, follow: false },
  alternates: { canonical: "/admin" },
  openGraph: { url: `${SITE.url}/admin`, siteName: SITE.name, type: "website" },
};

export default function AdminLayout({ children }: { children: ReactNode }) {
  return <>{children}</>;
}
