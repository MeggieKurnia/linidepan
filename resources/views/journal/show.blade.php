@extends('layouts.app')

@php
    $articleKeys = array_keys($articles);
    $currentArticleIndex = array_search($article['slug'], $articleKeys, true);
    $nextArticle = $articles[$articleKeys[($currentArticleIndex + 1) % count($articleKeys)]];
    $monthNumbers = ['Jan' => '01', 'Feb' => '02', 'Mar' => '03', 'Apr' => '04', 'Mei' => '05', 'Jun' => '06', 'Jul' => '07', 'Agu' => '08', 'Sep' => '09', 'Okt' => '10', 'Nov' => '11', 'Des' => '12'];
    [$day, $month, $year] = explode(' ', $article['date']);
    $articleDate = $year.'-'.($monthNumbers[$month] ?? '01').'-'.str_pad($day, 2, '0', STR_PAD_LEFT);
    $siteUrl = rtrim(config('site.website'), '/');
    $articleUrl = $siteUrl.'/journal/'.$article['slug'];
    $articleImage = $siteUrl.'/images/og-linidepan.png';
    $articleSchema = [
        '@' . 'context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article['title'],
        'description' => $article['excerpt'],
        'datePublished' => $articleDate,
        'dateModified' => $articleDate,
        'inLanguage' => 'id-ID',
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $articleUrl,
        ],
        'image' => [$articleImage],
        'author' => [
            '@type' => 'Person',
            'name' => config('site.owner'),
            'url' => $siteUrl.'/tentang',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => config('site.name'),
            'url' => $siteUrl,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $siteUrl.'/images/logo.svg',
            ],
        ],
    ];

    $serviceCatalog = collect(config('site.services'))->keyBy('route');
    $relatedServices = collect($article['related_services'] ?? [])
        ->map(fn (string $route): mixed => $serviceCatalog->get($route))
        ->filter()
        ->values();
@endphp

@php
    $articleSeoTitle = $article['seo_title'] ?? ($article['title'].' | Journal Linidepan');
@endphp
@section('title', $articleSeoTitle)
@section('description', $article['excerpt'])
@section('body_class', 'page-article')
@section('og_type', 'article')

@push('head')
    <script type="application/ld+json">
        {!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endpush

@section('content')
    <div class="reading-progress" aria-hidden="true"><span data-reading-progress></span></div>

    <header class="article-hero">
        <div class="container">
            <div class="article-hero__top">
                <a class="article-hero__back" href="{{ route('journal.index') }}" data-reveal>← Semua catatan</a>
                <div class="article-hero__meta" data-reveal>
                    <span>{{ $article['category'] }}</span>
                    <span>{{ $article['date'] }}</span>
                    <span>{{ $article['read'] }} baca</span>
                </div>
            </div>

            <h1 class="article-hero__title" data-reveal>{{ $article['title'] }}</h1>
            <p class="article-hero__excerpt" data-reveal>{{ $article['excerpt'] }}</p>

            <div class="article-hero__art journal-art--{{ $article['tone'] }}" data-reveal>
                <x-journal-artwork :slug="$article['slug']" class="article-hero__artwork" />
                <span class="article-hero__art-label">Linidepan Journal — {{ $article['category'] }}</span>
            </div>
        </div>
    </header>

    <section class="article-section">
        <div class="container article-layout">
            <aside class="article-aside">
                <div class="article-aside__sticky">
                    <p class="article-aside__label">Dalam catatan ini</p>
                    <nav class="article-toc" aria-label="Daftar isi">
                        @foreach($article['sections'] as $section)
                            <a href="#{{ str()->slug($section['heading']) }}" data-toc-link>{{ $section['heading'] }}</a>
                        @endforeach
                    </nav>
                    <div class="article-share">
                        <span>Bagikan</span>
                        <a href="mailto:?subject={{ rawurlencode($article['title']) }}&body={{ rawurlencode(url()->current()) }}">Email</a>
                        <button type="button" data-copy-link>Salin tautan</button>
                    </div>
                </div>
            </aside>

            <article class="article-body">
                <p class="article-lede" data-reveal>{{ $article['intro'] }}</p>

                @foreach($article['sections'] as $section)
                    <section class="article-block" id="{{ str()->slug($section['heading']) }}" data-article-section data-reveal>
                        <h2>{{ $section['heading'] }}</h2>
                        @foreach($section['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach

                        @if(!empty($section['list']))
                            <x-article-list :items="$section['list']['items']" :ordered="($section['list']['type'] ?? 'ul') === 'ol'" />
                        @endif

                        @foreach($section['subsections'] ?? [] as $subsection)
                            <h3>{{ $subsection['heading'] }}</h3>
                            @foreach($subsection['paragraphs'] ?? [] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach

                            @if(!empty($subsection['list']))
                                <x-article-list :items="$subsection['list']['items']" :ordered="($subsection['list']['type'] ?? 'ul') === 'ol'" />
                            @endif

                            @foreach($subsection['after'] ?? [] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        @endforeach

                        @if(isset($section['table']))
                            <div class="article-table-wrap" data-reveal>
                                <table class="article-table">
                                    <caption>{{ $section['table']['caption'] }}</caption>
                                    <thead>
                                        <tr>
                                            @foreach($section['table']['columns'] as $column)
                                                <th scope="col">{{ $column }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($section['table']['rows'] as $row)
                                            <tr>
                                                @foreach($row as $cell)
                                                    <td>{{ $cell }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        @foreach($section['after'] ?? [] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach

                        @if(!empty($section['links']))
                            <p class="article-links">
                                @foreach($section['links'] as $link)
                                    <a class="text-link" href="{{ route($link['route']) }}">{{ $link['label'] }} <span aria-hidden="true">→</span></a>
                                @endforeach
                            </p>
                        @endif
                    </section>

                    @if($loop->iteration === 2)
                        <blockquote class="article-pullquote" data-reveal>
                            <span>“</span>
                            <p>{{ $article['quote'] }}</p>
                        </blockquote>
                    @endif
                @endforeach

                <footer class="article-footer" data-reveal>
                    <div class="article-footer__author">
                        <img src="{{ asset('images/logo.svg') }}" alt="" width="42" height="42">
                        <div>
                            <span>Ditulis oleh</span>
                            <strong>Meggi Kurnia Putra</strong>
                        </div>
                    </div>
                    <p>Catatan ini lahir dari pekerjaan saya sehari-hari. Jika ada bagian yang ingin didiskusikan, kirimkan pesan lewat email.</p>
                </footer>

                @if($relatedServices->isNotEmpty())
                    <aside class="article-related" data-reveal>
                        <span class="article-related__label">Layanan terkait</span>
                        <div class="article-related__links">
                            @foreach($relatedServices as $service)
                                <a class="text-link" href="{{ route($service['route']) }}">{{ $service['name'] }} <span aria-hidden="true">→</span></a>
                            @endforeach
                        </div>
                    </aside>
                @endif
            </article>
        </div>
    </section>

    <section class="next-article">
        <div class="container">
            <span class="next-project__label">Catatan berikutnya</span>
            <a class="next-article__link" href="{{ route('journal.'.$nextArticle['slug']) }}" data-cursor="Baca">
                <span class="next-article__category">{{ $nextArticle['category'] }}</span>
                <span class="next-article__title">{{ $nextArticle['title'] }}</span>
                <span class="next-article__arrow" aria-hidden="true">↗</span>
            </a>
        </div>
    </section>

    <x-cta
        :eyebrow="$article['cta']['eyebrow'] ?? 'Mari berdiskusi'"
        :title="$article['cta']['title'] ?? 'Ada masalah produk yang sedang Anda pikirkan?'"
        :text="$article['cta']['text'] ?? 'Kadang percakapan tiga puluh menit sudah cukup untuk menemukan arah yang lebih jelas.'"
        :label="$article['cta']['label'] ?? 'Hubungi saya'"
    />
@endsection
