<?php
/**
 * SEO layer — setara dengan versi Next.js sebelumnya:
 * meta lengkap (canonical, OG, Twitter, robots) + JSON-LD
 * (Organization, WebSite+SearchAction, Service, Article, BreadcrumbList, FAQPage).
 */
declare(strict_types=1);

namespace JW;

function seo_defaults(): array
{
    return [
        'title'       => config('seo.defaultTitle'),
        'description' => config('seo.defaultDesc'),
        'path'        => '/',
        'ogType'      => 'website',
        'ogImage'     => asset('img/og-default.png'),
        'keywords'    => [],
        'noindex'     => false,
        'breadcrumbs' => [],
        'faqs'        => [],
        'article'     => null, // array post untuk Article schema
        'service'     => null, // ['name'=>..,'desc'=>..,'price'=>..]
    ];
}

function seo(array $over = []): array
{
    $s = array_merge(seo_defaults(), $over);
    $suffix = config('seo.titleSuffix');
    if ($s['path'] !== '/' && !str_contains($s['title'], 'JuraganWebsite')) {
        $s['title'] .= $suffix;
    }
    $s['url'] = url($s['path']);
    return $s;
}

function render_seo(array $s): void
{
    $g = config('seo.verification');
    echo '<title>' . e($s['title']) . "</title>\n";
    echo '<meta name="description" content="' . e($s['description']) . "\">\n";
    if ($s['keywords']) echo '<meta name="keywords" content="' . e(implode(', ', $s['keywords'])) . "\">\n";
    if (!empty($g['google'])) echo '<meta name="google-site-verification" content="' . e($g['google']) . "\">\n";
    if (!empty($g['bing'])) echo '<meta name="msvalidate.01" content="' . e($g['bing']) . "\">\n";
    echo '<meta name="robots" content="' . ($s['noindex'] ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1') . "\">\n";
    echo '<link rel="canonical" href="' . e($s['url']) . "\">\n";
    echo '<meta property="og:type" content="' . e($s['ogType']) . "\">\n";
    echo '<meta property="og:site_name" content="' . e(config('app.name')) . "\">\n";
    echo '<meta property="og:locale" content="id_ID">' . "\n";
    echo '<meta property="og:title" content="' . e($s['title']) . "\">\n";
    echo '<meta property="og:description" content="' . e($s['description']) . "\">\n";
    echo '<meta property="og:url" content="' . e($s['url']) . "\">\n";
    echo '<meta property="og:image" content="' . e($s['ogImage']) . "\">\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . e($s['title']) . "\">\n";
    echo '<meta name="twitter:description" content="' . e($s['description']) . "\">\n";
    echo '<meta name="twitter:image" content="' . e($s['ogImage']) . "\">\n";
    if (config('seo.twitter')) echo '<meta name="twitter:site" content="' . e(config('seo.twitter')) . "\">\n";
    echo '<link rel="alternate" type="application/rss+xml" title="RSS ' . e(config('app.name')) . '" href="' . e(url('rss.xml')) . "\">\n";
    echo '<link rel="icon" href="' . e(asset('img/logo.svg')) . '" type="image/svg+xml">' . "\n";
}

function ld_script(array $data): void
{
    echo '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}

function ld_organization(): array
{
    return [
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        '@id'      => url('/') . '#organization',
        'name'     => config('app.name'),
        'legalName' => config('app.company'),
        'url'      => url('/'),
        'logo'     => asset('img/logo.svg'),
        'foundingDate' => (string) config('app.since'),
        'contactPoint' => [[
            '@type'       => 'ContactPoint',
            'telephone'   => config('contact.phone'),
            'email'       => config('contact.email'),
            'contactType' => 'customer service',
            'areaServed'  => 'ID',
            'availableLanguage' => ['id', 'en'],
        ]],
        'sameAs' => array_values(array_filter(config('social'))),
    ];
}

function ld_website(): array
{
    return [
        '@context' => 'https://schema.org',
        '@type'    => 'WebSite',
        '@id'      => url('/') . '#website',
        'name'     => config('app.name'),
        'url'      => url('/'),
        'publisher' => ['@id' => url('/') . '#organization'],
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => ['@type' => 'EntryPoint', 'urlTemplate' => url('blog') . '?q={search_term_string}'],
            'query-input' => 'required name=search_term_string',
        ],
    ];
}

function ld_breadcrumb(array $items): array
{
    $out = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => []];
    $i = 1;
    foreach ($items as $name => $path) {
        $el = ['@type' => 'ListItem', 'position' => $i++, 'name' => (string) $name];
        $el['item'] = $path === '' ? url('/') : url($path);
        $out['itemListElement'][] = $el;
    }
    return $out;
}

function ld_faq(array $faqs): array
{
    return ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(
        fn ($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]],
        $faqs
    )];
}

function ld_article(array $post): array
{
    return [
        '@context' => 'https://schema.org',
        '@type'    => 'Article',
        'headline' => (string) ($post['titleId'] ?? ''),
        'description' => str_limit((string) ($post['excerptId'] ?? ''), 200),
        'image'    => $post['coverImage'] ? url(ltrim((string) $post['coverImage'], '/')) : asset('img/og-default.png'),
        'author'   => ['@type' => 'Person', 'name' => (string) ($post['author'] ?? 'Tim JuraganWebsite')],
        'publisher' => ['@id' => url('/') . '#organization'],
        'datePublished' => date_id($post['createdAt'] ?? null) ? date('Y-m-d', is_numeric($post['createdAt']) ? (int) $post['createdAt'] : strtotime((string) $post['createdAt'])) : null,
        'dateModified'  => date('Y-m-d', is_numeric($post['updatedAt']) ? (int) $post['updatedAt'] : strtotime((string) $post['updatedAt'])),
        'mainEntityOfPage' => url('blog/' . $post['slug']),
        'inLanguage' => 'id-ID',
    ];
}

function ld_service(array $svc): array
{
    $out = [
        '@context' => 'https://schema.org',
        '@type'    => 'Service',
        'name'     => $svc['name'],
        'description' => str_limit((string) $svc['desc'], 250),
        'provider' => ['@id' => url('/') . '#organization'],
        'areaServed' => ['@type' => 'Country', 'name' => 'Indonesia'],
    ];
    if (!empty($svc['price'])) {
        $out['offers'] = ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => (string) $svc['price']];
    }
    return $out;
}
