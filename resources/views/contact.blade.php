@extends('layouts.app')

@section('title', 'Kontak — Diskusikan proyek Anda | Linidepan')
@section('description', 'Diskusikan proyek software Anda langsung dengan Meggi Kurnia Putra: web app, mobile app, modernisasi sistem, atau integrasi AI. Respons 1–2 hari kerja.')
@section('body_class', 'page-contact')

@php
    $contactFaqs = [
        ['q' => 'Apakah diskusi awal berbayar?', 'a' => 'Percakapan awal untuk memahami kebutuhan tidak dikenakan biaya. Jika Anda membutuhkan audit atau assessment yang lebih mendalam, saya akan menyampaikan lingkup dan bentuk kerjanya terlebih dahulu.'],
        ['q' => 'Apakah harus sudah punya brief lengkap?', 'a' => 'Tidak. Banyak pekerjaan dimulai dari masalah yang belum terstruktur. Saya membantu menyusun pemahaman bersama pada tahap awal.'],
        ['q' => 'Berapa lama waktu respons?', 'a' => 'Saya biasanya membalas dalam 1–2 hari kerja. Jika pesan Anda membutuhkan pengecekan tertentu, saya akan memberi tahu perkiraan waktu tindak lanjut.'],
        ['q' => 'Bisakah bekerja lintas kota atau negara?', 'a' => 'Bisa. Saya bekerja dengan klien dari berbagai lokasi melalui komunikasi rutin, demo milestone, dan dokumentasi yang jelas.'],
        ['q' => 'Apakah bisa bekerja dengan sistem yang sudah ada?', 'a' => 'Ya. Saya terbiasa bekerja dengan ERP, database, dan aplikasi lama. Pemetaan sistem menjadi bagian dari diskusi awal.'],
    ];

    $contactFaqSchema = [
        '@' . 'context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($contactFaqs)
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
        {!! json_encode($contactFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endpush

@section('content')
    <section class="page-hero page-hero--contact">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Kontak / 01</p>
                <span class="availability" data-reveal><i></i> Tersedia untuk proyek baru</span>
            </div>
            <div class="contact-hero-grid">
                <h1 class="page-hero__title" data-reveal>Mari mulai dari proyek <em>Anda.</em></h1>
                <div class="contact-hero-grid__aside" data-reveal>
                    <p>Tidak perlu proposal rapi atau brief sempurna. Ceritakan ide, masalah, atau sistem yang ingin dibangun—saya akan membantu menemukan langkah pertama yang masuk akal.</p>
                    <span class="contact-hero-grid__email"><a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a> <span aria-hidden="true">↗</span></span>
                </div>
            </div>
        </div>
    </section>

    <section class="section contact-main">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <x-section-label index="01" label="Hubungi saya" />
                    <div class="contact-info__block" data-reveal>
                        <span>Email</span>
                        <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
                        <p>Untuk proyek baru, kolaborasi, atau sekadar bertanya.</p>
                    </div>
                    <div class="contact-info__block" data-reveal>
                        <span>WhatsApp</span>
                        <a href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noreferrer">{{ config('site.phone') }}</a>
                        <p>Konsultasi gratis untuk membahas kebutuhan dan prioritas.</p>
                    </div>
                    <div class="contact-info__block" data-reveal>
                        <span>Jam kerja</span>
                        <p>{{ config('site.hours') }}</p>
                        <p class="contact-info__small">Saya membalas dalam 1–2 hari kerja.</p>
                    </div>

                    <div class="contact-map" data-reveal aria-hidden="true">
                        <div class="contact-map__grid"></div>
                        <span class="contact-map__ring"></span>
                        <span class="contact-map__label">Jakarta<br><small>06°12′S / 106°49′E</small></span>
                        <span class="contact-map__dot"></span>
                    </div>
                </div>

                <div class="contact-form-wrap" data-reveal>
                    <div class="contact-form-head">
                        <span class="eyebrow">Formulir konsultasi</span>
                        <span class="contact-form-head__step">01 / 01</span>
                    </div>

                    <div class="form-alert form-alert--success" role="status" tabindex="-1" data-form-alert="success" @if(! session('contact_status')) hidden @endif>
                        <span class="form-alert__icon" aria-hidden="true">✓</span>
                        <div>
                            <strong>Pesan terkirim.</strong>
                            <p data-form-alert-message>{{ session('contact_status') }}</p>
                        </div>
                    </div>

                    <div class="form-alert form-alert--error" role="alert" tabindex="-1" data-form-alert="error" @if(! $errors->any()) hidden @endif>
                        <span class="form-alert__icon" aria-hidden="true">!</span>
                        <div>
                            <strong>Ada beberapa hal yang perlu diperiksa.</strong>
                            <p data-form-alert-message>Periksa kembali kolom yang ditandai di bawah.</p>
                            <ul class="form-alert__list" data-form-alert-list @if(! $errors->any()) hidden @endif>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <x-contact-form :ajax="true" />

                </div>
            </div>
        </div>
    </section>

    <section class="section section--dark contact-after">
        <div class="container">
            <x-section-label index="02" label="Setelah ini" light />
            <div class="section-heading section-heading--split">
                <h2 data-reveal>Apa yang terjadi<br>setelah Anda <em>mengirim pesan.</em></h2>
                <p data-reveal>Saya tidak langsung mengirim proposal panjang. Saya mulai dengan memahami kebutuhan dan konteks bisnis Anda.</p>
            </div>
            <div class="contact-steps">
                <div class="contact-step" data-reveal>
                    <span>01</span>
                    <h3>Saya membaca</h3>
                    <p>Saya membaca pesan Anda dan menyiapkan pertanyaan awal tentang proses dan sistem.</p>
                </div>
                <div class="contact-step" data-reveal>
                    <span>02</span>
                    <h3>Diskusi awal</h3>
                    <p>Percakapan untuk memahami konteks, prioritas, kendala, dan tingkat kejelasan kebutuhan Anda.</p>
                </div>
                <div class="contact-step" data-reveal>
                    <span>03</span>
                    <h3>Langkah berikutnya</h3>
                    <p>Jika cocok, saya menyusun proposal dan ruang lingkup yang jelas. Jika belum, saya akan mengatakannya.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section contact-faq">
        <div class="container">
            <x-section-label index="03" label="Sebelum menghubungi" />
            <div class="faq-grid">
                <div class="faq-grid__head">
                    <h2 data-reveal>Beberapa hal<br>yang mungkin <em>membantu.</em></h2>
                </div>
                <div class="faq-grid__items" data-reveal>
                    <x-faq :items="$contactFaqs" />
                </div>
            </div>
        </div>
    </section>
@endsection
