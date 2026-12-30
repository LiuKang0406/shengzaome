@php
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

    // FAQPage JSON-LD：从文章 H2 标签自动提取 Question + Answer
    $faqJsonLd = null;
    if (isset($seo_type) && $seo_type === 'article' && isset($article)) {
        $_html = $article->processed_content ?? '';
        $_questions = [];
        if (preg_match_all('#<h2[^>]*>(.*?)</h2>#is', $_html, $_h2s, PREG_OFFSET_CAPTURE)) {
            $_totalLen = strlen($_html);
            $_skipPhrases = ['contents', 'overview', 'introduction', 'conclusion', 'summary', 'reference', 'references', 'further reading', 'see also'];
            foreach ($_h2s[1] as $_idx => $_h2match) {
                $_qText = trim(strip_tags($_h2match[0]));
                // 过滤太短 / 纯数字 / 太泛的标题
                if (strlen($_qText) < 8 || ctype_digit(trim($_qText, '0-9 .'))) continue;
                $_lower = strtolower($_qText);
                $_skip = false;
                foreach ($_skipPhrases as $_sp) {
                    if (strpos($_lower, $_sp) !== false) { $_skip = true; break; }
                }
                if ($_skip) continue;

                // 找 Answer：这个 H2 到下一个 H2 之间的纯文本
                $_start = $_h2match[1] + strlen($_h2match[0]);
                $_end = isset($_h2s[0][$_idx + 1]) ? $_h2s[0][$_idx + 1][1] : $_totalLen;
                $_snippet = substr($_html, $_start, $_end - $_start);
                $_answerText = trim(preg_replace('/\s+/', ' ', strip_tags($_snippet)));
                // 取前 400 字符作为 Answer
                if (strlen($_answerText) > 50 && strlen($_answerText) < 1500) {
                    $_answerText = mb_substr($_answerText, 0, 400);
                    // 确保在句尾截断
                    $_lastDot = strrpos($_answerText, '.');
                    if ($_lastDot > 200) $_answerText = substr($_answerText, 0, $_lastDot + 1);

                    $_questions[] = [
                        '@type' => 'Question',
                        'name' => $_qText,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $_answerText,
                        ],
                    ];
                }
                if (count($_questions) >= 8) break;
            }
        }
        if (!empty($_questions)) {
            $faqJsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $_questions,
            ];
        }
    }
@endphp

    <!-- SEO Core Tags -->
    <title>{{ $fullTitle }}</title>
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon.png?v=20261226">
    <link rel="icon" type="image/png" sizes="192x192" href="/favicon.png?v=20261226">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=20261226">
    <meta name="keywords" content="{{ $seo_keywords ?? ($webset->web_keywords ?? '') }}" />
    <meta name="description" content="{{ $seo_description ?? $siteDescription }}" />
    <meta name="robots" content="index, follow" />
    <meta name="author" content="{{ $company->company_name ?? 'Shengzaome' }}" />
    <link rel="canonical" href="{{ $canonical }}" />

    <!-- Open Graph -->
    <meta property="og:type" content="{{ $ogType }}" />
    <meta property="og:site_name" content="{{ $siteName }}" />
    <meta property="og:title" content="{{ $seo_title ?? $siteName }}" />
    <meta property="og:description" content="{{ $seo_description ?? $siteDescription }}" />
    <meta property="og:url" content="{{ $pageUrl }}" />
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta property="og:locale" content="en_US" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $seo_title ?? $siteName }}" />
    <meta name="twitter:description" content="{{ $seo_description ?? $siteDescription }}" />
    <meta name="twitter:image" content="{{ $ogImage }}" />

    <!-- JSON-LD Organization -->
    <script type="application/ld+json">
    @json($orgJsonLd)
    </script>

    <!-- JSON-LD BreadcrumbList -->
    @if (!empty($breadcrumbJsonLd))
    <script type="application/ld+json">
    @json($breadcrumbJsonLd)
    </script>
    @endif

    <!-- JSON-LD Article -->
    @if (!empty($articleJsonLd))
    <script type="application/ld+json">
    @json($articleJsonLd)
    </script>
    @endif

    <!-- JSON-LD FAQPage (auto from H2) -->
    @if (!empty($faqJsonLd))
    <script type="application/ld+json">
    @json($faqJsonLd)
    </script>
    @endif

    <!-- JSON-LD VideoObject -->
    @if (!empty($seo_video))
    <script type="application/ld+json">
    @json($seo_video)
    </script>
    @endif

    @include('Home.Public.analytics')
