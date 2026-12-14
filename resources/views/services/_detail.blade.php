@php
    $siteUrl = rtrim(config('site.website'), '/');
    $serviceUrl = $siteUrl.'/'.ltrim(request()->path(), '/');
    $serviceImage = $siteUrl.'/'.ltrim($image, '/');
    $serviceSchema = [
        '@' . 'context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $serviceName,
        'serviceType' => $serviceName,
        'description' => $lede,
        'url' => $serviceUrl,
        'image' => $serviceImage,
        'provider' => ['@id' => $siteUrl.'#studio'],
        'areaServed' => collect(config('site.area_served'))
            ->map(fn (string $area): array => [
                '@type' => $area === 'Indonesia' ? 'Country' : 'City',
                'name' => $area,
            ])
            ->all(),
        'mainEntityOfPage' => $serviceUrl,
    ];
    $serviceFaqSchema = [
        '@' . 'context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($faqs)
            ->map(fn (array $faq): array => [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ])
            ->all(),
    ];
@endphp

@push('head')
    <script type="application/ld+json">
        {!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode($serviceFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endpush

<section class="service-detail-hero" style="--service-accent: {{ $accent }}">
    <div class="container">
        <div class="page-hero__top">
            <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Layanan / {{ $number }} — {{ $eyebrow }}</p>
            <a class="page-hero__back" href="{{ route('services.index') }}" data-reveal>← Semua layanan</a>
        </div>

        <div class="service-detail-hero__grid">
            <div class="service-detail-hero__copy">
                <h1 class="service-detail-hero__title" data-reveal>{{ $titleLead }} <em>{{ $titleAccent }}</em></h1>
                <p class="service-detail-hero__lede" data-reveal>{{ $lede }}</p>
                <div class="service-detail-hero__actions" data-reveal>
                    <a class="btn btn--dark" href="{{ route('contact') }}" data-magnetic>
                        <span>Diskusikan kebutuhan</span>
                        <span class="btn__icon" aria-hidden="true">
                            <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3M5 3h8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </a>
                    <span class="service-detail-hero__from">Untuk {{ strtolower($for[0]) }} dan lainnya.</span>
                </div>
            </div>

            <div class="service-detail-hero__media" data-reveal data-tilt>
                <div class="service-detail-hero__media-frame">
                    <img src="{{ asset($image) }}" alt="{{ $imageAlt }}" width="1200" height="900" decoding="async" fetchpriority="high">
                </div>
                <span class="service-detail-hero__badge">{{ $eyebrow }}</span>
                <span class="service-detail-hero__note">Dirancang & dibangun<br>langsung oleh Linidepan</span>
            </div>
        </div>

        <div class="service-detail-hero__tags" data-reveal>
            @foreach($tags as $tag)
                <span>{{ $tag }}</span>
            @endforeach
        </div>
    </div>
</section>

<section class="section service-scope">
    <div class="container">
        <x-section-label index="01" label="Lingkup" />
        <div class="service-scope__intro">
            <h2 class="statement" data-reveal>{{ $statement }}</h2>
            <p data-reveal>{{ $statementText }}</p>
        </div>

        <div class="feature-grid">
            @foreach($features as $index => $feature)
                <article class="feature-card" data-reveal style="--delay: {{ $index * 0.05 }}s">
                    <span class="feature-card__num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ $feature['title'] }}</h3>
                    <p>{{ $feature['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section section--dark service-approach">
    <div class="container">
        <x-section-label index="02" label="Cara saya menjaga kualitas" light />
        <div class="service-approach__grid">
            <div class="service-approach__head">
                <h2 data-reveal>Detail yang<br><em>tidak dilewati.</em></h2>
                <p data-reveal>Kualitas bukan satu langkah besar di akhir. Ia hasil dari keputusan kecil yang dibuat konsisten sejak awal.</p>
                <a class="arrow-link arrow-link--light" href="{{ route('process') }}" data-reveal>
                    <span>Lihat proses lengkap</span>
                    <span class="arrow-link__circle" aria-hidden="true">↗</span>
                </a>
            </div>
            <div class="service-approach__steps">
                @foreach($approach as $index => $step)
                    <div class="approach-step" data-reveal>
                        <span class="approach-step__num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section service-fit">
    <div class="container">
        <x-section-label index="03" label="Cocok untuk" />
        <div class="service-fit__grid">
            <h2 data-reveal>Kalau Anda mengenali salah satu dari ini, Anda mungkin cocok <em>bekerja dengan saya.</em></h2>
            <div class="service-fit__list">
                @foreach($for as $index => $item)
                    <div class="fit-item" data-reveal>
                        <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <p>{{ $item }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section section--related">
    <div class="container">
        <x-section-label index="04" label="Karya terkait" />
        <div class="section-heading section-heading--split">
            <h2 data-reveal>Contoh bagaimana<br>saya <em>menerapkannya.</em></h2>
            <a class="arrow-link" href="{{ route('work.index') }}" data-reveal>
                <span>Semua karya</span>
                <span class="arrow-link__circle" aria-hidden="true">↗</span>
            </a>
        </div>
        <div class="work-grid work-grid--two">
            @foreach($projectSlugs as $slug)
                <x-work-card :project="config('site.projects.'.$slug)" :index="str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)" />
            @endforeach
        </div>
    </div>
</section>

<section class="section service-faq">
    <div class="container">
        <x-section-label index="05" label="Pertanyaan" />
        <div class="faq-grid">
            <div class="faq-grid__head">
                <h2 data-reveal>Sebelum kita<br><em>mulai.</em></h2>
                <p data-reveal>Beberapa hal yang sering ingin diketahui sebelum sesi pertama.</p>
                <a class="text-link" href="mailto:{{ config('site.email') }}">Masih ada pertanyaan? <span aria-hidden="true">↗</span></a>
            </div>
            <div class="faq-grid__items" data-reveal>
                <x-faq :items="$faqs" />
            </div>
        </div>
    </div>
</section>

<x-cta
    eyebrow="Satu langkah kecil"
    :title="$ctaTitle"
    :text="$ctaText"
    label="Diskusikan Proyek Anda"
/>
