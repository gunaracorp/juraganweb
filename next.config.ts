import type { NextConfig } from "next";

// === Static export — satu-satunya mode produksi ===
// Aplikasi berjalan penuh di shared hosting cPanel: Apache melayani HTML statis
// dari out/ + PHP API (public/hosting-api). Tidak ada Node server di produksi.
//
//   npm run build   → hasil di ./out (index.html, _next/, hosting-api/, .htaccess)
//   npm run preview → pratinjau hasil export secara lokal
const nextConfig: NextConfig = {
  output: "export",

  // Static export: gambar dilayani langsung (tanpa optimizer Node)
  images: {
    unoptimized: true,
  },

  // trailingSlash false → /blog/slug direwrite ke blog/slug.html via .htaccess
  trailingSlash: false,

  typescript: {
    ignoreBuildErrors: true,
  },
  reactStrictMode: false,
};

export default nextConfig;
