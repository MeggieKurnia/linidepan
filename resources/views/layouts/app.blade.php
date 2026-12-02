<!DOCTYPE html>
<html lang="id" class="@yield('html_class')">
<head>
    @php
        $seoTitle = trim($__env->yieldContent('title', 'LiniDepan — Rekayasa Sistem & Otomasi AI di Lapangan Operasional'));
        $seoDescription = trim($__env->yieldContent('description', config('site.description')));
        $seoRobots = trim($__env->yieldContent('robots', 'index, follow, max-image-preview:large'));
        $seoImage = trim($__env->yieldContent('og_image', asset('images/og-linidepan.png')));
        $seoType = trim($__env->yieldContent('og_type', 'website'));
        $canonical = url()->current();
        $siteName = config('site.name');
        $siteUrl = url('/');
    @endphp

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#15332D">
    <title>{!! $seoTitle !!}</title>
    <meta name="description" content="{!! $seoDescription !!}">
    <meta name="robots" content="{{ $seoRobots }}">
    <meta name="author" content="{{ $siteName }}">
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
                    '@type' => 'Organization',
                    '@id' => $siteUrl.'#organization',
                    'name' => $siteName,
                    'url' => $siteUrl,
                    'logo' => asset('logo.png'),
                    'description' => config('site.description'),
                    'email' => config('site.email'),
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Jakarta',
                        'addressCountry' => 'ID',
                    ],
                    'sameAs' => collect(config('site.socials'))->pluck('url')->all(),
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $siteUrl.'#website',
                    'url' => $siteUrl,
                    'name' => $siteName,
                    'description' => config('site.description'),
                    'inLanguage' => 'id-ID',
                    'publisher' => ['@id' => $siteUrl.'#organization'],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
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
