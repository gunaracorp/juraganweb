import type { ReactNode } from "react";
import type { Metadata } from "next";
import {
  buildMetadata,
  getPostBySlug,
  getAllPosts,
  articleJsonLd,
  breadcrumbJsonLd,
} from "@/lib/seo";
import { JsonLd } from "@/components/seo/json-ld";

type Props = { params: Promise<{ slug: string }> };

// Static export: pra-render semua slug artikel (DB jika ada, fallback seed).
export async function generateStaticParams() {
  const posts = await getAllPosts();
  return posts.map((p) => ({ slug: p.slug }));
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const post = await getPostBySlug(decodeURIComponent(slug));
  if (!post) {
    return buildMetadata({
      title: "Artikel Tidak Ditemukan",
      description:
        "Artikel blog yang Anda cari tidak ditemukan. Jelajahi artikel JuraganWebsite lainnya seputar website, SEO, dan bisnis digital.",
      path: "/blog",
      noindex: true,
    });
  }
  return buildMetadata({
    title: post.titleId,
    description: post.excerptId || post.titleId,
    path: `/blog/${post.slug}`,
    ogType: "article",
    keywords: [
      post.category,
      "blog juraganwebsite",
      "tips website",
      "panduan seo",
    ],
  });
}

export default async function BlogPostLayout({
  children,
  params,
}: {
  children: ReactNode;
  params: Props["params"];
}) {
  const { slug } = await params;
  const post = await getPostBySlug(decodeURIComponent(slug));
  if (!post) return <>{children}</>;

  return (
    <>
      <JsonLd
        data={articleJsonLd({
          slug: post.slug,
          title: post.titleId,
          description: post.excerptId || post.titleId,
          author: post.author,
          datePublished: post.createdAt
            ? new Date(post.createdAt).toISOString()
            : undefined,
          dateModified: post.updatedAt
            ? new Date(post.updatedAt).toISOString()
            : undefined,
          section: post.category,
          basePath: "/blog",
        })}
      />
      <JsonLd
        data={breadcrumbJsonLd([
          { name: "Beranda", path: "/" },
          { name: "Blog", path: "/blog" },
          { name: post.titleId, path: `/blog/${post.slug}` },
        ])}
      />
      {children}
    </>
  );
}
