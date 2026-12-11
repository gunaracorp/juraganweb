import Link from "next/link";

export default function NotFound() {
  return (
    <div className="flex min-h-screen flex-col items-center justify-center bg-background px-4 text-center">
      <p className="text-sm font-semibold uppercase tracking-widest text-primary">
        Error 404
      </p>
      <h1 className="mt-3 text-4xl font-extrabold tracking-tight text-foreground sm:text-5xl">
        Halaman Tidak Ditemukan
      </h1>
      <p className="mt-4 max-w-md text-muted-foreground">
        Maaf, halaman yang Anda cari tidak ada atau sudah dipindahkan.
        Silakan kembali ke beranda atau jelajahi layanan kami.
      </p>
      <div className="mt-8 flex flex-wrap items-center justify-center gap-3">
        <Link
          href="/"
          className="rounded-lg bg-primary px-6 py-3 text-sm font-semibold text-primary-foreground shadow transition hover:bg-primary/90"
        >
          Kembali ke Beranda
        </Link>
        <Link
          href="/pricing"
          className="rounded-lg border border-border bg-card px-6 py-3 text-sm font-semibold text-foreground transition hover:bg-accent"
        >
          Lihat Harga Layanan
        </Link>
        <Link
          href="/blog"
          className="rounded-lg border border-border bg-card px-6 py-3 text-sm font-semibold text-foreground transition hover:bg-accent"
        >
          Baca Blog
        </Link>
      </div>
    </div>
  );
}
