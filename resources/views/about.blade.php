@extends('layouts.app')

@section('title', 'Tentang Meggi Kurnia Putra — Linidepan')
@section('description', 'Meggi Kurnia Putra adalah Senior Fullstack & Mobile Engineer di balik Linidepan. Lebih dari 9 tahun membangun sistem enterprise, pemerintahan, keuangan, kesehatan, dan UMKM.')
@section('body_class', 'page-about')

@section('content')
    <section class="page-hero page-hero--about">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Tentang Linidepan</p>
                <span class="page-hero__meta" data-reveal>Sejak 2015 — Jakarta</span>
            </div>

            <div class="about-hero-grid">
                <div class="page-hero__title-wrap">
                    <h1 class="page-hero__title" data-reveal>Saya membangun sistem dengan <em>tanggung jawab penuh.</em></h1>
                    <p class="page-hero__lede" data-reveal>Linidepan adalah praktik independen saya, Meggi Kurnia Putra. Anda bekerja langsung dengan developer yang merancang arsitektur, menulis kode, dan mengawal sistem sampai dipakai—tanpa perantara.</p>
                </div>

                <div class="about-collage" data-reveal data-tilt>
                    <div class="about-collage__tile about-collage__tile--dark">
                        <img src="{{ asset('favicon.svg') }}" alt="" width="64" height="64">
                        <p>Direct.<br>Principal-led.</p>
                        <span>JKT / ID</span>
                    </div>
                    <div class="about-collage__tile about-collage__tile--number">
                        <span class="about-collage__big">9+</span>
                        <span class="about-collage__caption">tahun membangun<br>software produksi</span>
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
                    <span>Mulai</span>
                    <strong>2015</strong>
                </div>
                <div class="page-hero__foot-item">
                    <span>Peran</span>
                    <strong>Senior Fullstack &amp; Mobile Engineer</strong>
                </div>
                <div class="page-hero__foot-item">
                    <span>Pendekatan</span>
                    <strong>Direct — Principal-led</strong>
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
                        <p data-reveal>Saya mulai membangun software pada 2015. Sejak awal, saya mengerjakan sistem yang dekat dengan pengguna dan proses sehari-hari—bukan sekadar produk yang tampak baik di presentasi. Dari pengalaman itu saya belajar bahwa hambatan terbesar sering berada di antara sistem, data, dan kebiasaan kerja.</p>
                        <p data-reveal>Selama lebih dari sembilan tahun, saya terlibat dalam sistem skala enterprise, pemerintahan, sekuritas dan keuangan, kesehatan, hingga aplikasi operasional UMKM. Linidepan adalah cara saya bekerja sekarang: fokus, langsung, dan bertanggung jawab penuh dari perancangan sampai deployment.</p>
                    </div>
                    <blockquote class="story-quote" data-reveal>“Saya tidak ingin menjadi vendor yang mengirim fitur. Saya ingin menjadi partner yang membantu proses bisnis berjalan lebih baik.”</blockquote>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--dark values-section">
        <div class="container">
            <x-section-label index="02" label="Prinsip" light />
            <div class="section-heading section-heading--split">
                <h2 data-reveal>Hal yang saya jaga<br>ketika <em>tekanan datang.</em></h2>
                <p data-reveal>Prinsip bukan poster di dinding. Ia terlihat dari keputusan sehari-hari—terutama ketika tenggat mendekat dan pilihan menjadi sulit.</p>
            </div>

            <div class="values-grid">
                @foreach([
                    ['num' => '01', 'title' => 'Masalah sebelum solusi', 'text' => 'Saya memahami proses dan dampaknya sebelum membicarakan fitur atau teknologi.'],
                    ['num' => '02', 'title' => 'Arsitektur sebelum kecepatan', 'text' => 'Kode yang rapi di awal menghemat jauh lebih banyak waktu saat sistem bertumbuh.'],
                    ['num' => '03', 'title' => 'Bisa dirawat', 'text' => 'Saya menulis kode dan dokumentasi untuk tim yang akan merawat sistem setelah saya.'],
                    ['num' => '04', 'title' => 'Jujur soal batasan', 'text' => 'Risiko, ketergantungan, dan hal yang belum diketahui saya sampaikan lebih awal.'],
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
                    <h2 class="statement" data-reveal>Saya bekerja di antara <em>proses bisnis</em> dan <em>rekayasa sistem.</em></h2>
                </div>
                <div class="philosophy-grid__body">
                    <div class="philosophy-item" data-reveal>
                        <span>01 / Arah</span>
                        <h3>Mulai dari proses nyata</h3>
                        <p>Sebelum berbicara fitur, saya memastikan masalahnya dipahami dengan tepat. Kadang solusi terbaik adalah menyederhanakan ruang lingkup, bukan menambah kemampuan.</p>
                    </div>
                    <div class="philosophy-item" data-reveal>
                        <span>02 / Bentuk</span>
                        <h3>Solusi yang mengikuti pekerjaan</h3>
                        <p>Sistem harus mendukung cara kerja tim dan pengecualian yang wajar. Bukan memaksa tim mengikuti alat yang tidak cocok.</p>
                    </div>
                    <div class="philosophy-item" data-reveal>
                        <span>03 / Fondasi</span>
                        <h3>Kode yang menghormati masa depan</h3>
                        <p>Sistem yang baik harus bisa dirawat oleh orang yang belum bertemu saya. Saya menulis kode dan dokumentasi untuk tim yang akan datang.</p>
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
                    ['year' => '2015', 'title' => 'Awal', 'text' => 'Mulai membangun aplikasi web untuk kebutuhan operasional dan bisnis.'],
                    ['year' => '2017', 'title' => 'Sistem enterprise', 'text' => 'Menangani aplikasi dengan proses bisnis kompleks, banyak peran, dan kebutuhan integrasi.'],
                    ['year' => '2019', 'title' => 'Pemerintahan & keuangan', 'text' => 'Terlibat dalam sistem layanan publik, pengelolaan data, dan aplikasi sekuritas yang menuntut ketelitian.'],
                    ['year' => '2022', 'title' => 'Mobile & Flutter', 'text' => 'Memperluas pekerjaan ke aplikasi Android dan iOS lintas platform dengan integrasi API dan alur offline.'],
                    ['year' => '2026', 'title' => 'Linidepan', 'text' => 'Membuka praktik independen: web, mobile, modernisasi sistem, dan integrasi AI yang dikerjakan langsung oleh principal engineer.'],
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
                <h2 data-reveal>Keahlian yang bekerja<br>di <em>masalah yang sama.</em></h2>
                <p data-reveal>Web, mobile, modernisasi, dan AI tidak saya lempar dari satu meja ke meja lain. Semuanya dikerjakan dengan pemahaman yang sama terhadap proses bisnis.</p>
            </div>

            <div class="capability-grid">
                <div class="capability" data-reveal>
                    <span class="capability__num">A</span>
                    <h3>Fullstack web</h3>
                    <p>Membangun aplikasi web dan sistem internal dari antarmuka sampai database.</p>
                    <ul>
                        <li>Laravel &amp; Node.js</li>
                        <li>Angular &amp; React</li>
                        <li>PostgreSQL / MySQL</li>
                        <li>API &amp; integrasi</li>
                    </ul>
                </div>
                <div class="capability" data-reveal>
                    <span class="capability__num">B</span>
                    <h3>Mobile engineering</h3>
                    <p>Aplikasi Android dan iOS lintas platform yang stabil dan siap produksi.</p>
                    <ul>
                        <li>Flutter</li>
                        <li>Integrasi REST API</li>
                        <li>Offline &amp; realtime workflow</li>
                        <li>Notifikasi &amp; sinkronisasi</li>
                    </ul>
                </div>
                <div class="capability" data-reveal>
                    <span class="capability__num">C</span>
                    <h3>Modernisasi sistem</h3>
                    <p>Membenahi sistem lama tanpa menghentikan operasi yang sedang berjalan.</p>
                    <ul>
                        <li>Audit performa database</li>
                        <li>Migrasi legacy</li>
                        <li>Optimasi server</li>
                        <li>Bug fixing fitur kritis</li>
                    </ul>
                </div>
                <div class="capability" data-reveal>
                    <span class="capability__num">D</span>
                    <h3>AI &amp; automation</h3>
                    <p>Integrasi AI yang praktis ke dalam alur kerja, dengan kontrol yang jelas.</p>
                    <ul>
                        <li>Integrasi LLM API</li>
                        <li>Otomatisasi data</li>
                        <li>Asisten cerdas</li>
                        <li>Quality control &amp; review</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Mari berkenalan"
        title="Butuh developer yang bisa Anda ajak bicara langsung?"
        text="Ceritakan satu proses atau proyek yang paling mendesak. Saya akan membantu melihat pendekatan yang paling masuk akal."
        label="Diskusikan Proyek Anda"
    />
@endsection
