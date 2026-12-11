import type { ReactNode } from "react";
import { buildMetadata, breadcrumbJsonLd, SITE } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Bandingkan Provider — JuraganWebsite vs AWS, Hostinger, Niagahoster & 13 Lainnya",
  description:
    "Bandingkan layanan hosting, domain, dan cloud JuraganWebsite dengan 16 provider global & Indonesia: AWS, GoDaddy, Hostinger, Shopify, Bluehost, SiteGround, OVHcloud, Cloudflare, Namecheap, DreamHost, IDCloudHost, Niagahoster, Rumahweb, Exabytes, IDwebhost, DomaiNesia.",
  path: "/compare",
  keywords: [
    "perbandingan hosting",
    "hosting terbaik indonesia",
    "juraganwebsite vs hostinger",
    "bandingkan provider hosting",
  ],
});

export default function CompareLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={{
          "@context": "https://schema.org",
          "@type": "WebPage",
          name: "Bandingkan Provider Hosting & Cloud",
          url: `${SITE.url}/compare`,
          description:
            "Perbandingan layanan JuraganWebsite dengan 16 provider hosting, domain, dan cloud global & Indonesia.",
          isPartOf: { "@id": `${SITE.url}/#website` },
        }}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Bandingkan", path: "/compare" },
        ])}
      />
      {children}
    </>
  );
}
