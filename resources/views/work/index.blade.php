@extends('layouts.app')

@section('title', 'Skenario Implementasi — Operational Engineering | LiniDepan')
@section('description', 'Skenario ilustratif bagaimana LiniDepan membenahi proses operasional di distribusi, logistik, manufaktur, FMCG, dan properti. Nama klien dan angka aktual tidak dipublikasikan tanpa verifikasi.')
@section('body_class', 'page-work')

@section('content')
    <section class="page-hero page-hero--work">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Skenario ilustratif / 05</p>
                <span class="page-hero__meta" data-reveal>Illustrative Scenario</span>
            </div>
            <div class="page-hero__title-wrap">
                <h1 class="page-hero__title" data-reveal>Bagaimana masalah operasional <em>diselesaikan.</em></h1>
                <p class="page-hero__lede" data-reveal>Setiap skenario menggambarkan pola intervensi yang umum di industri. Nama klien, angka, dan hasil aktual tidak kami tampilkan sebelum tersedia data yang terverifikasi.</p>
            </div>
            <div class="work-intro-marquee" data-reveal>
                <span>Distribusi</span><i></i><span>Logistik</span><i></i><span>Manufaktur</span><i></i><span>FMCG</span><i></i><span>Properti</span>
            </div>
        </div>
    </section>

    <section class="section work-archive">
        <div class="container">
            <div class="filter-bar" data-filter-bar data-reveal>
                <span class="filter-bar__label">Filter berdasarkan industri</span>
                <div class="filter-bar__buttons" role="group" aria-label="Filter skenario">
                    <button type="button" class="is-active" data-filter="all" aria-pressed="true">Semua <span>05</span></button>
                    <button type="button" data-filter="distribution" aria-pressed="false">Distribution <span>01</span></button>
                    <button type="button" data-filter="logistics" aria-pressed="false">Logistics <span>01</span></button>
                    <button type="button" data-filter="manufacturing" aria-pressed="false">Manufacturing <span>01</span></button>
                    <button type="button" data-filter="fmcg" aria-pressed="false">FMCG <span>01</span></button>
                    <button type="button" data-filter="property" aria-pressed="false">Property <span>01</span></button>
                </div>
                <span class="filter-bar__result" data-filter-result>Menampilkan 5 skenario</span>
            </div>

            <div class="work-grid work-grid--archive" data-filter-grid>
                @foreach($projects as $slug => $project)
                    @php
                        $industry = [
                            'distribution-stock-sync' => 'distribution',
                            'logistics-shipment-visibility' => 'logistics',
                            'manufacturing-production-monitoring' => 'manufacturing',
                            'fmcg-field-sales' => 'fmcg',
                            'property-project-tracking' => 'property',
                        ][$slug] ?? 'other';
                    @endphp
                    <x-work-card
                        :project="$project"
                        :index="str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)"
                        :variant="$loop->index === 0 ? 'work-card--wide' : ''"
                        data-category="{{ $industry }}"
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
                <h2 data-reveal>Kami tidak menampilkan hasil yang belum <em>terverifikasi.</em></h2>
                <p data-reveal>Skenario disusun untuk menjelaskan masalah, hambatan, dan pendekatan solusi. Angka bisnis, nama klien, dan testimoni hanya akan ditambahkan setelah implementasi dan persetujuan publikasi.</p>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Punya masalah serupa?"
        title="Mulai dari satu proses yang paling menghambat."
        text="Ceritakan kondisi operasional Anda. Kami akan membantu memetakan apakah masalahnya bisa diselesaikan dengan otomasi, integrasi, atau software kustom."
        label="Diskusikan Kebutuhan Anda"
    />
@endsection
