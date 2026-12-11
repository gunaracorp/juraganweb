// OG Image dinamis 1200x630 — dipakai untuk semua social share & AI answer cards.
// Diakses otomatis di /opengraph-image (Next.js App Router konvensi metadata).
import { ImageResponse } from "next/og";

export const runtime = "nodejs";
export const dynamic = "force-static";
export const alt = "JuraganWebsite - Jasa Pembuatan Website Profesional Indonesia Sejak 2007";
export const size = { width: 1200, height: 630 };
export const contentType = "image/png";

export default async function OpengraphImage() {
  return new ImageResponse(
    (
      <div
        style={{
          width: "100%",
          height: "100%",
          display: "flex",
          flexDirection: "column",
          justifyContent: "center",
          alignItems: "center",
          background: "linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4f46e5 100%)",
          color: "#ffffff",
          fontFamily: "sans-serif",
          padding: 80,
          position: "relative",
        }}
      >
        {/* aksen dekoratif */}
        <div
          style={{
            position: "absolute",
            top: -160,
            right: -160,
            width: 500,
            height: 500,
            borderRadius: 250,
            background: "rgba(139, 92, 246, 0.35)",
            display: "flex",
          }}
        />
        <div
          style={{
            position: "absolute",
            bottom: -200,
            left: -120,
            width: 460,
            height: 460,
            borderRadius: 230,
            background: "rgba(59, 130, 246, 0.28)",
            display: "flex",
          }}
        />

        {/* badge */}
        <div
          style={{
            display: "flex",
            alignItems: "center",
            gap: 14,
            padding: "14px 36px",
            borderRadius: 999,
            border: "2px solid rgba(255,255,255,0.35)",
            background: "rgba(255,255,255,0.12)",
            fontSize: 30,
            color: "#c7d2fe",
          }}
        >
          SEJAK 2007 • PT DIGITAL BISNIS MANAJEMEN
        </div>

        {/* judul */}
        <div
          style={{
            display: "flex",
            fontSize: 96,
            fontWeight: 800,
            marginTop: 44,
            letterSpacing: -2,
            textAlign: "center",
          }}
        >
          JuraganWebsite
        </div>

        {/* subjudul */}
        <div
          style={{
            display: "flex",
            fontSize: 42,
            marginTop: 24,
            color: "#e0e7ff",
            textAlign: "center",
            maxWidth: 950,
          }}
        >
          Jasa Pembuatan Website, Toko Online, Hosting & Digital Marketing
        </div>

        {/* URL */}
        <div
          style={{
            display: "flex",
            marginTop: 56,
            padding: "16px 44px",
            borderRadius: 18,
            background: "rgba(255,255,255,0.92)",
            color: "#312e81",
            fontSize: 34,
            fontWeight: 700,
          }}
        >
          juraganwebsite.web.id
        </div>
      </div>
    ),
    { ...size }
  );
}
