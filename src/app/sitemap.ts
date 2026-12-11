// Sitemap dinamis: halaman statis + artikel blog + knowledge base + halaman provider.
// Data artikel diambil dari DB (fallback ke seed saat DB tidak tersedia / static export).
import type { MetadataRoute } from "next";
import {
  SITE,
  getAllPosts,
  getAllKnowledge,
  PROVIDERS_FALLBACK,
} from "@/lib/seo";

export const dynamic = "force-static";

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const now = new Date();

  // Halaman prioritas tinggi (layanan utama)
  const servicePages: MetadataRoute.Sitemap = [
    "",
    "/pricing",
    "/hosting",
    "/vps",
    "/cloud",
    "/ssl",
    "/domain",
    "/email",
    "/wordpress",
    "/website-builder",
    "/ai-builder",
  ].map((path) => ({
    url: `${SITE.url}${path}`,
    lastModified: now,
    changeFrequency: path === "" ? "daily" : "weekly",
    priority: path === "" ? 1.0 : 0.9,
  }));

  // Halaman perusahaan & konten
  const companyPages: MetadataRoute.Sitemap = [
    { path: "/about", priority: 0.7, freq: "monthly" as const },
    { path: "/contact", priority: 0.8, freq: "monthly" as const },
    { path: "/portfolio", priority: 0.7, freq: "monthly" as const },
    { path: "/compare", priority: 0.6, freq: "monthly" as const },
    { path: "/providers", priority: 0.6, freq: "monthly" as const },
    { path: "/blog", priority: 0.8, freq: "daily" as const },
    { path: "/knowledge", priority: 0.7, freq: "weekly" as const },
  ].map(({ path, priority, freq }) => ({
    url: `${SITE.url}${path}`,
    lastModified: now,
    changeFrequency: freq,
    priority,
  }));

  // Artikel blog (dinamis dari DB)
  const posts = await getAllPosts();
  const blogUrls: MetadataRoute.Sitemap = posts.map((post) => ({
    url: `${SITE.url}/blog/${post.slug}`,
    lastModified: post.updatedAt ?? post.createdAt ?? now,
    changeFrequency: "weekly",
    priority: 0.8,
  }));

  // Knowledge base
  const kbs = await getAllKnowledge();
  const knowledgeUrls: MetadataRoute.Sitemap = kbs.map((kb) => ({
    url: `${SITE.url}/knowledge/${kb.slug}`,
    lastModified: kb.updatedAt ?? kb.createdAt ?? now,
    changeFrequency: "monthly",
    priority: 0.6,
  }));

  // Halaman perbandingan provider
  const providerUrls: MetadataRoute.Sitemap = PROVIDERS_FALLBACK.map((p) => ({
    url: `${SITE.url}/providers/${p.slug}`,
    lastModified: now,
    changeFrequency: "monthly",
    priority: 0.6,
  }));

  return [
    ...servicePages,
    ...companyPages,
    ...blogUrls,
    ...knowledgeUrls,
    ...providerUrls,
  ];
}
