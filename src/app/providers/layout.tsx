import type { ReactNode } from "react";
import { buildMetadata, breadcrumbJsonLd, SITE, PROVIDERS_FALLBACK } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Perbandingan 16 Provider Hosting & Cloud Global dan Indonesia",
  description:
    "Riset lengkap 16 provider: AWS, GoDaddy, Hostinger, Shopify, Bluehost, SiteGround, OVHcloud, Cloudflare, Namecheap, DreamHost, IDCloudHost, Niagahoster, Rumahweb, Exabytes, IDwebhost, DomaiNesia — harga, fitur, dan perbandingan dengan JuraganWebsite.",
  path: "/providers",
  keywords: [
    "provider hosting",
    "hosting terbaik indonesia",
    "perbandingan hosting",
    "hostinger vs",
    "niagahoster vs",
    "idcloudhost",
  ],
});

export default function ProvidersLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={{
          "@context": "https://schema.org",
          "@type": "ItemList",
          name: "Perbandingan Provider Hosting & Cloud",
          itemListElement: PROVIDERS_FALLBACK.map((p, i) => ({
            "@type": "ListItem",
            position: i + 1,
            name: p.name,
            url: `${SITE.url}/providers/${p.slug}`,
          })),
        }}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Provider", path: "/providers" },
        ])}
      />
      {children}
    </>
  );
}
