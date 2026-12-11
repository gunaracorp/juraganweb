import type { Metadata } from "next";
import { Geist, Geist_Mono, Plus_Jakarta_Sans } from "next/font/google";
import "./globals.css";
import { Toaster } from "@/components/ui/toaster";
import { Toaster as SonnerToaster } from "@/components/ui/sonner";
import { ThemeProvider } from "@/components/theme-provider";
import { QueryProvider } from "@/components/site/query-provider";
import { JsonLd } from "@/components/seo/json-ld";
import {
  SITE,
  organizationJsonLd,
  websiteJsonLd,
  localBusinessJsonLd,
} from "@/lib/seo";

const geistSans = Geist({
  variable: "--font-geist-sans",
  subsets: ["latin"],
});

const geistMono = Geist_Mono({
  variable: "--font-geist-mono",
  subsets: ["latin"],
});

const jakarta = Plus_Jakarta_Sans({
  variable: "--font-jakarta",
  subsets: ["latin"],
  weight: ["400", "500", "600", "700", "800"],
});

// Verification codes diisi via env (opsional):
//   GOOGLE_SITE_VERIFICATION, BING_SITE_VERIFICATION, YANDEX_VERIFICATION
const verification: Metadata["verification"] = {
  ...(process.env.GOOGLE_SITE_VERIFICATION
    ? { google: process.env.GOOGLE_SITE_VERIFICATION }
    : {}),
  ...(process.env.BING_SITE_VERIFICATION
    ? { other: { "msvalidate.01": process.env.BING_SITE_VERIFICATION } }
    : {}),
  ...(process.env.YANDEX_VERIFICATION
    ? { yandex: process.env.YANDEX_VERIFICATION }
    : {}),
};

export const metadata: Metadata = {
  metadataBase: new URL(SITE.url),
  title: {
    default:
      "JuraganWebsite - Jasa Pembuatan Website Profesional Indonesia Sejak 2007",
    template: "%s | JuraganWebsite",
  },
  description: SITE.description,
  keywords: [
    "pembuatan website",
    "jasa website",
    "website murah",
    "toko online",
    "hosting indonesia",
    "JuraganWebsite",
    "PT Digital Bisnis Manajemen",
    "Digiman",
    "jasa pembuatan website profesional",
    "website company profile",
    "jasa toko online",
    "aplikasi web custom",
    "hosting murah indonesia",
    "registrasi domain",
    "digital marketing indonesia",
  ],
  authors: [{ name: "PT Digital Bisnis Manajemen" }],
  creator: SITE.legalName,
  publisher: SITE.legalName,
  category: "technology",
  applicationName: SITE.name,
  formatDetection: {
    telephone: true,
    email: true,
  },
  alternates: {
    canonical: "/",
    languages: {
      "id-ID": "/",
      "x-default": "/",
    },
    types: {
      "application/rss+xml": "/rss.xml",
    },
  },
  icons: {
    icon: [{ url: "/logo.svg", type: "image/svg+xml" }],
    apple: [{ url: "/logo.svg" }],
  },
  manifest: "/manifest.webmanifest",
  verification,
  openGraph: {
    title: "JuraganWebsite - Jasa Pembuatan Website Profesional Sejak 2007",
    description: SITE.description,
    url: SITE.url,
    siteName: SITE.name,
    type: "website",
    locale: "id_ID",
    alternateLocale: ["en_US"],
  },
  twitter: {
    card: "summary_large_image",
    title: "JuraganWebsite - Jasa Pembuatan Website Profesional Sejak 2007",
    description: SITE.description,
  },
  robots: {
    index: true,
    follow: true,
    nocache: false,
    googleBot: {
      index: true,
      follow: true,
      "max-image-preview": "large",
      "max-snippet": -1,
      "max-video-preview": -1,
    },
  },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="id" suppressHydrationWarning>
      <body
        className={`${geistSans.variable} ${geistMono.variable} ${jakarta.variable} font-jakarta antialiased bg-background text-foreground`}
      >
        <ThemeProvider
          attribute="class"
          defaultTheme="light"
          enableSystem
          disableTransitionOnChange={false}
        >
          <QueryProvider>
            {/* Structured data global: Organization + WebSite + ProfessionalService */}
            <JsonLd data={organizationJsonLd()} />
            <JsonLd data={websiteJsonLd()} />
            <JsonLd data={localBusinessJsonLd()} />
            {children}
            <Toaster />
            <SonnerToaster position="top-right" richColors closeButton />
          </QueryProvider>
        </ThemeProvider>
      </body>
    </html>
  );
}
