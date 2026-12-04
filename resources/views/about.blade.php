@extends('layouts.app')

@section('title', 'Tentang LiniDepan — Operational engineering dari lapangan')
@section('description', 'LiniDepan adalah tim operational engineering yang membantu perusahaan membenahi proses bisnis melalui otomasi, integrasi sistem, dan software kustom.')
@section('body_class', 'page-about')

@section('content')
    <section class="page-hero page-hero--about">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Tentang LiniDepan</p>
                <span class="page-hero__meta" data-reveal>Sejak 2018 — Jakarta</span>
            </div>

            <div class="about-hero-grid">
                <div class="page-hero__title-wrap">
                    <h1 class="page-hero__title" data-reveal>Kami masuk ke lapangan sebelum menulis <em>kode.</em></h1>
                    <p class="page-hero__lede" data-reveal>LiniDepan membantu perusahaan menengah dan besar membenahi proses operasional melalui rekayasa teknologi. Kami percaya solusi yang baik lahir dari pemahaman terhadap pekerjaan nyata, bukan dari daftar fitur.</p>
                </div>

                <div class="about-collage" data-reveal data-tilt>
                    <div class="about-collage__tile about-collage__tile--dark">
                        <img src="{{ asset('favicon.svg') }}" alt="" width="64" height="64">
                        <p>Field first.<br>Business focused.</p>
                        <span>JKT / ID</span>
                    </div>
                    <div class="about-collage__tile about-collage__tile--number">
                        <span class="about-collage__big">08</span>
                        <span class="about-collage__caption">tahun bekerja<br>di lapangan operasional</span>
                    </div>
                    <div class="about-collage__tile about-collage__tile--note">
                        <span class="about-collage__stamp">✳</span>
                        <p>“Software yang baik dimulai dari proses yang dipahami.”</p>
                    </div>
                    <div class="about-collage__circle" aria-hidden="true"></div>
                </div>
            </div>

            <div class="page-hero__foot" data-reveal>
                <div class="page-hero__foot-item">
                    <span>Berdiri</span>
                    <strong>2018</strong>
                </div>
                <div class="page-hero__foot-item">
                    <span>Fokus</span>
                    <strong>Operational engineering</strong>
                </div>
                <div class="page-hero__foot-item">
                    <span>Pendekatan</span>
                    <strong>Field-first — Business-driven</strong>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--story">
        <div class="container">
            <x-section-label index="01" label="Cerita" />
            <div class="story-grid">
                <div class="story-grid__aside">
                    <p class="eyebrow">Awal mula</p>
                    <p class="story-grid__caption">Dari pekerjaan yang harus dipakai, bukan hanya dipresentasikan.</p>
                </div>
                <div class="story-grid__text">
                    <h2 class="statement" data-reveal>Berawal dari keinginan membuat hal yang <em>benar-benar dipakai.</em></h2>
                    <div class="story-columns">
                        <p data-reveal>LiniDepan berdiri pada 2018. Sejak awal, kami mengerjakan pekerjaan yang dekat dengan pengguna dan proses sehari-hari—bukan sekadar produk yang tampak baik di presentasi. Dari pengalaman itu kami belajar bahwa hambatan terbesar sering berada di antara sistem, data, dan kebiasaan kerja.</p>
                        <p data-reveal>Hari ini fokus kami adalah operational engineering: memahami proses bisnis, menemukan hambatan, lalu membangun otomasi, integrasi, dan aplikasi yang membantu perusahaan bekerja lebih efisien. Kami tidak mengambil semua proyek. Kami memilih pekerjaan yang punya masalah nyata dan ruang untuk diselesaikan dengan benar.</p>
                    </div>
                    <blockquote class="story-quote" data-reveal>“Kami tidak ingin menjadi vendor yang mengirim fitur. Kami ingin menjadi partner yang membantu proses bisnis berjalan lebih baik.”</blockquote>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--dark values-section">
        <div class="container">
            <x-section-label index="02" label="Prinsip" light />
            <div class="section-heading section-heading--split">
                <h2 data-reveal>Hal yang kami jaga<br>ketika <em>tekanan datang.</em></h2>
                <p data-reveal>Prinsip bukan poster di dinding. Ia terlihat dari keputusan sehari-hari—terutama ketika tenggat mendekat dan pilihan menjadi sulit.</p>
            </div>

            <div class="values-grid">
                @foreach([
                    ['num' => '01', 'title' => 'Masalah sebelum solusi', 'text' => 'Kami memahami proses dan dampaknya sebelum membicarakan fitur atau teknologi.'],
                    ['num' => '02', 'title' => 'Integrasi bukan tambahan', 'text' => 'Solusi baru harus bisa bekerja bersama ERP, database, dan sistem yang sudah dipakai.'],
                    ['num' => '03', 'title' => 'Bisa dirawat', 'text' => 'Kami menulis kode dan dokumentasi untuk tim yang akan merawat sistem setelah kami.'],
                    ['num' => '04', 'title' => 'Jujur soal batasan', 'text' => 'Risiko, ketergantungan, dan hal yang belum diketahui kami sampaikan lebih awal.'],
                ] as $value)
                    <article class="value-card" data-reveal>
                        <span class="value-card__num">{{ $value['num'] }}</span>
                        <div class="value-card__glyph" aria-hidden="true"><span></span><span></span></div>
                        <h3>{{ $value['title'] }}</h3>
                        <p>{{ $value['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section philosophy-section">
        <div class="container">
            <x-section-label index="03" label="Cara berpikir" />
            <div class="philosophy-grid">
                <div class="philosophy-grid__title">
                    <h2 class="statement" data-reveal>Kami bekerja di antara <em>proses bisnis</em> dan <em>rekayasa sistem.</em></h2>
                </div>
                <div class="philosophy-grid__body">
                    <div class="philosophy-item" data-reveal>
                        <span>01 / Arah</span>
                        <h3>Mulai dari proses nyata</h3>
                        <p>Sebelum berbicara fitur, kami memastikan masalahnya dipahami dengan tepat. Kadang solusi terbaik adalah menyederhanakan ruang lingkup, bukan menambah kemampuan.</p>
                    </div>
                    <div class="philosophy-item" data-reveal>
                        <span>02 / Bentuk</span>
                        <h3>Solusi yang mengikuti pekerjaan</h3>
                        <p>Sistem harus mendukung cara kerja tim dan pengecualian yang wajar. Bukan memaksa tim mengikuti alat yang tidak cocok.</p>
                    </div>
                    <div class="philosophy-item" data-reveal>
                        <span>03 / Fondasi</span>
                        <h3>Kode yang menghormati masa depan</h3>
                        <p>Sistem yang baik harus bisa dirawat oleh orang yang belum bertemu kita. Kami menulis kode dan dokumentasi untuk tim yang akan datang.</p>
                    </div>
                </div>
            </div>
            <div class="philosophy-wave" aria-hidden="true">
                <svg viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none"><path d="M-20 80C209 15 324 112 540 62c216-50 330-36 501 16 131 40 264 39 419-23" stroke="currentColor" stroke-width="1.2"/><path d="M-20 96C209 31 324 128 540 78c216-50 330-36 501 16 131 40 264 39 419-23" stroke="currentColor" stroke-width="1.2" opacity=".5"/></svg>
            </div>
        </div>
    </section>

    <section class="section timeline-section">
        <div class="container">
            <x-section-label index="04" label="Perjalanan" />
            <div class="timeline">
                @foreach([
                    ['year' => '2018', 'title' => 'Awal', 'text' => 'LiniDepan berdiri dengan fokus pada pekerjaan engineering yang dekat dengan kebutuhan pengguna.'],
                    ['year' => '2020', 'title' => 'Belajar dari sistem internal', 'text' => 'Pekerjaan pada sistem internal membawa kami lebih dekat ke alur operasi, data, dan kebutuhan tim yang saling bergantung.'],
                    ['year' => '2022', 'title' => 'Fokus operasional', 'text' => 'Kami mulai memusatkan pekerjaan pada perbaikan proses operasional, bukan hanya pembangunan produk digital.'],
                    ['year' => '2024', 'title' => 'Integrasi & otomasi', 'text' => 'Ruang lingkup melebar ke integrasi sistem, otomasi proses, dan pekerjaan lapangan.'],
                    ['year' => '2026', 'title' => 'Operational engineering', 'text' => 'Fokus kami sekarang: membantu perusahaan membenahi operasional melalui rekayasa teknologi yang siap produksi.'],
                ] as $item)
                    <div class="timeline-item" data-reveal>
                        <span class="timeline-item__year">{{ $item['year'] }}</span>
                        <span class="timeline-item__dot" aria-hidden="true"></span>
                        <div class="timeline-item__body">
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section capabilities-section">
        <div class="container">
            <x-section-label index="05" label="Kapabilitas" />
            <div class="section-heading section-heading--split">
                <h2 data-reveal>Disiplin yang bekerja<br>di <em>masalah yang sama.</em></h2>
                <p data-reveal>Analisis proses, integrasi, engineering, dan data tidak kami lempar dari satu meja ke meja lain. Mereka bekerja bersama sejak percakapan pertama.</p>
            </div>

            <div class="capability-grid">
                <div class="capability" data-reveal>
                    <span class="capability__num">A</span>
                    <h3>Operational analysis</h3>
                    <p>Memahami proses, hambatan, dan dampak bisnis sebelum merancang solusi.</p>
                    <ul>
                        <li>Process mapping</li>
                        <li>Bottleneck analysis</li>
                        <li>Data &amp; system audit</li>
                        <li>Priority setting</li>
                    </ul>
                </div>
                <div class="capability" data-reveal>
                    <span class="capability__num">B</span>
                    <h3>System integration</h3>
                    <p>Menghubungkan ERP, API, database, dan sistem lama agar data bergerak konsisten.</p>
                    <ul>
                        <li>ERP integration</li>
                        <li>API integration</li>
                        <li>Database synchronization</li>
                        <li>Legacy bridge</li>
                    </ul>
                </div>
                <div class="capability" data-reveal>
                    <span class="capability__num">C</span>
                    <h3>Software engineering</h3>
                    <p>Membangun aplikasi internal dan dashboard yang mengikuti cara kerja tim.</p>
                    <ul>
                        <li>Internal applications</li>
                        <li>Inventory &amp; distribution</li>
                        <li>Operational dashboards</li>
                        <li>Workflow automation</li>
                    </ul>
                </div>
                <div class="capability" data-reveal>
                    <span class="capability__num">D</span>
                    <h3>Data &amp; monitoring</h3>
                    <p>Membuat data operasional tersedia tepat waktu dan bisa dipercaya.</p>
                    <ul>
                        <li>Real-time synchronization</li>
                        <li>Reporting automation</li>
                        <li>Business monitoring</li>
                        <li>Operational analytics</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Mari berkenalan"
        title="Butuh tim yang memahami proses sebelum membangun sistem?"
        text="Ceritakan satu proses yang paling menghambat bisnis Anda. Kami akan membantu melihat pendekatan yang paling masuk akal."
        label="Diskusikan Kebutuhan Anda"
    />
@endsection
