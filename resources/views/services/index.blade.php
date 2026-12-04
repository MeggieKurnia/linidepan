@extends('layouts.app')

@section('title', 'Solusi — Otomasi, Integrasi Sistem, Software Kustom | LiniDepan')
@section('description', 'Solusi LiniDepan untuk operasional bisnis: operational automation, enterprise system integration, custom software engineering, dan data & operational intelligence.')
@section('body_class', 'page-services')

@section('content')
    <section class="page-hero page-hero--services">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Solusi</p>
                <span class="page-hero__meta" data-reveal>Problem → Solution → Impact</span>
            </div>
            <div class="page-hero__title-wrap page-hero__title-wrap--wide">
                <h1 class="page-hero__title" data-reveal>Dari masalah operasional menjadi <em>solusi.</em></h1>
                <p class="page-hero__lede page-hero__lede--right" data-reveal>Kami tidak menjual daftar teknologi. Kami membantu memilih pendekatan yang paling masuk akal untuk proses, sistem, dan data yang sudah Anda miliki.</p>
            </div>
            <div class="service-index-strip" data-reveal>
                <a href="#operational-automation">01 — Operational automation</a>
                <a href="#enterprise-integration">02 — Enterprise integration</a>
                <a href="#custom-software">03 — Custom software</a>
                <a href="#data-intelligence">04 — Data intelligence</a>
            </div>
        </div>
    </section>

    <section class="section section--service-intro">
        <div class="container">
            <x-section-label index="01" label="Pendekatan" />
            <div class="service-intro-grid">
                <div>
                    <p class="eyebrow">Bukan daftar fitur.</p>
                    <h2 class="statement" data-reveal>Setiap solusi dimulai dari pertanyaan yang <em>sama:</em> proses apa yang harus diperbaiki?</h2>
                </div>
                <div class="service-intro-grid__aside" data-reveal>
                    <p>Otomasi, integrasi, atau aplikasi kustom hanyalah cara. Yang menentukan adalah perubahan yang ingin dicapai: pekerjaan lebih ringan, data lebih akurat, atau keputusan lebih cepat.</p>
                    <p>Karena itu kami memetakan proses dan sistem terlebih dahulu, lalu memilih solusi yang paling sesuai—bukan sebaliknya.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section service-deep-dives">
        <div class="container">
            <x-section-label index="02" label="Empat kategori solusi" />

            <article class="service-dive" id="operational-automation" data-reveal>
                <div class="service-dive__index">01</div>
                <div class="service-dive__content">
                    <p class="eyebrow">Operational Automation</p>
                    <h2>Pekerjaan berulang yang <em>berhenti menyita waktu.</em></h2>
                    <p>Untuk proses yang masih dikerjakan manual: input data, validasi, persetujuan, dan pelaporan. Kami merancang otomasi yang mengurangi pekerjaan berulang, dengan jalur eskalasi untuk kasus yang tidak standar.</p>
                    <div class="service-dive__tags">
                        <span>Workflow automation</span><span>AI agent</span><span>Approval automation</span><span>Reporting automation</span>
                    </div>
                    <a class="btn btn--outline" href="{{ route('contact') }}" data-magnetic>
                        <span>Diskusikan proses ini</span>
                        <span class="btn__icon" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="service-dive__media">
                    <img src="{{ asset('images/work/luma.svg') }}" alt="Ilustrasi solusi operational automation" loading="lazy">
                </div>
            </article>

            <article class="service-dive service-dive--reverse" id="enterprise-integration" data-reveal>
                <div class="service-dive__index">02</div>
                <div class="service-dive__content">
                    <p class="eyebrow">Enterprise System Integration</p>
                    <h2>Sistem yang akhirnya <em>saling bicara.</em></h2>
                    <p>Untuk ERP, database, dan aplikasi yang berjalan sendiri-sendiri. Kami membangun lapisan integrasi agar data berpindah tanpa input ulang, termasuk dari sistem lama yang tidak punya dokumentasi lengkap.</p>
                    <div class="service-dive__tags">
                        <span>ERP integration</span><span>API integration</span><span>Database sync</span><span>Legacy integration</span>
                    </div>
                    <a class="btn btn--outline" href="{{ route('contact') }}" data-magnetic>
                        <span>Diskusikan integrasi</span>
                        <span class="btn__icon" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="service-dive__media">
                    <img src="{{ asset('images/work/rangkai.svg') }}" alt="Ilustrasi solusi enterprise system integration" loading="lazy">
                </div>
            </article>

            <article class="service-dive" id="custom-software" data-reveal>
                <div class="service-dive__index">03</div>
                <div class="service-dive__content">
                    <p class="eyebrow">Custom Software Engineering</p>
                    <h2>Aplikasi yang mengikuti <em>cara kerja tim.</em></h2>
                    <p>Untuk proses yang tidak lagi cukup ditangani spreadsheet. Kami membangun aplikasi internal, manajemen inventori, distribusi, dan dashboard operasional yang sesuai dengan alur kerja nyata.</p>
                    <div class="service-dive__tags">
                        <span>Internal applications</span><span>Inventory</span><span>Distribution</span><span>Operational dashboards</span>
                    </div>
                    <a class="btn btn--outline" href="{{ route('contact') }}" data-magnetic>
                        <span>Diskusikan aplikasi</span>
                        <span class="btn__icon" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="service-dive__media">
                    <img src="{{ asset('images/work/nadi.svg') }}" alt="Ilustrasi solusi custom software engineering" loading="lazy">
                </div>
            </article>

            <article class="service-dive service-dive--reverse" id="data-intelligence" data-reveal>
                <div class="service-dive__index">04</div>
                <div class="service-dive__content">
                    <p class="eyebrow">Data &amp; Operational Intelligence</p>
                    <h2>Keputusan dari data yang <em>tepat waktu.</em></h2>
                    <p>Untuk laporan yang datang terlambat dan angka yang sulit dipercaya. Kami menyatukan data operasional, mengotomatiskan pelaporan, dan membangun pemantauan bisnis yang bisa dipakai sehari-hari.</p>
                    <div class="service-dive__tags">
                        <span>Real-time sync</span><span>Reporting automation</span><span>Business monitoring</span><span>Operational analytics</span>
                    </div>
                    <a class="btn btn--outline" href="{{ route('contact') }}" data-magnetic>
                        <span>Diskusikan data Anda</span>
                        <span class="btn__icon" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="service-dive__media">
                    <img src="{{ asset('images/work/biru.svg') }}" alt="Ilustrasi solusi data dan operational intelligence" loading="lazy">
                </div>
            </article>
        </div>
    </section>

    <section class="section section--dark engagement-section">
        <div class="container">
            <x-section-label index="03" label="Cara bekerja sama" light />
            <div class="section-heading section-heading--split">
                <h2 data-reveal>Tiga model engagement yang <em>jelas.</em></h2>
                <p data-reveal>Bentuk kerja sama disesuaikan dengan tingkat kejelasan dan kebutuhan perusahaan Anda.</p>
            </div>

            <div class="engagement-grid">
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">01</span>
                    <p class="eyebrow eyebrow--light">Sebelum membangun</p>
                    <h3>Operational Assessment</h3>
                    <p>Audit dan analisis proses operasional untuk menemukan bottleneck, ketergantungan data, dan prioritas perbaikan.</p>
                    <ul><li>Pemetaan proses</li><li>Audit data dan sistem</li><li>Rekomendasi prioritas</li></ul>
                </article>
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">02</span>
                    <p class="eyebrow eyebrow--light">Untuk ruang lingkup yang jelas</p>
                    <h3>Project-Based Engineering</h3>
                    <p>Pengembangan aplikasi, otomasi, dan integrasi berdasarkan ruang lingkup proyek yang disepakati.</p>
                    <ul><li>Ruang lingkup terukur</li><li>Pengembangan &amp; integrasi</li><li>Serah terima</li></ul>
                </article>
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">03</span>
                    <p class="eyebrow eyebrow--light">Untuk sistem yang berjalan</p>
                    <h3>Managed Engineering</h3>
                    <p>Maintenance, monitoring, support, dan pengembangan berkelanjutan untuk sistem yang sudah dipakai.</p>
                    <ul><li>Monitoring &amp; support</li><li>Perawatan sistem</li><li>Pengembangan bertahap</li></ul>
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
                    <p data-reveal>Belum menemukan jawabannya? Kirimkan pertanyaan Anda lewat email—kami senang berbincang.</p>
                    <a class="text-link" href="mailto:{{ config('site.email') }}">Tulis ke {{ config('site.email') }} <span aria-hidden="true">↗</span></a>
                </div>
                <div class="faq-grid__items" data-reveal>
                    <x-faq :items="[
                        ['q' => 'Bagaimana menentukan solusi yang tepat?', 'a' => 'Kami memulai dengan memahami proses dan sistem yang ada. Dari situ kami menentukan apakah masalahnya lebih tepat diselesaikan dengan otomasi, integrasi, aplikasi kustom, atau perbaikan data.'],
                        ['q' => 'Apakah bisa terhubung dengan ERP yang sudah berjalan?', 'a' => 'Bisa. Kami memetakan struktur data dan akses yang tersedia, lalu menentukan pendekatan integrasi yang sesuai dengan kondisi sistem.'],
                        ['q' => 'Apakah harus mengganti sistem lama?', 'a' => 'Tidak selalu. Banyak kasus lebih efektif diselesaikan dengan lapisan integrasi yang membuat sistem lama dan baru bisa bekerja berdampingan.'],
                        ['q' => 'Apakah LiniDepan membangun aplikasi dari nol?', 'a' => 'Jika dibutuhkan, ya. Namun kami juga mempertimbangkan komponen atau sistem yang sudah ada agar investasi Anda tidak terbuang.'],
                        ['q' => 'Bagaimana dengan keamanan dan hak akses?', 'a' => 'Keamanan, peran pengguna, dan jejak audit dipertimbangkan sejak perancangan, terutama untuk sistem yang menyentuh data operasional dan keuangan.'],
                    ]" />
                </div>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Siap mendiskusikan solusi?"
        title="Ceritakan proses yang paling menghambat bisnis Anda."
        text="Kami akan membantu memetakan pendekatan yang paling masuk akal—tanpa memaksakan solusi yang belum tentu dibutuhkan."
        label="Diskusikan Kebutuhan Anda"
    />
@endsection
