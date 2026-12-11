import type { ReactNode } from "react";
import type { Metadata } from "next";
import { cache } from "react";
import {
  buildMetadata,
  breadcrumbJsonLd,
  PROVIDERS_FALLBACK,
  SITE,
} from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";
import { db } from "@/lib/db";

type Props = { params: Promise<{ slug: string }> };

// Static export: 16 halaman perbandingan provider dari seed (stabil, tanpa DB).
export async function generateStaticParams() {
  return PROVIDERS_FALLBACK.map((p) => ({ slug: p.slug }));
}

// Ambil data provider dari DB (fallback ke seed) — di-cache per request
const getProvider = cache(async (slug: string) => {
  try {
    const row = await db.competitor.findFirst({
      where: { slug },
      select: { slug: true, name: true },
    });
    if (row) return row;
  } catch {
    // DB tidak tersedia — fallback ke seed
  }
  return PROVIDERS_FALLBACK.find((p) => p.slug === slug) ?? null;
});

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const provider = await getProvider(decodeURIComponent(slug));
  if (!provider) {
    return buildMetadata({
      title: "Provider Tidak Ditemukan",
      description:
        "Halaman perbandingan provider tidak ditemukan. Lihat daftar 16 provider hosting & cloud pada halaman provider JuraganWebsite.",
      path: "/providers",
      noindex: true,
    });
  }
  return buildMetadata({
    title: `JuraganWebsite vs ${provider.name} — Perbandingan Harga & Fitur Hosting`,
    description: `Perbandingan lengkap layanan JuraganWebsite dengan ${provider.name}: harga paket, fitur hosting, performa, dukungan bahasa Indonesia, dan nilai yang Anda dapatkan. Temukan pilihan hosting & domain terbaik untuk bisnis Anda.`,
    path: `/providers/${provider.slug}`,
    keywords: [
      provider.name.toLowerCase(),
      "perbandingan hosting",
      "juraganwebsite vs",
      "hosting terbaik indonesia",
    ],
  });
}

export default async function ProviderLayout({
  children,
  params,
}: {
  children: ReactNode;
  params: Props["params"];
}) {
  const { slug } = await params;
  const provider = await getProvider(decodeURIComponent(slug));
  if (!provider) return <>{children}</>;

  return (
    <>
      <JsonLd
        data={{
          "@context": "https://schema.org",
          "@type": "WebPage",
          name: `JuraganWebsite vs ${provider.name}`,
          url: `${SITE.url}/providers/${provider.slug}`,
          description: `Perbandingan layanan hosting & domain JuraganWebsite dengan ${provider.name}.`,
          isPartOf: { "@id": `${SITE.url}/#website` },
          about: {
            "@type": "Organization",
            name: provider.name,
          },
        }}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Provider", path: "/providers" },
          { name: provider.name, path: `/providers/${provider.slug}` },
        ])}
      />
      {children}
    </>
  );
}
