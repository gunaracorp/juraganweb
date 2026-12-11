// Halaman hub perbandingan provider — server component (full crawlable HTML).
// Menghubungkan 16 halaman /providers/[slug] untuk internal linking yang kuat.
import Link from "next/link";
import { MarketingLayout } from "@/components/site/marketing-layout";
import { Reveal } from "@/components/site/ui-helpers";
import { Card, CardContent } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { ArrowRight, Globe, MapPin } from "lucide-react";
import { db } from "@/lib/db";
import { PROVIDERS_FALLBACK } from "@/lib/seo";

export const dynamic = "force-dynamic";

type Provider = { slug: string; name: string; region: string; type: string };

const FALLBACK_REGION: Record<string, string> = {
  "amazon-aws": "Global",
  godaddy: "Global",
  hostinger: "Global",
  shopify: "Global",
  bluehost: "Global",
  siteground: "Global",
  ovhcloud: "Global",
  "cloudflare-registrar": "Global",
  namecheap: "Global",
  dreamhost: "Global",
  idcloudhost: "Indonesia",
  niagahoster: "Indonesia",
  rumahweb: "Indonesia",
  "exabytes-id": "Indonesia",
  idwebhost: "Indonesia",
  domainesia: "Indonesia",
};

async function getAllProviders(): Promise<Provider[]> {
  try {
    const rows = await db.competitor.findMany({
      select: { slug: true, name: true, region: true, type: true },
      orderBy: [{ region: "asc" }, { name: "asc" }],
    });
    if (rows.length > 0) return rows;
  } catch {
    // DB tidak tersedia — fallback ke seed
  }
  return PROVIDERS_FALLBACK.map((p) => ({
    slug: p.slug,
    name: p.name,
    region: FALLBACK_REGION[p.slug] ?? "Global",
    type: "both",
  }));
}

export default async function ProvidersPage() {
  const providers = await getAllProviders();
  const indonesia = providers.filter((p) => p.region === "indonesia" || p.region === "Indonesia");
  const global = providers.filter((p) => !(p.region === "indonesia" || p.region === "Indonesia"));

  const Section = ({ title, items }: { title: string; items: Provider[] }) => (
    <section className="mt-10">
      <h2 className="text-2xl font-bold tracking-tight text-foreground">{title}</h2>
      <div className="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        {items.map((p) => (
          <Link key={p.slug} href={`/providers/${p.slug}`} className="group">
            <Card className="h-full border-border bg-card transition-all group-hover:border-primary/40 group-hover:shadow-lg">
              <CardContent className="flex h-full flex-col gap-3 p-5">
                <div className="flex items-start justify-between gap-2">
                  <span className="text-base font-bold text-foreground">{p.name}</span>
                  <Badge
                    variant="outline"
                    className={
                      p.region === "Indonesia" || p.region === "indonesia"
                        ? "border-emerald-500/30 bg-emerald-500/10 text-emerald-600"
                        : "border-sky-500/30 bg-sky-500/10 text-sky-600"
                    }
                  >
                    {p.region === "Indonesia" || p.region === "indonesia" ? (
                      <MapPin className="mr-1 size-3" />
                    ) : (
                      <Globe className="mr-1 size-3" />
                    )}
                    {p.region === "indonesia" ? "Indonesia" : p.region}
                  </Badge>
                </div>
                <p className="text-sm text-muted-foreground">
                  Perbandingan harga, fitur, performa, dan dukungan {p.name} dibanding JuraganWebsite.
                </p>
                <span className="mt-auto inline-flex items-center gap-1.5 text-sm font-semibold text-primary">
                  Lihat perbandingan
                  <ArrowRight className="size-4 transition-transform group-hover:translate-x-1" />
                </span>
              </CardContent>
            </Card>
          </Link>
        ))}
      </div>
    </section>
  );

  return (
    <MarketingLayout>
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <Reveal>
          <div className="max-w-3xl">
            <Badge variant="outline" className="border-primary/20 bg-primary/10 text-primary">
              Riset Pasar
            </Badge>
            <h1 className="mt-4 text-4xl font-extrabold tracking-tight text-foreground sm:text-5xl">
              Perbandingan {providers.length} Provider Hosting &amp; Cloud
            </h1>
            <p className="mt-4 text-lg text-muted-foreground">
              Kami membandingkan JuraganWebsite dengan {providers.length} provider hosting, domain, dan cloud
              terkenal — {global.length} provider global dan {indonesia.length} provider lokal Indonesia.
              Setiap halaman perbandingan mencakup harga paket, spesifikasi, fitur unggulan, keunggulan,
              kekurangan, dan untuk siapa provider tersebut paling cocok.
            </p>
            <p className="mt-3 text-sm text-muted-foreground">
              Data perbandingan dikumpulkan dari situs resmi masing-masing provider dan ditinjau berkala.
              Pilih provider di bawah untuk melihat perbandingan lengkapnya.
            </p>
          </div>
        </Reveal>

        <Reveal>
          {global.length > 0 && <Section title="Provider Global" items={global} />}
          {indonesia.length > 0 && <Section title="Provider Indonesia" items={indonesia} />}
        </Reveal>
      </div>
    </MarketingLayout>
  );
}
