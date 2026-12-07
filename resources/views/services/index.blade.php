@extends('layouts.app')

@section('title', 'Layanan — Web, Mobile, Modernisasi & AI | Linidepan')
@section('description', 'Layanan Linidepan: custom web application dan sistem internal, aplikasi mobile Flutter, modernisasi sistem dan bug fixing, serta integrasi AI workflow dan otomasi.')
@section('body_class', 'page-services')

@section('content')
    <section class="page-hero page-hero--services">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Layanan</p>
                <span class="page-hero__meta" data-reveal>Dikerjakan langsung oleh developer</span>
            </div>
            <div class="page-hero__title-wrap page-hero__title-wrap--wide">
                <h1 class="page-hero__title" data-reveal>Layanan yang dikerjakan <em>langsung oleh saya.</em></h1>
                <p class="page-hero__lede page-hero__lede--right" data-reveal>Saya tidak menjual daftar teknologi. Saya membantu memilih pendekatan yang paling masuk akal untuk proses, sistem, dan data yang sudah Anda miliki.</p>
            </div>
            <div class="service-index-strip" data-reveal>
                <a href="#web-application">01 — Web application</a>
                <a href="#mobile-app">02 — Mobile app</a>
                <a href="#modernization">03 — Modernisasi</a>
                <a href="#ai-workflow">04 — AI workflow</a>
            </div>
        </div>
    </section>

    <section class="section section--service-intro">
        <div class="container">
            <x-section-label index="01" label="Pendekatan" />
            <div class="service-intro-grid">
                <div>
                    <p class="eyebrow">Bukan daftar fitur.</p>
                    <h2 class="statement" data-reveal>Setiap layanan dimulai dari pertanyaan yang <em>sama:</em> masalah apa yang harus diselesaikan?</h2>
                </div>
                <div class="service-intro-grid__aside" data-reveal>
                    <p>Web, mobile, modernisasi, atau AI hanyalah cara. Yang menentukan adalah perubahan yang ingin dicapai: pekerjaan lebih ringan, data lebih akurat, atau keputusan lebih cepat.</p>
                    <p>Karena itu saya memetakan proses dan sistem terlebih dahulu, lalu memilih solusi yang paling sesuai—bukan sebaliknya.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section service-deep-dives">
        <div class="container">
            <x-section-label index="02" label="Empat layanan utama" />

            <article class="service-dive" id="web-application" data-reveal>
                <div class="service-dive__index">01</div>
                <div class="service-dive__content">
                    <p class="eyebrow">Custom Web Application</p>
                    <h2>Sistem internal yang mengikuti <em>cara kerja tim.</em></h2>
                    <p>Untuk proses yang tidak lagi cukup ditangani spreadsheet. Saya membangun ERP ringan, dashboard operasional, portal bisnis, dan API menggunakan Laravel, Node.js, Angular, React, serta PostgreSQL atau MySQL.</p>
                    <div class="service-dive__tags">
                        <span>Laravel</span><span>Node.js</span><span>Angular &amp; React</span><span>PostgreSQL / MySQL</span>
                    </div>
                    <a class="btn btn--outline" href="{{ route('services.web') }}" data-magnetic>
                        <span>Lihat layanan web</span>
                        <span class="btn__icon" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="service-dive__media">
                    <img src="{{ asset('images/work/nadi.svg') }}" alt="Ilustrasi custom web application dan sistem internal" loading="lazy">
                </div>
            </article>

            <article class="service-dive service-dive--reverse" id="mobile-app" data-reveal>
                <div class="service-dive__index">02</div>
                <div class="service-dive__content">
                    <p class="eyebrow">Mobile App Development</p>
                    <h2>Aplikasi Android &amp; iOS dari <em>satu basis kode.</em></h2>
                    <p>Aplikasi lintas platform yang cepat dan stabil menggunakan Flutter. Cocok untuk kebutuhan lapangan, operasional, dan layanan pelanggan—termasuk integrasi REST API serta alur offline maupun realtime.</p>
                    <div class="service-dive__tags">
                        <span>Flutter</span><span>Android &amp; iOS</span><span>REST API</span><span>Offline / realtime</span>
                    </div>
                    <a class="btn btn--outline" href="{{ route('services.mobile') }}" data-magnetic>
                        <span>Lihat layanan mobile</span>
                        <span class="btn__icon" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="service-dive__media">
                    <img src="{{ asset('images/work/arka.svg') }}" alt="Ilustrasi aplikasi mobile Android dan iOS dengan Flutter" loading="lazy">
                </div>
            </article>

            <article class="service-dive" id="modernization" data-reveal>
                <div class="service-dive__index">03</div>
                <div class="service-dive__content">
                    <p class="eyebrow">System Modernization &amp; Bug Fixing</p>
                    <h2>Membenahi sistem yang sudah <em>berjalan.</em></h2>
                    <p>Tidak semua masalah butuh aplikasi baru. Saya menangani audit performa database, migrasi sistem legacy, optimasi server, dan perbaikan fitur kritis pada aplikasi yang sudah dipakai.</p>
                    <div class="service-dive__tags">
                        <span>Audit database</span><span>Migrasi legacy</span><span>Optimasi server</span><span>Bug fixing</span>
                    </div>
                    <a class="btn btn--outline" href="{{ route('services.system') }}" data-magnetic>
                        <span>Lihat modernisasi</span>
                        <span class="btn__icon" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="service-dive__media">
                    <img src="{{ asset('images/work/rangkai.svg') }}" alt="Ilustrasi modernisasi sistem dan perbaikan bug" loading="lazy">
                </div>
            </article>

            <article class="service-dive service-dive--reverse" id="ai-workflow" data-reveal>
                <div class="service-dive__index">04</div>
                <div class="service-dive__content">
                    <p class="eyebrow">AI Workflow &amp; Automation</p>
                    <h2>AI yang masuk akal ke dalam <em>alur kerja.</em></h2>
                    <p>Integrasi LLM API, otomatisasi pengolahan data, dan asisten cerdas yang membantu tim bekerja lebih cepat—dengan kontrol kualitas dan jalur review manusia tetap terjaga.</p>
                    <div class="service-dive__tags">
                        <span>LLM API</span><span>Otomatisasi data</span><span>Asisten cerdas</span><span>Human-in-the-loop</span>
                    </div>
                    <a class="btn btn--outline" href="{{ route('services.ai') }}" data-magnetic>
                        <span>Lihat layanan AI</span>
                        <span class="btn__icon" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="service-dive__media">
                    <img src="{{ asset('images/work/luma.svg') }}" alt="Ilustrasi integrasi AI workflow dan otomasi" loading="lazy">
                </div>
            </article>
        </div>
    </section>

    <section class="section section--dark engagement-section">
        <div class="container">
            <x-section-label index="03" label="Cara bekerja sama" light />
            <div class="section-heading section-heading--split">
                <h2 data-reveal>Tiga model kerja sama yang <em>jelas.</em></h2>
                <p data-reveal>Bentuk kerja sama disesuaikan dengan tingkat kejelasan kebutuhan dan kondisi sistem Anda.</p>
            </div>

            <div class="engagement-grid">
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">01</span>
                    <p class="eyebrow eyebrow--light">Sebelum membangun</p>
                    <h3>Konsultasi &amp; Technical Audit</h3>
                    <p>Penilaian arsitektur, performa, dan kualitas kode untuk menemukan hambatan serta prioritas perbaikan.</p>
                    <ul><li>Review arsitektur</li><li>Audit database &amp; server</li><li>Rekomendasi prioritas</li></ul>
                </article>
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">02</span>
                    <p class="eyebrow eyebrow--light">Untuk ruang lingkup yang jelas</p>
                    <h3>Proyek Berbasis Milestone</h3>
                    <p>Pengembangan web, mobile, atau integrasi dengan rincian fitur, timeline, dan biaya yang disepakati.</p>
                    <ul><li>Ruang lingkup terukur</li><li>Sprint &amp; demo rutin</li><li>Serah terima penuh</li></ul>
                </article>
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">03</span>
                    <p class="eyebrow eyebrow--light">Untuk sistem yang berjalan</p>
                    <h3>Retainer &amp; Pendampingan</h3>
                    <p>Perawatan, perbaikan, dan pengembangan berkelanjutan untuk sistem yang sudah dipakai.</p>
                    <ul><li>Maintenance &amp; bug fixing</li><li>Monitoring performa</li><li>Pengembangan bertahap</li></ul>
                </article>
            </div>
        </div>
    </section>

    <section class="section faq-section">
        <div class="container">
            <x-section-label index="04" label="Pertanyaan" />
            <div class="faq-grid">
                <div class="faq-grid__head">
                    <h2 data-reveal>Hal yang sering <em>ditanyakan.</em></h2>
                    <p data-reveal>Belum menemukan jawabannya? Kirimkan pertanyaan Anda lewat email—saya senang berbincang.</p>
                    <a class="text-link" href="mailto:{{ config('site.email') }}">Tulis ke {{ config('site.email') }} <span aria-hidden="true">↗</span></a>
                </div>
                <div class="faq-grid__items" data-reveal>
                    <x-faq :items="[
                        ['q' => 'Bagaimana menentukan layanan yang tepat?', 'a' => 'Saya memulai dengan memahami proses dan sistem yang ada. Dari situ saya menentukan apakah masalahnya lebih tepat diselesaikan dengan web app, mobile app, modernisasi, atau integrasi AI.'],
                        ['q' => 'Apakah bisa terhubung dengan ERP yang sudah berjalan?', 'a' => 'Bisa. Saya memetakan struktur data dan akses yang tersedia, lalu menentukan pendekatan integrasi yang sesuai dengan kondisi sistem.'],
                        ['q' => 'Apakah harus mengganti sistem lama?', 'a' => 'Tidak selalu. Banyak kasus lebih efektif diselesaikan dengan perbaikan dan lapisan integrasi yang membuat sistem lama dan baru bisa bekerja berdampingan.'],
                        ['q' => 'Apakah aplikasi mobile dibuat native atau cross-platform?', 'a' => 'Saya menggunakan Flutter untuk Android dan iOS dari satu basis kode. Pendekatan ini cepat, konsisten, dan tetap bisa mengakses fitur perangkat yang dibutuhkan.'],
                        ['q' => 'Bagaimana dengan keamanan dan hak akses?', 'a' => 'Keamanan, peran pengguna, dan jejak audit dipertimbangkan sejak perancangan, terutama untuk sistem yang menyentuh data operasional dan keuangan.'],
                    ]" />
                </div>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Siap mendiskusikan solusi?"
        title="Ceritakan masalah yang paling menghambat bisnis Anda."
        text="Saya akan membantu memetakan pendekatan yang paling masuk akal—tanpa memaksakan solusi yang belum tentu dibutuhkan."
        label="Diskusikan Proyek Anda"
    />
@endsection
