@extends('layouts.app')

@section('title', 'Kontak — Diskusikan proyek Anda | Linidepan')
@section('description', 'Ceritakan proyek atau masalah yang ingin diselesaikan. Hubungi Meggi Kurnia Putra di Linidepan untuk diskusi langsung mengenai web app, mobile app, modernisasi sistem, atau integrasi AI.')
@section('body_class', 'page-contact')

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

                    <form class="contact-form" action="{{ route('contact.send') }}" method="POST" data-contact-form>
                        @csrf
                        <div class="form-row">
                            <div class="field {{ $errors->has('name') ? 'has-error' : '' }}">
                                <label for="name">Nama <span>*</span></label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="80" required placeholder="Nama Anda" @error('name') aria-invalid="true" @enderror>
                                <span class="field__error" data-field-error="name" @if(! $errors->has('name')) hidden @endif>{{ $errors->first('name') }}</span>
                            </div>
                            <div class="field {{ $errors->has('email') ? 'has-error' : '' }}">
                                <label for="email">Email <span>*</span></label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="120" required placeholder="nama@perusahaan.com" @error('email') aria-invalid="true" @enderror>
                                <span class="field__error" data-field-error="email" @if(! $errors->has('email')) hidden @endif>{{ $errors->first('email') }}</span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="field {{ $errors->has('company') ? 'has-error' : '' }}">
                                <label for="company">Perusahaan <span class="field__optional">(opsional)</span></label>
                                <input id="company" name="company" type="text" value="{{ old('company') }}" autocomplete="organization" maxlength="100" placeholder="Nama perusahaan atau brand" @error('company') aria-invalid="true" @enderror>
                                <span class="field__error" data-field-error="company" @if(! $errors->has('company')) hidden @endif>{{ $errors->first('company') }}</span>
                            </div>
                            <div class="field {{ $errors->has('service') ? 'has-error' : '' }}">
                                <label for="service">Yang Anda butuhkan <span>*</span></label>
                                <div class="select-wrap">
                                    <select id="service" name="service" required @error('service') aria-invalid="true" @enderror>
                                        <option value="" disabled {{ old('service') ? '' : 'selected' }}>Pilih kebutuhan</option>
                                        @foreach(['Custom web application', 'Mobile app development', 'System modernization & bug fixing', 'AI workflow & automation', 'Konsultasi / technical audit', 'Belum tahu, ingin berdiskusi'] as $service)
                                            <option value="{{ $service }}" {{ old('service') === $service ? 'selected' : '' }}>{{ $service }}</option>
                                        @endforeach
                                    </select>
                                    <span aria-hidden="true">↓</span>
                                </div>
                                <span class="field__error" data-field-error="service" @if(! $errors->has('service')) hidden @endif>{{ $errors->first('service') }}</span>
                            </div>
                        </div>

                        <div class="field {{ $errors->has('message') ? 'has-error' : '' }}">
                            <label for="message">Ceritakan proyek atau masalah Anda <span>*</span></label>
                            <textarea id="message" name="message" rows="6" minlength="20" maxlength="3000" required placeholder="Apa yang ingin dibangun atau diperbaiki? Sistem apa yang dipakai? Apa dampaknya pada tim atau bisnis?" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                            <span class="field__error" data-field-error="message" @if(! $errors->has('message')) hidden @endif>{{ $errors->first('message') }}</span>
                        </div>

                        <div class="contact-form__foot">
                            <p>Dengan mengirim formulir ini, Anda setuju saya menggunakan informasi tersebut untuk membalas pesan Anda.</p>
                            <button class="btn btn--dark btn--submit" type="submit" data-magnetic data-submit-button>
                                <span class="btn__label" data-submit-label>Kirim pesan</span>
                                <span class="btn__spinner" aria-hidden="true"></span>
                                <span class="btn__icon" aria-hidden="true">
                                    <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3M5 3h8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                            </button>
                        </div>
                    </form>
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
                    <x-faq :items="[
                        ['q' => 'Apakah diskusi awal berbayar?', 'a' => 'Percakapan awal untuk memahami kebutuhan tidak dikenakan biaya. Jika Anda membutuhkan audit atau assessment yang lebih mendalam, saya akan menyampaikan lingkup dan bentuk kerjanya terlebih dahulu.'],
                        ['q' => 'Apakah harus sudah punya brief lengkap?', 'a' => 'Tidak. Banyak pekerjaan dimulai dari masalah yang belum terstruktur. Saya membantu menyusun pemahaman bersama pada tahap awal.'],
                        ['q' => 'Berapa lama waktu respons?', 'a' => 'Saya biasanya membalas dalam 1–2 hari kerja. Jika pesan Anda membutuhkan pengecekan tertentu, saya akan memberi tahu perkiraan waktu tindak lanjut.'],
                        ['q' => 'Bisakah bekerja lintas kota atau negara?', 'a' => 'Bisa. Saya bekerja dengan klien dari berbagai lokasi melalui komunikasi rutin, demo milestone, dan dokumentasi yang jelas.'],
                        ['q' => 'Apakah bisa bekerja dengan sistem yang sudah ada?', 'a' => 'Ya. Saya terbiasa bekerja dengan ERP, database, dan aplikasi lama. Pemetaan sistem menjadi bagian dari diskusi awal.'],
                    ]" />
                </div>
            </div>
        </div>
    </section>
@endsection
