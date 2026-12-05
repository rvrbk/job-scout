@php
    $siteName = config('app.name', 'Job Scout');
    $locale = app()->getLocale();
    $key = \App\Support\Landing::currentKey();
    $indexable = $key !== null;
    $copy = \App\Support\Landing::copy();
    $publicPage = $key ? \App\Support\Landing::page($key) : null;
    $title = $publicPage['title'] ?? $copy['seo']['title'];
    $documentTitle = str_contains($title, $siteName) ? $title : $title.' - '.$siteName;
    $description = $publicPage['description'] ?? $copy['seo']['description'];
    $home = $indexable ? \App\Support\Landing::url('') : route('home');
    $canonical = $indexable ? \App\Support\Landing::url($key) : url()->current();
    $image = url(config("landing.locales.{$locale}.image", 'og-image.png'));
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => route('home').'#organization',
                'name' => 'verbeek.ug',
                'url' => 'https://verbeek.ug/',
            ],
            [
                '@type' => 'WebSite',
                '@id' => route('home').'#website',
                'url' => route('home'),
                'name' => $siteName,
                'alternateName' => ['JobScout', 'Job Scout CV'],
                'description' => $copy['seo']['description'],
                'inLanguage' => \App\Support\Landing::locales(),
                'publisher' => ['@id' => route('home').'#organization'],
            ],
            [
                '@type' => 'WebApplication',
                '@id' => route('home').'#app',
                'name' => $siteName,
                'url' => $home,
                'description' => $copy['seo']['description'],
                'inLanguage' => $locale,
                'applicationCategory' => 'BusinessApplication',
                'applicationSubCategory' => $copy['seo']['sub_category'],
                'isAccessibleForFree' => false,
                'screenshot' => $image,
                'operatingSystem' => 'Any',
                'browserRequirements' => 'Requires JavaScript',
                'image' => $image,
                'publisher' => ['@id' => route('home').'#organization'],
                'featureList' => $copy['seo']['features'],
            ],
            [
                '@type' => 'FAQPage',
                '@id' => $home.'#faq',
                'url' => $home,
                'inLanguage' => $locale,
                'mainEntity' => collect($copy['faqs'])->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
                ])->all(),
            ],
            [
                '@type' => 'HowTo',
                '@id' => $home.'#how-it-works',
                'name' => $copy['seo']['how_to_name'],
                'description' => $copy['seo']['how_to_description'],
                'inLanguage' => $locale,
                'step' => collect($copy['steps'])->values()->map(fn ($step, $i) => [
                    '@type' => 'HowToStep',
                    'position' => $i + 1,
                    'name' => $step['title'],
                    'text' => $step['description'],
                    'url' => $home.'#how-it-works',
                ])->all(),
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => array_values(array_filter([
                    ['@type' => 'ListItem', 'position' => 1, 'name' => $siteName, 'item' => $home],
                    $publicPage ? ['@type' => 'ListItem', 'position' => 2, 'name' => $publicPage['title'], 'item' => $canonical] : null,
                ])),
            ],
        ],
    ];

    if ($publicPage) {
        $pageNode = [
            '@type' => 'WebPage',
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => $publicPage['title'],
            'description' => $description,
            'inLanguage' => $locale,
            'isPartOf' => ['@id' => route('home').'#website'],
        ];
        $nodes = collect($schema['@graph']);
        $keep = $nodes->filter(fn ($node) => in_array($node['@type'], ['Organization', 'WebSite', 'BreadcrumbList'], true));
        $extra = match ($key) {
            'faq' => $nodes->where('@type', 'FAQPage')->map(fn ($node) => [...$node, '@id' => $canonical.'#faq', 'url' => $canonical]),
            'how-it-works' => $nodes->where('@type', 'HowTo')->map(fn ($node) => [...$node, '@id' => $canonical.'#how-it-works']),
            'cv-from-job-ad' => collect([[
                '@type' => 'HowTo',
                '@id' => $canonical.'#guide',
                'name' => $publicPage['heading'],
                'description' => $description,
                'inLanguage' => $locale,
                'step' => collect($publicPage['sections'])->map(fn ($section, $i) => [
                    '@type' => 'HowToStep',
                    'position' => $i + 1,
                    'name' => $section['heading'],
                    'text' => $section['body'],
                ])->all(),
            ]]),
            default => $nodes->where('@type', 'WebApplication'),
        };
        $schema['@graph'] = $keep->push($pageNode)->merge($extra)->values()->all();
    }
@endphp
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $indexable ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' }}">
<meta name="theme-color" content="#0f766e">
<link rel="canonical" href="{{ $canonical }}">
<link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">
<link rel="alternate" type="text/plain" href="{{ route('llms') }}" title="llms.txt">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ config("landing.locales.{$locale}.og", 'en_US') }}">
@if ($indexable)
@foreach (config('landing.locales') as $code => $settings)
@if ($code !== $locale)
<meta property="og:locale:alternate" content="{{ $settings['og'] }}">
@endif
<link rel="alternate" hreflang="{{ $code }}" href="{{ \App\Support\Landing::url($key, $code) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ \App\Support\Landing::url($key, 'en') }}">
@endif
<meta property="og:title" content="{{ $documentTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $siteName }}: {{ $title }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $documentTitle }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
<meta name="twitter:image:alt" content="{{ $siteName }}: {{ $title }}">

@if ($indexable)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endif
