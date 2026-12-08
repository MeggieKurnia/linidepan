<!DOCTYPE html>
<html lang="id" class="@yield('html_class')">
<head>
    @php
        $seoTitle = trim($__env->yieldContent('title', 'Linidepan — Software Developer Independen | Meggi Kurnia Putra'));
        $seoDescription = trim($__env->yieldContent('description', config('site.description')));
        $seoRobots = trim($__env->yieldContent('robots', 'index, follow, max-image-preview:large'));
        $seoImage = trim($__env->yieldContent('og_image', asset('images/og-linidepan.png')));
        $seoType = trim($__env->yieldContent('og_type', 'website'));
        $siteUrl = rtrim(config('site.website'), '/');
        $requestUri = request()->getRequestUri();
        $canonical = $siteUrl.($requestUri === '/' ? '/' : $requestUri);
        $siteName = config('site.name');
        $owner = config('site.owner');
        $role = config('site.role');
    @endphp

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#15332D">
    <title>{!! $seoTitle !!}</title>
    <meta name="description" content="{!! $seoDescription !!}">
    <meta name="robots" content="{{ $seoRobots }}">
    <meta name="author" content="{{ $owner }}">
    <link rel="canonical" href="{{ $canonical }}">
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
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $siteName }} — {{ config('site.tagline') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{!! $seoTitle !!}">
    <meta name="twitter:description" content="{!! $seoDescription !!}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Person',
                    '@id' => $siteUrl.'#person',
                    'name' => $owner,
                    'jobTitle' => $role,
                    'url' => $siteUrl,
                    'image' => asset('images/og-linidepan.png'),
                    'description' => config('site.description'),
                    'email' => config('site.email'),
                    'worksFor' => [
                        '@type' => 'Organization',
                        'name' => $siteName,
                        'url' => $siteUrl,
                    ],
                    'sameAs' => collect(config('site.socials'))->pluck('url')->all(),
                ],
                [
                    '@type' => 'ProfessionalService',
                    '@id' => $siteUrl.'#studio',
                    'name' => $siteName,
                    'url' => $siteUrl,
                    'logo' => asset('images/logo-lockup.svg'),
                    'description' => config('site.description'),
                    'email' => config('site.email'),
                    'founder' => ['@id' => $siteUrl.'#person'],
                    'areaServed' => 'ID',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Jakarta',
                        'addressCountry' => 'ID',
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $siteUrl.'#website',
                    'url' => $siteUrl,
                    'name' => $siteName,
                    'description' => config('site.description'),
                    'inLanguage' => 'id-ID',
                    'publisher' => ['@id' => $siteUrl.'#person'],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

    @stack('head')

    @if (config('services.captcha.site'))
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif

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
