@extends('layouts.app')

@section('title', 'Layanan — Website, aplikasi mobile, dan sistem kustom | LiniDepan')
@section('description', 'LiniDepan membantu merancang dan membangun website, aplikasi mobile, serta sistem kustom—dari riset dan desain sampai engineering dan perawatan.')
@section('body_class', 'page-services')

@section('content')
    <section class="page-hero page-hero--services">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Layanan</p>
                <span class="page-hero__meta" data-reveal>Strategy → Design → Build → Care</span>
            </div>
            <div class="page-hero__title-wrap page-hero__title-wrap--wide">
                <h1 class="page-hero__title" data-reveal>Dari kerangka<br>sampai <em>rilis.</em></h1>
                <p class="page-hero__lede page-hero__lede--right" data-reveal>Kami bukan toko yang menjual halaman jadi. Kami masuk lebih dalam: memahami masalah, membentuk pengalaman, lalu membangun fondasi yang bisa dirawat.</p>
            </div>
            <div class="service-index-strip" data-reveal>
                <a href="{{ route('services.web') }}">01 — Website & web app</a>
                <a href="{{ route('services.mobile') }}">02 — Aplikasi mobile</a>
                <a href="{{ route('services.system') }}">03 — Sistem kustom</a>
                <span>04 — Product support</span>
            </div>
        </div>
    </section>

    <section class="section section--service-intro">
        <div class="container">
            <x-section-label index="01" label="Pendekatan" />
            <div class="service-intro-grid">
                <div>
                    <p class="eyebrow">Bukan daftar fitur.</p>
                    <h2 class="statement" data-reveal>Setiap layanan dimulai dari pertanyaan yang <em>sama:</em> apa yang harus berubah?</h2>
                </div>
                <div class="service-intro-grid__aside" data-reveal>
                    <p>Website, aplikasi, atau sistem hanyalah bentuk. Yang penting adalah perubahan yang ingin Anda ciptakan: pelanggan lebih percaya, tim lebih cepat, atau ide lebih mudah dipahami.</p>
                    <p>Karena itu kami selalu memulai dengan percakapan dan pemetaan—bukan proposal yang langsung berisi daftar halaman.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section service-deep-dives">
        <div class="container">
            <x-section-label index="02" label="Tiga disiplin" />

            <article class="service-dive" data-reveal>
                <div class="service-dive__index">01</div>
                <div class="service-dive__content">
                    <p class="eyebrow">Website & web app</p>
                    <h2>Kehadiran digital yang <em>bekerja.</em></h2>
                    <p>Website company profile yang meyakinkan, toko online yang tidak melelahkan, atau web app yang menopang operasi. Semuanya dirancang sebagai satu sistem—bukan kumpulan halaman.</p>
                    <div class="service-dive__tags">
                        <span>Company profile</span><span>Commerce</span><span>Web application</span><span>CMS</span>
                    </div>
                    <a class="btn btn--outline" href="{{ route('services.web') }}" data-magnetic>
                        <span>Lihat layanan website</span>
                        <span class="btn__icon" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="service-dive__media">
                    <img src="{{ asset('images/work/luma.svg') }}" alt="Contoh antarmuka web app Luma" loading="lazy">
                </div>
            </article>

            <article class="service-dive service-dive--reverse" data-reveal>
                <div class="service-dive__index">02</div>
                <div class="service-dive__content">
                    <p class="eyebrow">Aplikasi mobile</p>
                    <h2>Produk yang tinggal di <em>saku.</em></h2>
                    <p>Aplikasi yang memahami konteks pengguna: tangan yang sibuk, sinyal yang hilang, dan waktu yang singkat. Kami merancang alur mobile yang cepat, jelas, dan tetap terasa personal.</p>
                    <div class="service-dive__tags">
                        <span>iOS</span><span>Android</span><span>React Native</span><span>Offline-first</span>
                    </div>
                    <a class="btn btn--outline" href="{{ route('services.mobile') }}" data-magnetic>
                        <span>Lihat layanan mobile</span>
                        <span class="btn__icon" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="service-dive__media">
                    <img src="{{ asset('images/work/tanam.svg') }}" alt="Contoh antarmuka aplikasi mobile Tanam" loading="lazy">
                </div>
            </article>

            <article class="service-dive" data-reveal>
                <div class="service-dive__index">03</div>
                <div class="service-dive__content">
                    <p class="eyebrow">Sistem kustom</p>
                    <h2>Operasi yang <em>saling terhubung.</em></h2>
                    <p>Ketika spreadsheet mulai menghambat, saatnya membangun sistem yang mengikuti cara kerja tim—bukan memaksa tim mengikuti alat yang tidak cocok.</p>
                    <div class="service-dive__tags">
                        <span>ERP</span><span>CRM</span><span>Internal tools</span><span>Integrations</span>
                    </div>
                    <a class="btn btn--outline" href="{{ route('services.system') }}" data-magnetic>
                        <span>Lihat sistem kustom</span>
                        <span class="btn__icon" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="service-dive__media">
                    <img src="{{ asset('images/work/rangkai.svg') }}" alt="Contoh antarmuka sistem logistik Rangkai" loading="lazy">
                </div>
            </article>
        </div>
    </section>

    <section class="section section--dark engagement-section">
        <div class="container">
            <x-section-label index="03" label="Cara bekerja sama" light />
            <div class="section-heading section-heading--split">
                <h2 data-reveal>Tiga cara untuk<br><em>mulai.</em></h2>
                <p data-reveal>Tidak semua proyek butuh tim penuh sejak hari pertama. Kami menyesuaikan bentuk kerja sama dengan tingkat kejelasan yang Anda miliki.</p>
            </div>

            <div class="engagement-grid">
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">01</span>
                    <p class="eyebrow eyebrow--light">Untuk ide yang baru</p>
                    <h3>Product sprint</h3>
                    <p>Satu hingga tiga minggu untuk memetakan masalah, menguji arah, dan menghasilkan prototipe yang bisa dilihat bersama.</p>
                    <ul><li>Discovery</li><li>Prototype</li><li>Roadmap awal</li></ul>
                </article>
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">02</span>
                    <p class="eyebrow eyebrow--light">Untuk produk yang dibangun</p>
                    <h3>Build partnership</h3>
                    <p>Tim lintas disiplin yang bekerja bersama tim Anda untuk merancang dan membangun produk dari awal sampai rilis.</p>
                    <ul><li>Design + engineering</li><li>Iterasi dua mingguan</li><li>Peluncuran</li></ul>
                </article>
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">03</span>
                    <p class="eyebrow eyebrow--light">Untuk produk yang berjalan</p>
                    <h3>Care & scale</h3>
                    <p>Audit, perbaikan, dan pengembangan berkelanjutan untuk produk yang sudah hidup tetapi ingin tumbuh lebih rapi.</p>
                    <ul><li>Audit pengalaman</li><li>Performance</li><li>Iterasi bulanan</li></ul>
                </article>
            </div>
        </div>
    </section>

    <section class="section faq-section">
        <div class="container">
            <x-section-label index="04" label="Pertanyaan" />
            <div class="faq-grid">
                <div class="faq-grid__head">
                    <h2 data-reveal>Hal yang sering<br><em>ditanyakan.</em></h2>
                    <p data-reveal>Belum menemukan jawabannya? Kirimkan pertanyaan Anda lewat email—kami senang berbincang.</p>
                    <a class="text-link" href="mailto:{{ config('site.email') }}">Tulis ke {{ config('site.email') }} <span aria-hidden="true">↗</span></a>
                </div>
                <div class="faq-grid__items" data-reveal>
                    <x-faq :items="[
                        ['q' => 'Apakah bisa mulai dari desain saja?', 'a' => 'Bisa. Kami sering masuk pada tahap product design atau audit pengalaman, lalu tim internal Anda yang melanjutkan engineering. Kami juga bisa mendampingi proses handoff agar hasilnya tetap sesuai niat desain.'],
                        ['q' => 'Berapa lama sebuah proyek berjalan?', 'a' => 'Tergantung ruang lingkup dan kejelasan arah. Website company profile biasanya 6–10 minggu, produk digital atau sistem kustom bisa 12–24 minggu. Kami akan memberi estimasi setelah sesi discovery singkat.'],
                        ['q' => 'Apakah LiniDepan hanya memakai Laravel?', 'a' => 'Tidak. Laravel adalah salah satu fondasi favorit kami untuk web dan sistem, tetapi kami memilih stack sesuai kebutuhan—termasuk React, Vue, React Native, Node.js, atau integrasi dengan sistem yang sudah Anda miliki.'],
                        ['q' => 'Bagaimana setelah produk diluncurkan?', 'a' => 'Kami menyediakan masa pendampingan dan opsi care lanjutan. Fokusnya bukan sekadar memperbaiki bug, tetapi merawat performa, aksesibilitas, dan pengembangan fitur berdasarkan penggunaan nyata.'],
                        ['q' => 'Apakah tim kami bisa terlibat?', 'a' => 'Sangat bisa, bahkan kami mendorongnya. Keterlibatan tim Anda lewat sesi kerja bersama, review, dan dokumentasi membuat pengetahuan tetap tinggal di organisasi setelah proyek selesai.'],
                    ]" />
                </div>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Siap memulai?"
        title="Pilih bentuk kerja sama yang paling masuk akal."
        text="Tidak yakin harus mulai dari mana? Itu justru percakapan yang tepat untuk dibuka."
        label="Ceritakan kebutuhan Anda"
    />
@endsection
