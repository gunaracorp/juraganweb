// robots.txt dinamis: mesin pencari tradisional + AI crawlers (LLM discovery).
// Menggantikan public/robots.txt (file statis dihapus agar tidak konflik).
import type { MetadataRoute } from "next";
import { SITE } from "@/lib/seo";

export const dynamic = "force-static";

export default function robots(): MetadataRoute.Robots {
  const disallowPrivate = [
    "/admin",
    "/api",
    "/client",
    "/login",
    "/register",
    "/cart",
    "/checkout",
  ];

  // Mesin pencari tradisional
  const searchEngines = [
    "Googlebot",
    "Googlebot-Image",
    "Googlebot-Video",
    "Googlebot-News",
    "Bingbot",
    "DuckDuckBot",
    "YandexBot",
    "Baiduspider",
    "Slurp",
    "Sogou",
    "NaverBot",
    "SeznamBot",
  ];

  // AI crawlers — diizinkan agar konten muncul di jawaban ChatGPT, Claude,
  // Perplexity, Gemini, Copilot, Apple Intelligence, dan mesin jawaban lain
  const aiCrawlers = [
    "GPTBot", // OpenAI training (ChatGPT)
    "OAI-SearchBot", // ChatGPT Search
    "ChatGPT-User", // browsing ChatGPT user-initiated
    "ClaudeBot", // Anthropic (Claude)
    "Claude-User", // Claude user browsing
    "Claude-SearchBot", // Claude search
    "Anthropic-ai",
    "PerplexityBot", // Perplexity AI
    "Perplexity-User",
    "Google-Extended", // Gemini / AI training Google
    "Applebot", // Apple (Siri/Spotlight)
    "Applebot-Extended", // Apple Intelligence
    "CCBot", // Common Crawl
    "Bytespider", // ByteDance (Doubao)
    "Amazonbot", // Amazon (Alexa)
    "meta-externalagent", // Meta AI
    "meta-externalfetcher",
    "cohere-ai", // Cohere
    "YouBot", // You.com
    "Diffbot",
    "MistralAI-User", // Le Chat
    "DeepSeekBot",
    "KimiBot",
    "PanguBot", // Huawei
    "Webzio-Extended",
    "Timpibot",
    "Brightbot 1.0",
    "VelenCrawler",
    "PetalBot", // Huawei Search
  ];

  const rules: MetadataRoute.Robots["rules"] = [
    ...searchEngines.map((userAgent) => ({
      userAgent,
      allow: "/",
      disallow: disallowPrivate,
    })),
    ...aiCrawlers.map((userAgent) => ({
      userAgent,
      allow: "/",
      disallow: disallowPrivate,
    })),
    {
      userAgent: "*",
      allow: "/",
      disallow: disallowPrivate,
    },
  ];

  return {
    rules,
    sitemap: `${SITE.url}/sitemap.xml`,
    host: SITE.url,
  };
}
