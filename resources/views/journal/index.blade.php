@extends('layouts.app')

@section('title', 'Journal — Catatan Operasional & Engineering | Linidepan')
@section('description', 'Catatan dari Meggi Kurnia Putra tentang proses operasional, integrasi sistem, engineering, dan pelajaran dari pekerjaan lapangan.')
@section('body_class', 'page-journal')

@section('content')
    <section class="page-hero page-hero--journal">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Journal / Vol. 08</p>
                <span class="page-hero__meta" data-reveal>Ditulis dari pengalaman lapangan</span>
            </div>
            <div class="page-hero__title-wrap">
                <h1 class="page-hero__title" data-reveal>Catatan dari<br> lapangan <em>operasional.</em></h1>
                <p class="page-hero__lede" data-reveal>Tentang proses yang jujur, keputusan engineering, dan detail kecil yang membuat sistem lebih bisa dipakai. Saya menulis untuk berpikir lebih jelas—dan semoga berguna untuk Anda juga.</p>
            </div>
            <div class="journal-topics" data-reveal>
                <span>Topik</span>
                <button type="button" class="is-active" data-journal-filter="all">Semua</button>
                <button type="button" data-journal-filter="Desain">Desain</button>
                <button type="button" data-journal-filter="Proses">Proses</button>
                <button type="button" data-journal-filter="Engineering">Engineering</button>
                <button type="button" data-journal-filter="Craft">Craft</button>
            </div>
        </div>
    </section>

    <section class="section journal-listing">
        <div class="container">
            @php
                $featuredSlug = array_key_first($articles);
                $featuredArticle = $articles[$featuredSlug];
            @endphp
            <div class="journal-feature-wrap" data-journal-item data-category="{{ $featuredArticle['category'] }}">
                <x-journal-card :article="$featuredArticle" featured />
            </div>

            <div class="journal-listing__head">
                <span>Semua catatan</span>
                <span>{{ str_pad(count($articles), 2, '0', STR_PAD_LEFT) }} tulisan</span>
            </div>

            <div class="journal-grid journal-grid--archive">
                @foreach($articles as $slug => $article)
                    @continue($slug === $featuredSlug)
                    <div data-journal-item data-category="{{ $article['category'] }}">
                        <x-journal-card :article="$article" />
                    </div>
                @endforeach
            </div>

            <p class="journal-empty" data-journal-empty hidden>Belum ada catatan di topik ini. Coba pilih topik lain.</p>
        </div>
    </section>

    <section class="section section--dark journal-note">
        <div class="container">
            <div class="journal-note__grid">
                <x-section-label index="—" label="Editorial note" light />
                <p data-reveal>Saya menulis perlahan. Tidak setiap minggu, tetapi setiap kali ada sesuatu yang layak dibagikan—sebuah pelajaran dari proyek, kesalahan yang membuat saya lebih baik, atau cara baru melihat masalah lama.</p>
                <span data-reveal>— Meggi Kurnia Putra</span>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Bukan hanya membaca"
        title="Punya pertanyaan atau masalah yang ingin dibahas?"
        text="Saya senang berbincang tentang produk, proses, atau hal-hal yang belum jelas. Tidak harus langsung menjadi proyek."
        label="Diskusikan Proyek Anda"
    />
@endsection
