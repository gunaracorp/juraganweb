import type { ReactNode } from "react";
import type { Metadata } from "next";
import { SITE } from "@/lib/seo";

export const metadata: Metadata = {
  title: "Masuk ke Akun Anda",
  description: "Login ke akun JuraganWebsite Anda.",
  robots: { index: false, follow: false },
  alternates: { canonical: "/login" },
  openGraph: { url: `${SITE.url}/login`, siteName: SITE.name, type: "website" },
};

export default function LoginLayout({ children }: { children: ReactNode }) {
  return <>{children}</>;
}
