import type { ReactNode } from "react";
import { buildMetadata, breadcrumbJsonLd, SITE } from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

export const metadata = buildMetadata({
  title: "Knowledge Base — Panduan Hosting, Domain, WordPress & SSL",
  description:
    "Knowledge base JuraganWebsite: panduan langkah demi langkah cara daftar hosting, point domain ke hosting, install WordPress via cPanel, backup & restore website, aktivasi SSL gratis Let's Encrypt, dan optimasi kecepatan WordPress.",
  path: "/knowledge",
  keywords: [
    "knowledge base hosting",
    "cara daftar hosting",
    "cara point domain",
    "cara install wordpress",
    "aktivasi ssl gratis",
    "panduan hosting",
  ],
});

export default function KnowledgeLayout({ children }: { children: ReactNode }) {
  return (
    <>
      <JsonLd
        data={{
          "@context": "https://schema.org",
          "@type": "CollectionPage",
          name: "Knowledge Base JuraganWebsite",
          url: `${SITE.url}/knowledge`,
          description:
            "Panduan langkah demi langkah: hosting, domain, WordPress, SSL, backup, dan optimasi website.",
          isPartOf: { "@id": `${SITE.url}/#website` },
        }}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Knowledge Base", path: "/knowledge" },
        ])}
      />
      {children}
    </>
  );
}
