@extends('layouts.app')

@php
    $projectKeys = array_keys($projects);
    $currentIndex = array_search($project['slug'], $projectKeys, true);
    $nextProject = $projects[$projectKeys[($currentIndex + 1) % count($projectKeys)]];
@endphp

@section('title', $project['name'].' — '.$project['descriptor'].' | LiniDepan')
@section('description', $project['summary'])
@section('body_class', 'page-case-study')

@section('content')
    <header class="case-hero" style="--case-accent: {{ $project['accent'] }}">
        <div class="container">
            <div class="case-hero__top">
                <a class="case-hero__back" href="{{ route('work.index') }}" data-reveal>← Semua karya</a>
                <span class="case-hero__meta" data-reveal>{{ $project['category'] }} / {{ $project['year'] }}</span>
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
                    <span>Client</span>
                    <strong>{{ $project['client'] }}</strong>
                </div>
                <div>
                    <span>Tahun</span>
                    <strong>{{ $project['year'] }}</strong>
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
                    <img src="{{ asset($project['image']) }}" alt="Visual utama proyek {{ $project['name'] }} — {{ $project['descriptor'] }}" width="1200" height="900">
                    <div class="case-cover__badge">{{ $project['category'] }}</div>
                </div>
            </div>
        </div>
    </header>

    <x-marquee
        :items="[$project['name'], $project['descriptor'], $project['category'], $project['year']]"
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
            <x-section-label index="02" label="Pendekatan" light />
            <div class="section-heading section-heading--split">
                <h2 data-reveal>Keputusan yang<br>kami <em>jaga.</em></h2>
                <p data-reveal>Setiap proyek punya kompromi. Yang penting adalah tahu alasan di baliknya dan memastikan alasan itu tetap hidup sampai produksi.</p>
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
            <x-section-label index="03" label="Detail" />
            <div class="case-gallery">
                <div class="case-gallery__sticky" data-reveal>
                    <p class="eyebrow">Satu produk, banyak momen.</p>
                    <h2>Dirancang untuk terasa <em>wajar.</em></h2>
                    <p>Kami tidak hanya memikirkan layar yang terlihat di presentasi. Kami memikirkan momen ketika produk dipakai sambil berjalan, terburu-buru, atau dalam keadaan tidak sempurna.</p>
                    <ul class="case-gallery__list">
                        @foreach($project['services'] as $service)
                            <li>{{ $service }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="case-gallery__media" data-reveal>
                    <div class="case-gallery__image case-gallery__image--main">
                        <img src="{{ asset($project['image']) }}" alt="Detail antarmuka {{ $project['name'] }}" loading="lazy">
                    </div>
                    <div class="case-gallery__caption">
                        <span>{{ $project['year'] }}</span>
                        <p>Antarmuka {{ $project['name'] }} — dirancang dan dibangun oleh LiniDepan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section case-outcome">
        <div class="container">
            <x-section-label index="04" label="Hasil" />
            <div class="case-outcome__grid">
                <span class="case-outcome__quote-mark" aria-hidden="true">“</span>
                <div>
                    <p class="case-outcome__lead" data-reveal>{{ $project['outcome'] }}</p>
                    <div class="case-outcome__note" data-reveal>
                        <span>Catatan studio</span>
                        <p>Kami mengukur keberhasilan bukan hanya dari peluncuran, tetapi dari seberapa tenang tim dapat merawat produk setelahnya.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="next-project" style="--case-accent: {{ $project['accent'] }}">
        <div class="container">
            <span class="next-project__label">Proyek berikutnya</span>
            <a class="next-project__link" href="{{ route('work.'.$nextProject['slug']) }}" data-cursor="Lanjut">
                <span class="next-project__name">{{ $nextProject['name'] }}</span>
                <span class="next-project__arrow" aria-hidden="true">↗</span>
                <span class="next-project__desc">{{ $nextProject['descriptor'] }}</span>
            </a>
        </div>
    </section>

    <x-cta
        eyebrow="Punya cerita serupa?"
        title="Setiap produk dimulai dari percakapan yang jujur."
        text="Bawa masalahnya, bukan hanya solusinya. Kami akan membantu melihat dari sudut yang mungkin belum terpikirkan."
        label="Mulai percakapan"
    />
@endsection
