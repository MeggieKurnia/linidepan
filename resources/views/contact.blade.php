@extends('layouts.app')

@section('title', 'Kontak — Diskusikan masalah operasional Anda | LiniDepan')
@section('description', 'Ceritakan proses operasional yang ingin diperbaiki. Hubungi LiniDepan untuk diskusi awal mengenai otomasi, integrasi sistem, atau software kustom.')
@section('body_class', 'page-contact')

@section('content')
    <section class="page-hero page-hero--contact">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Kontak / 01</p>
                <span class="availability" data-reveal><i></i> Tersedia untuk proyek baru</span>
            </div>
            <div class="contact-hero-grid">
                <h1 class="page-hero__title" data-reveal>Mari mulai dari masalah <em>operasional.</em></h1>
                <div class="contact-hero-grid__aside" data-reveal>
                    <p>Tidak perlu proposal rapi atau brief sempurna. Ceritakan proses yang menghambat, sistem yang terpisah, atau data yang sulit dipercaya—kami akan membantu menemukan langkah pertama yang masuk akal.</p>
                    <span class="contact-hero-grid__email"><a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a> <span aria-hidden="true">↗</span></span>
                </div>
            </div>
        </div>
    </section>

    <section class="section contact-main">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <x-section-label index="01" label="Hubungi kami" />
                    <div class="contact-info__block" data-reveal>
                        <span>Email</span>
                        <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
                        <p>Untuk proyek baru, kolaborasi, atau sekadar bertanya.</p>
                    </div>
                    <div class="contact-info__block" data-reveal>
                        <span>Kantor</span>
                        <p>{{ config('site.address.display') }}</p>
                        <p class="contact-info__small">Kunjungan dengan janji terlebih dahulu.</p>
                    </div>
                    <div class="contact-info__block" data-reveal>
                        <span>Jam kerja</span>
                        <p>{{ config('site.hours') }}</p>
                        <p class="contact-info__small">Kami membalas dalam 1–2 hari kerja.</p>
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

                    @if(session('contact_status'))
                        <div class="form-alert form-alert--success" role="status" tabindex="-1" data-form-alert>
                            <span class="form-alert__icon" aria-hidden="true">✓</span>
                            <div>
                                <strong>Pesan terkirim.</strong>
                                <p>{{ session('contact_status') }}</p>
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="form-alert form-alert--error" role="alert" tabindex="-1" data-form-alert>
                            <span class="form-alert__icon" aria-hidden="true">!</span>
                            <div>
                                <strong>Ada beberapa hal yang perlu diperiksa.</strong>
                                <p>Periksa kembali kolom yang ditandai di bawah.</p>
                            </div>
                        </div>
                    @endif

                    <form class="contact-form" action="{{ route('contact.send') }}" method="POST" data-contact-form>
                        @csrf
                        <div class="form-row">
                            <div class="field {{ $errors->has('name') ? 'has-error' : '' }}">
                                <label for="name">Nama <span>*</span></label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required placeholder="Nama Anda" @error('name') aria-invalid="true" @enderror>
                                @error('name')<span class="field__error">{{ $message }}</span>@enderror
                            </div>
                            <div class="field {{ $errors->has('email') ? 'has-error' : '' }}">
                                <label for="email">Email <span>*</span></label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required placeholder="nama@perusahaan.com" @error('email') aria-invalid="true" @enderror>
                                @error('email')<span class="field__error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="company">Perusahaan <span class="field__optional">(opsional)</span></label>
                                <input id="company" name="company" type="text" value="{{ old('company') }}" autocomplete="organization" placeholder="Nama perusahaan atau brand">
                            </div>
                            <div class="field {{ $errors->has('service') ? 'has-error' : '' }}">
                                <label for="service">Yang Anda butuhkan <span>*</span></label>
                                <div class="select-wrap">
                                    <select id="service" name="service" required @error('service') aria-invalid="true" @enderror>
                                        <option value="" disabled {{ old('service') ? '' : 'selected' }}>Pilih kebutuhan</option>
                                        @foreach(['Operational automation', 'Enterprise system integration', 'Custom software engineering', 'Data & operational intelligence', 'Operational assessment / audit', 'Belum tahu, ingin berdiskusi'] as $service)
                                            <option value="{{ $service }}" {{ old('service') === $service ? 'selected' : '' }}>{{ $service }}</option>
                                        @endforeach
                                    </select>
                                    <span aria-hidden="true">↓</span>
                                </div>
                                @error('service')<span class="field__error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="field {{ $errors->has('message') ? 'has-error' : '' }}">
                            <label for="message">Ceritakan masalah atau proses operasional Anda <span>*</span></label>
                            <textarea id="message" name="message" rows="6" required placeholder="Apa proses yang menghambat? Sistem apa yang dipakai? Apa dampaknya pada tim atau bisnis?" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                            @error('message')<span class="field__error">{{ $message }}</span>@enderror
                        </div>

                        <div class="contact-form__foot">
                            <p>Dengan mengirim formulir ini, Anda setuju kami menggunakan informasi tersebut untuk membalas pesan Anda.</p>
                            <button class="btn btn--dark btn--submit" type="submit" data-magnetic>
                                <span>Kirim pesan</span>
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
                <p data-reveal>Kami tidak langsung mengirim proposal panjang. Kami mulai dengan memahami proses dan konteks bisnis Anda.</p>
            </div>
            <div class="contact-steps">
                <div class="contact-step" data-reveal>
                    <span>01</span>
                    <h3>Kami membaca</h3>
                    <p>Tim yang relevan membaca pesan Anda dan menyiapkan pertanyaan awal tentang proses dan sistem.</p>
                </div>
                <div class="contact-step" data-reveal>
                    <span>02</span>
                    <h3>Diskusi awal</h3>
                    <p>Percakapan untuk memahami konteks, prioritas, kendala, dan tingkat kejelasan kebutuhan Anda.</p>
                </div>
                <div class="contact-step" data-reveal>
                    <span>03</span>
                    <h3>Langkah berikutnya</h3>
                    <p>Jika cocok, kami menyusun pendekatan dan ruang lingkup yang jelas. Jika belum, kami akan mengatakannya.</p>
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
                        ['q' => 'Apakah diskusi awal berbayar?', 'a' => 'Percakapan awal untuk memahami kebutuhan tidak dikenakan biaya. Jika Anda membutuhkan assessment atau audit yang lebih mendalam, kami akan menyampaikan lingkup dan bentuk kerjanya terlebih dahulu.'],
                        ['q' => 'Apakah harus sudah punya brief lengkap?', 'a' => 'Tidak. Banyak pekerjaan dimulai dari masalah yang belum terstruktur. Kami membantu menyusun pemahaman bersama pada tahap awal.'],
                        ['q' => 'Berapa lama waktu respons?', 'a' => 'Kami biasanya membalas dalam 1–2 hari kerja. Jika pesan Anda membutuhkan tim tertentu, kami akan memberi tahu perkiraan waktu tindak lanjut.'],
                        ['q' => 'Bisakah bekerja lintas kota atau negara?', 'a' => 'Bisa. Kami bekerja dengan tim dari berbagai lokasi melalui demo berkala, ruang kerja bersama, dan dokumentasi yang jelas.'],
                        ['q' => 'Apakah bisa bekerja dengan sistem yang sudah ada?', 'a' => 'Ya. Kami terbiasa bekerja dengan ERP, database, dan aplikasi lama. Pemetaan sistem menjadi bagian dari diskusi awal.'],
                    ]" />
                </div>
            </div>
        </div>
    </section>
@endsection
