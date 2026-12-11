// PWA Web Manifest — menggantikan manifest.webmanifest statis.
import type { MetadataRoute } from "next";
import { SITE } from "@/lib/seo";

export const dynamic = "force-static";

export default function manifest(): MetadataRoute.Manifest {
  return {
    name: `${SITE.name} - Jasa Pembuatan Website Profesional Indonesia`,
    short_name: SITE.name,
    description: SITE.description,
    id: SITE.url,
    start_url: "/",
    display: "standalone",
    background_color: "#ffffff",
    theme_color: "#4f46e5",
    lang: "id",
    dir: "ltr",
    categories: ["business", "technology", "shopping"],
    icons: [
      {
        src: SITE.logo,
        sizes: "any",
        type: "image/svg+xml",
        purpose: "any",
      },
    ],
  };
}
