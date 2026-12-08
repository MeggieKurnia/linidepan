<!DOCTYPE html>
<html lang="id" class="@yield('html_class')">
<head>
    @php
        $seoTitle = trim($__env->yieldContent('title', 'Linidepan — Studio Pengembangan Software Independen'));
        $seoDescription = trim($__env->yieldContent('description', config('site.description')));
        $seoTitleText = html_entity_decode($seoTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $seoDescriptionText = html_entity_decode($seoDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $seoRobots = trim($__env->yieldContent('robots', 'index, follow, max-image-preview:large'));
        $seoImageOverride = trim($__env->yieldContent('og_image', ''));
        $seoType = trim($__env->yieldContent('og_type', 'website'));
        $siteUrl = rtrim(config('site.website'), '/');
        $seoImage = $seoImageOverride === ''
            ? $siteUrl.'/images/og-linidepan.png'
            : (str_starts_with($seoImageOverride, 'http') ? $seoImageOverride : $siteUrl.'/'.ltrim($seoImageOverride, '/'));
        $currentPath = '/'.ltrim(request()->path(), '/');
        $canonical = trim($__env->yieldContent('canonical', $siteUrl.$currentPath));
        $siteName = config('site.name');
        $owner = config('site.owner');
        $role = config('site.role');
        $routeName = request()->route()?->getName() ?? '';
        $isErrorPage = request()->route() === null;
        $sameAs = collect(config('site.socials'))
            ->pluck('url')
            ->filter(fn (string $url): bool => filled(parse_url($url, PHP_URL_PATH)))
            ->values()
            ->all();

        $crumbs = [['name' => 'Beranda', 'url' => $siteUrl.'/']];
        $staticCrumbs = [
            'about' => ['name' => 'Tentang', 'path' => '/tentang'],
            'process' => ['name' => 'Proses', 'path' => '/proses'],
            'contact' => ['name' => 'Kontak', 'path' => '/kontak'],
            'privacy' => ['name' => 'Privasi', 'path' => '/privasi'],
            'services.index' => ['name' => 'Layanan', 'path' => '/layanan'],
            'work.index' => ['name' => 'Karya', 'path' => '/karya'],
            'journal.index' => ['name' => 'Journal', 'path' => '/journal'],
        ];
        $serviceCrumbs = [
            'services.web' => ['name' => 'Web Application', 'path' => '/layanan/website'],
            'services.mobile' => ['name' => 'Mobile App', 'path' => '/layanan/aplikasi-mobile'],
            'services.system' => ['name' => 'Modernisasi Sistem', 'path' => '/layanan/sistem-kustom'],
            'services.ai' => ['name' => 'AI Workflow', 'path' => '/layanan/ai-workflow'],
        ];

        if (isset($staticCrumbs[$routeName])) {
            $crumbs[] = [
                'name' => $staticCrumbs[$routeName]['name'],
                'url' => $siteUrl.$staticCrumbs[$routeName]['path'],
            ];
        }

        if (isset($serviceCrumbs[$routeName])) {
            $crumbs[] = ['name' => 'Layanan', 'url' => $siteUrl.'/layanan'];
            $crumbs[] = [
                'name' => $serviceCrumbs[$routeName]['name'],
                'url' => $siteUrl.$serviceCrumbs[$routeName]['path'],
            ];
        }

        if (str_starts_with($routeName, 'work.') && $routeName !== 'work.index') {
            $crumbs[] = ['name' => 'Karya', 'url' => $siteUrl.'/karya'];
            $crumbs[] = ['name' => $project['name'] ?? 'Skenario', 'url' => $canonical];
        }

        if (str_starts_with($routeName, 'journal.') && $routeName !== 'journal.index') {
            $crumbs[] = ['name' => 'Journal', 'url' => $siteUrl.'/journal'];
            $crumbs[] = ['name' => $article['title'] ?? 'Catatan', 'url' => $canonical];
        }

        $areaServed = collect(config('site.area_served'))
            ->map(fn (string $area): array => [
                '@type' => $area === 'Indonesia' ? 'Country' : 'City',
                'name' => $area,
            ])
            ->all();

        $person = [
            '@type' => 'Person',
            '@id' => $siteUrl.'#person',
            'name' => $owner,
            'jobTitle' => $role,
            'url' => $siteUrl,
            'description' => config('site.description'),
            'email' => config('site.email'),
            'worksFor' => ['@id' => $siteUrl.'#studio'],
            'knowsAbout' => [
                'Custom software development',
                'Web application development',
                'Mobile application development',
                'System modernization',
                'System integration',
                'Business process automation',
                'AI workflow automation',
            ],
        ];

        if ($sameAs !== []) {
            $person['sameAs'] = $sameAs;
        }

        $studio = [
            '@type' => 'ProfessionalService',
            '@id' => $siteUrl.'#studio',
            'name' => $siteName,
            'url' => $siteUrl,
            'logo' => $siteUrl.'/images/logo-lockup.svg',
            'image' => $seoImage,
            'description' => config('site.description'),
            'email' => config('site.email'),
            'founder' => ['@id' => $siteUrl.'#person'],
            'areaServed' => $areaServed,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => config('site.address.city'),
                'addressCountry' => 'ID',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'email' => config('site.email'),
                'contactType' => 'sales',
                'availableLanguage' => ['id', 'en'],
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Layanan Linidepan',
                'itemListElement' => collect(config('site.services'))
                    ->map(fn (array $service): array => [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => $service['name'],
                            'description' => $service['description'],
                            'url' => route($service['route'], absolute: true),
                        ],
                    ])
                    ->all(),
            ],
        ];

        $website = [
            '@type' => 'WebSite',
            '@id' => $siteUrl.'#website',
            'url' => $siteUrl,
            'name' => $siteName,
            'description' => config('site.description'),
            'inLanguage' => 'id-ID',
            'publisher' => ['@id' => $siteUrl.'#studio'],
        ];

        $webpage = [
            '@type' => 'WebPage',
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => $seoTitleText,
            'description' => $seoDescriptionText,
            'isPartOf' => ['@id' => $siteUrl.'#website'],
            'about' => ['@id' => $siteUrl.'#studio'],
            'inLanguage' => 'id-ID',
            'primaryImageOfPage' => [
                '@type' => 'ImageObject',
                'url' => $seoImage,
            ],
        ];

        $structuredData = [
            // Dibangun sebagai '@' . 'context' karena Blade menganggap @context sebagai directive bawaan.
            '@' . 'context' => 'https://schema.org',
            '@graph' => $isErrorPage
                ? [$person, $studio, $website]
                : [$person, $studio, $website, $webpage],
        ];

        if (! $isErrorPage && count($crumbs) > 1) {
            $structuredData['@graph'][] = [
                '@type' => 'BreadcrumbList',
                '@id' => $canonical.'#breadcrumb',
                'itemListElement' => collect($crumbs)
                    ->values()
                    ->map(fn (array $crumb, int $index): array => [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'name' => $crumb['name'],
                        'item' => $crumb['url'],
                    ])
                    ->all(),
            ];
        }
    @endphp

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#15332D">
    <title>{!! $seoTitle !!}</title>
    <meta name="description" content="{!! $seoDescription !!}">
    <meta name="robots" content="{{ $seoRobots }}">
    <meta name="author" content="{{ $owner }}">
    @if (! $isErrorPage)
        <link rel="canonical" href="{{ $canonical }}">
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon"
      href="{{ asset('favicon.svg') }}?v=2"
      type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/og-linidepan.png') }}">
    <link rel="mask-icon" href="{{ asset('favicon.svg') }}" color="#15332D">

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $seoType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{!! $seoTitle !!}">
    <meta property="og:description" content="{!! $seoDescription !!}">
    @if (! $isErrorPage)
        <meta property="og:url" content="{{ $canonical }}">
    @endif
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $siteName }} — {{ config('site.tagline') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{!! $seoTitle !!}">
    <meta name="twitter:description" content="{!! $seoDescription !!}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <meta name="twitter:image:alt" content="{{ $siteName }} — {{ config('site.tagline') }}">

    <script type="application/ld+json">
        {!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

    @stack('head')

    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#main">Langsung ke konten</a>

    @include('partials.curtain')
    @include('partials.cursor')

    <div class="site">
        @include('partials.nav')

        <main id="main">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>
</body>
</html>
