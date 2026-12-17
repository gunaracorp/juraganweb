<?php
declare(strict_types=1);
use JW\Content;
use function JW\{e, url, asset, money, date_id, ago, str_limit, md, icon, badge, btn_primary, btn_outline,
    section_head, feature_item, check_list, package_card, post_card, portfolio_card, testimonial_card,
    faq_list, breadcrumb_nav, cta_banner, contact_form, wa_link, csrf_field, config, Content, Auth, cart};
$SEO = JW\seo(['title' => 'Halaman Tidak Ditemukan (404)', 'path' => '/404', 'noindex' => true]);
?>
<section class="container mx-auto flex min-h-[65vh] flex-col items-center justify-center px-4 py-16 text-center">
  <p class="text-8xl font-extrabold text-primary/20">404</p>
  <h1 class="mt-4 text-3xl font-extrabold">Halaman Ilang di Jalanan Digital</h1>
  <p class="mt-3 max-w-md text-muted-foreground">Alamat yang kamu tuju tidak ada atau sudah dipindah. Coba dari beranda atau jelajahi layanan kami.</p>
  <div class="mt-8 flex flex-wrap justify-center gap-3">
    <?= btn_primary(url('/'), 'Kembali ke Beranda') ?>
    <?= btn_outline(url('blog'), 'Baca Blog') ?>
    <?= btn_outline(url('pricing'), 'Lihat Paket') ?>
  </div>
</section>
