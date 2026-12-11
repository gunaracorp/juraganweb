import type { ReactNode } from "react";
import type { Metadata } from "next";
import {
  buildMetadata,
  getKnowledgeBySlug,
  getAllKnowledge,
  articleJsonLd,
  breadcrumbJsonLd,
} from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

type Props = { params: Promise<{ slug: string }> };

// Static export: pra-render semua slug knowledge base (DB jika ada, fallback seed).
export async function generateStaticParams() {
  const articles = await getAllKnowledge();
  return articles.map((a) => ({ slug: a.slug }));
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const kb = await getKnowledgeBySlug(decodeURIComponent(slug));
  if (!kb) {
    return buildMetadata({
      title: "Artikel Tidak Ditemukan",
      description:
        "Artikel knowledge base yang Anda cari tidak ditemukan. Jelajahi panduan hosting, domain, WordPress, dan SSL JuraganWebsite.",
      path: "/knowledge",
      noindex: true,
    });
  }
  return buildMetadata({
    title: kb.titleId,
    description: kb.excerptId || kb.titleId,
    path: `/knowledge/${kb.slug}`,
    ogType: "article",
    keywords: [kb.category, "panduan hosting", "knowledge base juraganwebsite"],
  });
}

export default async function KnowledgePostLayout({
  children,
  params,
}: {
  children: ReactNode;
  params: Props["params"];
}) {
  const { slug } = await params;
  const kb = await getKnowledgeBySlug(decodeURIComponent(slug));
  if (!kb) return <>{children}</>;

  return (
    <>
      {/* TechArticle: panduan teknis langkah demi langkah */}
      <JsonLd
        data={{
          "@context": "https://schema.org",
          "@type": "TechArticle",
          headline: kb.titleId,
          description: kb.excerptId || kb.titleId,
          author: { "@type": "Person", name: kb.author },
          publisher: { "@id": "https://juraganwebsite.web.id/#organization" },
          inLanguage: "id-ID",
          articleSection: kb.category,
          proficiencyLevel: "Beginner",
          ...(kb.createdAt
            ? {
                datePublished: new Date(kb.createdAt).toISOString(),
                dateModified: new Date(kb.updatedAt ?? kb.createdAt).toISOString(),
              }
            : {}),
        }}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Knowledge Base", path: "/knowledge" },
          { name: kb.titleId, path: `/knowledge/${kb.slug}` },
        ])}
      />
      {children}
    </>
  );
}
