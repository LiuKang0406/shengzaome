<?php
    $baseUrl = rtrim(config('app.url', 'https://shengzaome.com'), '/');
    $siteName = $seo_site_name ?? ($webset->web_title ?? 'Shengzaome');
    $siteDescription = $webset->web_description ?? '';
    $fullTitle = ($seo_title ?? '') ? ($seo_title . ' | ' . $siteName) : ($siteName . ' | ' . ($webset->web_keywords ?? ''));
    $canonical = $seo_canonical ?? ($baseUrl . request()->getPathInfo());
    $pageUrl = $seo_url ?? ($baseUrl . request()->getPathInfo() . (request()->getQueryString() ? '?' . request()->getQueryString() : ''));
    $ogImage = $seo_image ?? ($baseUrl . '/Static/Home/imgs/logo.png');
    $ogType = $seo_type ?? 'website';
    $locale = 'en';

    $orgJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $company->company_name ?? 'Shengzaome',
        'url' => $baseUrl,
        'logo' => $baseUrl . '/Static/Home/imgs/logo.png',
        'telephone' => $company->company_400 ?? '',
        'email' => $company->company_email ?? '',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => $company->company_adderss ?? '',
        ],
    ];

    $breadcrumbJsonLd = null;
    if (isset($bread_crumb_items) && is_array($bread_crumb_items) && count($bread_crumb_items) > 0) {
        $breadcrumbJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $bread_crumb_items,
        ];
    }

    $articleJsonLd = null;
    if (isset($seo_type) && $seo_type === 'article' && isset($article)) {
        $articleJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article->title,
            'image' => !empty($article->litpic) ? url($article->litpic) : ($baseUrl . '/Static/Home/imgs/logo.png'),
            'datePublished' => optional($article->created_at)->toIso8601String() ?? '',
            'dateModified' => optional($article->updated_at)->toIso8601String() ?? optional($article->created_at)->toIso8601String() ?? '',
            'author' => [
                '@type' => 'Organization',
                'name' => $company->company_name ?? 'Shengzaome',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $company->company_name ?? 'Shengzaome',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $baseUrl . '/Static/Home/imgs/logo.png',
                ],
            ],
            'description' => mb_substr(strip_tags($article->description ?? $article->title), 0, 200),
        ];
    }
?>

    <!-- SEO Core Tags -->
    <title><?php echo e($fullTitle); ?></title>
    <meta name="keywords" content="<?php echo e($seo_keywords ?? ($webset->web_keywords ?? '')); ?>" />
    <meta name="description" content="<?php echo e($seo_description ?? $siteDescription); ?>" />
    <meta name="robots" content="index, follow" />
    <meta name="author" content="<?php echo e($company->company_name ?? 'Shengzaome'); ?>" />
    <link rel="canonical" href="<?php echo e($canonical); ?>" />

    <!-- Open Graph -->
    <meta property="og:type" content="<?php echo e($ogType); ?>" />
    <meta property="og:site_name" content="<?php echo e($siteName); ?>" />
    <meta property="og:title" content="<?php echo e($seo_title ?? $siteName); ?>" />
    <meta property="og:description" content="<?php echo e($seo_description ?? $siteDescription); ?>" />
    <meta property="og:url" content="<?php echo e($pageUrl); ?>" />
    <meta property="og:image" content="<?php echo e($ogImage); ?>" />
    <meta property="og:locale" content="en_US" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo e($seo_title ?? $siteName); ?>" />
    <meta name="twitter:description" content="<?php echo e($seo_description ?? $siteDescription); ?>" />
    <meta name="twitter:image" content="<?php echo e($ogImage); ?>" />

    <!-- JSON-LD Organization -->
    <script type="application/ld+json">
    <?php echo json_encode($orgJsonLd, 15, 512) ?>
    </script>

    <!-- JSON-LD BreadcrumbList -->
    <?php if(!empty($breadcrumbJsonLd)): ?>
    <script type="application/ld+json">
    <?php echo json_encode($breadcrumbJsonLd, 15, 512) ?>
    </script>
    <?php endif; ?>

    <!-- JSON-LD Article -->
    <?php if(!empty($articleJsonLd)): ?>
    <script type="application/ld+json">
    <?php echo json_encode($articleJsonLd, 15, 512) ?>
    </script>
    <?php endif; ?>

    <!-- JSON-LD VideoObject -->
    <?php if(!empty($seo_video)): ?>
    <script type="application/ld+json">
    <?php echo json_encode($seo_video, 15, 512) ?>
    </script>
    <?php endif; ?>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/Public/seo-head.blade.php ENDPATH**/ ?>