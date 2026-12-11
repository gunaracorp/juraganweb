// Komponen server untuk menyuntikkan structured data schema.org (JSON-LD).
// Dipakai di root layout dan per-route layouts. Aman untuk SSR & static export.
export function JsonLd({ data }: { data: Record<string, unknown> }) {
  return (
    <script
      type="application/ld+json"
      dangerouslySetInnerHTML={{ __html: JSON.stringify(data).replace(/</g, "\\u003c") }}
    />
  );
}
