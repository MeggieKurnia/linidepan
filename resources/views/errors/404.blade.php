@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan — LiniDepan')
@section('description', 'Halaman yang Anda cari tidak ada atau sudah dipindahkan.')
@section('robots', 'noindex, nofollow')
@section('body_class', 'page-error')

@section('content')
    <section class="error-page">
        <canvas class="error-page__canvas" data-tide aria-hidden="true"></canvas>
        <div class="container error-page__inner">
            <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Error 404</p>
            <h1 class="error-page__title" data-reveal>Halaman ini<br>sudah <em>mengalir.</em></h1>
            <p class="error-page__text" data-reveal>Mungkin tautannya berubah, atau halaman ini belum pernah ada. Tidak apa-apa—kita bisa kembali ke jalur yang lebih tenang.</p>
            <div class="error-page__actions" data-reveal>
                <a class="btn btn--dark" href="{{ route('home') }}" data-magnetic>
                    <span>Kembali ke beranda</span>
                    <span class="btn__icon" aria-hidden="true">↗</span>
                </a>
                <a class="text-link" href="{{ route('work.index') }}">Lihat karya <span aria-hidden="true">→</span></a>
            </div>
            <div class="error-page__mark" aria-hidden="true">
                <img src="{{ asset('images/logo.svg') }}" alt="">
            </div>
        </div>
    </section>
@endsection
