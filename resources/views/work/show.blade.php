@extends('layouts.app')

@php
    $projectKeys = array_keys($projects);
    $currentIndex = array_search($project['slug'], $projectKeys, true);
    $nextProject = $projects[$projectKeys[($currentIndex + 1) % count($projectKeys)]];
    $serviceCatalog = collect(config('site.services'))->keyBy('route');
    $relatedServices = collect($project['related_services'] ?? [])
        ->map(fn (string $route): mixed => $serviceCatalog->get($route))
        ->filter()
        ->values();
@endphp

@section('title', $project['name'].' — Skenario Ilustratif | Linidepan')
@section('description', str()->limit($project['summary'], 155, '…'))
@section('body_class', 'page-case-study')

@section('content')
    <header class="case-hero" style="--case-accent: {{ $project['accent'] }}">
        <div class="container">
            <div class="case-hero__top">
                <a class="case-hero__back" href="{{ route('work.index') }}" data-reveal>← Semua skenario</a>
                <span class="case-hero__meta" data-reveal>{{ $project['category'] }} / Skenario Ilustratif</span>
            </div>

            <div class="case-hero__title-row">
                <h1 class="case-hero__title" data-reveal>{{ $project['name'] }}</h1>
                <span class="case-hero__mark" aria-hidden="true">{{ strtoupper(substr($project['name'], 0, 1)) }}</span>
            </div>

            <div class="case-hero__intro">
                <h2 data-reveal>{{ $project['descriptor'] }}</h2>
                <p data-reveal>{{ $project['summary'] }}</p>
            </div>

            <div class="case-hero__meta-grid" data-reveal>
                <div>
                    <span>Industri</span>
                    <strong>{{ $project['category'] }}</strong>
                </div>
                <div>
                    <span>Status</span>
                    <strong>Skenario Ilustratif</strong>
                </div>
                <div class="case-hero__services">
                    <span>Lingkup</span>
                    <strong>{{ implode(' · ', $project['services']) }}</strong>
                </div>
                <span class="case-hero__scroll">Gulir untuk membaca <i aria-hidden="true"></i></span>
            </div>
        </div>

        <div class="case-cover" data-reveal>
            <div class="container">
                <div class="case-cover__frame" data-tilt>
                    <img src="{{ asset($project['image']) }}" alt="Ilustrasi skenario {{ $project['name'] }} — {{ $project['descriptor'] }}" width="1200" height="900" decoding="async" fetchpriority="high">
                    <div class="case-cover__badge">Skenario Ilustratif</div>
                </div>
            </div>
        </div>
    </header>

    <x-marquee
        :items="[$project['name'], $project['category'], 'Skenario Ilustratif', 'Operational engineering']"
        class="marquee--case"
    />

    <section class="section case-context">
        <div class="container">
            <x-section-label index="01" label="Konteks" />
            <div class="case-context__grid">
                <div class="case-context__headline">
                    <p class="eyebrow">Titik awal</p>
                    <h2 data-reveal>Masalah yang perlu <em>dipahami.</em></h2>
                </div>
                <div class="case-context__body">
                    <p class="case-context__challenge" data-reveal>{{ $project['challenge'] }}</p>

                    <div class="proof-block" data-reveal>
                        <span>Proses yang berjalan</span>
                        <ul class="fde-step__list">
                            @foreach($project['existing_process'] as $process)
                                <li>{{ $process }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="proof-block" data-reveal>
                        <span>Hambatan utama</span>
                        <p>{{ $project['bottleneck'] }}</p>
                    </div>

                    <div class="case-facts" data-reveal>
                        @foreach($project['facts'] as $fact)
                            <div class="case-fact">
                                <span>{{ $fact['label'] }}</span>
                                <strong>{{ $fact['value'] }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--dark case-approach">
        <div class="container">
            <x-section-label index="02" label="Solusi &amp; pendekatan" light />
            <div class="section-heading section-heading--split">
                <h2 data-reveal>Solusi yang <em>diusulkan.</em></h2>
                <p data-reveal>{{ $project['solution'] }}</p>
            </div>

            <div class="case-approach__list">
                @foreach($project['approach'] as $index => $step)
                    <article class="case-approach__item" data-reveal>
                        <span class="case-approach__num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                        <span class="case-approach__line" aria-hidden="true"></span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section case-gallery-section">
        <div class="container">
            <x-section-label index="03" label="Implementasi &amp; teknologi" />
            <div class="case-gallery">
                <div class="case-gallery__sticky" data-reveal>
                    <p class="eyebrow">Teknologi yang terlibat.</p>
                    <h2>Dirancang untuk terhubung dengan <em>sistem yang ada.</em></h2>
                    <p>Solusi tidak dibangun sebagai pulau baru. Saya menyesuaikan pendekatan dengan sistem, data, dan proses yang sudah berjalan di perusahaan.</p>
                    <ul class="case-gallery__list">
                        @foreach($project['technology'] as $tech)
                            <li>{{ $tech }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="case-gallery__media" data-reveal>
                    <div class="case-gallery__image case-gallery__image--main">
                        <img src="{{ asset($project['image']) }}" alt="Ilustrasi solusi {{ $project['name'] }}" width="1200" height="900" loading="lazy" decoding="async">
                    </div>
                    <div class="case-gallery__caption">
                        <span>Skenario Ilustratif</span>
                        <p>Ilustrasi alur dan solusi {{ $project['name'] }}. Bukan representasi klien aktual.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section case-outcome">
        <div class="container">
            <x-section-label index="04" label="Dampak bisnis" />
            <div class="case-outcome__grid">
                <span class="case-outcome__quote-mark" aria-hidden="true">“</span>
                <div>
                    <p class="case-outcome__lead" data-reveal>{{ $project['outcome'] }}</p>
                    <div class="case-outcome__note" data-reveal>
                        <span>Placeholder</span>
                        <p>Angka penghematan, persentase efisiensi, dan testimoni tidak ditampilkan karena belum tersedia data yang terverifikasi. Bagian ini akan diperbarui setelah implementasi dan persetujuan publikasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($relatedServices->isNotEmpty())
        <section class="section case-related">
            <div class="container">
                <x-section-label index="05" label="Layanan terkait" />
                <div class="section-heading section-heading--split">
                    <h2 data-reveal>Layanan yang mendukung skenario ini.</h2>
                    <p data-reveal>Skenario ini menggambarkan pendekatan yang bisa diterapkan melalui layanan berikut.</p>
                </div>
                <div class="case-related__links" data-reveal>
                    @foreach($relatedServices as $service)
                        <a class="text-link" href="{{ route($service['route']) }}">{{ $service['name'] }} <span aria-hidden="true">→</span></a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="next-project" style="--case-accent: {{ $project['accent'] }}">
        <div class="container">
            <span class="next-project__label">Skenario berikutnya</span>
            <a class="next-project__link" href="{{ route('work.'.$nextProject['slug']) }}" data-cursor="Lanjut">
                <span class="next-project__name">{{ $nextProject['name'] }}</span>
                <span class="next-project__arrow" aria-hidden="true">↗</span>
                <span class="next-project__desc">{{ $nextProject['descriptor'] }}</span>
            </a>
        </div>
    </section>

    <x-cta
        eyebrow="Punya masalah serupa?"
        title="Setiap perbaikan operasional dimulai dari pemahaman yang jujur."
        text="Bawa kondisi proses Anda, bukan hanya daftar fitur. Saya akan membantu melihat pendekatan teknologi yang paling masuk akal."
        label="Diskusikan Kebutuhan Anda"
    />
@endsection
