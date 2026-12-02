@extends('layouts.app')

@section('title', 'Karya — Studi kasus produk digital | LiniDepan')
@section('description', 'Lihat karya LiniDepan: website, aplikasi mobile, dan sistem kustom yang dirancang bersama partner dari berbagai industri.')
@section('body_class', 'page-work')

@section('content')
    <section class="page-hero page-hero--work">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Karya terpilih / 06</p>
                <span class="page-hero__meta" data-reveal>2018 — 2026</span>
            </div>
            <div class="page-hero__title-wrap">
                <h1 class="page-hero__title" data-reveal>Karya yang kami <em>rawat.</em></h1>
                <p class="page-hero__lede" data-reveal>Beberapa produk yang kami bangun bersama partner—dari platform investasi sampai sistem operasi toko. Setiap proyek punya cerita, prioritas, dan kompromi yang kami hormati.</p>
            </div>
            <div class="work-intro-marquee" data-reveal>
                <span>Luma</span><i></i><span>Tanam</span><i></i><span>Rangkai</span><i></i><span>Biru</span><i></i><span>Arka</span><i></i><span>Nadi</span>
            </div>
        </div>
    </section>

    <section class="section work-archive">
        <div class="container">
            <div class="filter-bar" data-filter-bar data-reveal>
                <span class="filter-bar__label">Filter berdasarkan</span>
                <div class="filter-bar__buttons" role="group" aria-label="Filter karya">
                    <button type="button" class="is-active" data-filter="all" aria-pressed="true">Semua <span>06</span></button>
                    <button type="button" data-filter="web" aria-pressed="false">Web <span>03</span></button>
                    <button type="button" data-filter="mobile" aria-pressed="false">Mobile <span>01</span></button>
                    <button type="button" data-filter="system" aria-pressed="false">System <span>02</span></button>
                </div>
                <span class="filter-bar__result" data-filter-result>Menampilkan 6 karya</span>
            </div>

            <div class="work-grid work-grid--archive" data-filter-grid>
                @foreach($projects as $slug => $project)
                    <x-work-card
                        :project="$project"
                        :index="str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)"
                        :variant="$loop->index === 0 ? 'work-card--wide' : ''"
                        data-category="{{ $slug === 'luma' || $slug === 'arka' || $slug === 'biru' ? 'web' : ($slug === 'tanam' ? 'mobile' : 'system') }}"
                        data-filter-item
                    />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section archive-note">
        <div class="container">
            <div class="archive-note__grid">
                <span class="archive-note__index" aria-hidden="true">∵</span>
                <h2 data-reveal>Kami tidak hanya menampilkan hasil akhir. Kami memilih proyek yang punya <em>jejak keputusan.</em></h2>
                <p data-reveal>Di setiap studi kasus, Anda akan menemukan masalah, pendekatan, dan hal-hal yang sengaja tidak kami lakukan. Karena karya terbaik juga bercerita tentang batasnya.</p>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Proyek berikutnya"
        title="Mungkin cerita yang berikutnya adalah milik Anda."
        text="Kami membuka ruang untuk beberapa partner baru setiap kuartal. Ceritakan apa yang ingin Anda bangun."
        label="Mulai percakapan"
    />
@endsection
