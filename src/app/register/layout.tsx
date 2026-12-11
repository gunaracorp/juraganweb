import type { ReactNode } from "react";
import type { Metadata } from "next";
import { SITE } from "@/lib/seo";

export const metadata: Metadata = {
  title: "Daftar Akun Baru",
  description: "Registrasi akun pelanggan JuraganWebsite.",
  robots: { index: false, follow: false },
  alternates: { canonical: "/register" },
  openGraph: { url: `${SITE.url}/register`, siteName: SITE.name, type: "website" },
};

export default function RegisterLayout({ children }: { children: ReactNode }) {
  return <>{children}</>;
}
