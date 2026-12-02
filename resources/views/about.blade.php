@extends('layouts.app')

@section('title', 'Tentang LiniDepan — Studio kecil dengan rasa ingin tahu besar')
@section('description', 'Kenali LiniDepan: software house independen di Jakarta yang percaya bahwa produk digital terbaik lahir dari rasa ingin tahu, kejelasan, dan perhatian pada detail.')
@section('body_class', 'page-about')

@section('content')
    <section class="page-hero page-hero--about">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Tentang studio</p>
                <span class="page-hero__meta" data-reveal>Est. 2018 — Jakarta</span>
            </div>

            <div class="about-hero-grid">
                <div class="page-hero__title-wrap">
                    <h1 class="page-hero__title" data-reveal>Studio kecil dengan rasa ingin tahu <em>besar.</em></h1>
                    <p class="page-hero__lede" data-reveal>Kami percaya software terbaik lahir dari orang-orang yang cukup dekat untuk mendengar, dan cukup sabar untuk merawat detail.</p>
                </div>

                <div class="about-collage" data-reveal data-tilt>
                    <div class="about-collage__tile about-collage__tile--dark">
                        <img src="{{ asset('images/logo-light.svg') }}" alt="" width="64" height="64">
                        <p>Small by choice.<br>Careful by design.</p>
                        <span>YOG / ID</span>
                    </div>
                    <div class="about-collage__tile about-collage__tile--number">
                        <span class="about-collage__big">08</span>
                        <span class="about-collage__caption">tahun belajar<br>dan membangun</span>
                    </div>
                    <div class="about-collage__tile about-collage__tile--note">
                        <span class="about-collage__stamp">✳</span>
                        <p>“Produk yang baik terasa seperti percakapan yang dipahami.”</p>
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
                    <span>Tim</span>
                    <strong>18 orang</strong>
                </div>
                <div class="page-hero__foot-item">
                    <span>Disiplin</span>
                    <strong>Strategy — Design — Engineering</strong>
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
                    <p class="story-grid__caption">Satu meja yang terlalu penuh, satu pertanyaan yang belum selesai.</p>
                </div>
                <div class="story-grid__text">
                    <h2 class="statement" data-reveal>Berawal dari keinginan membuat hal yang <em>tidak cepat usang.</em></h2>
                    <div class="story-columns">
                        <p data-reveal>LiniDepan dimulai pada 2018 oleh tiga orang yang bekerja dari meja yang sama. Kami menerima proyek kecil: satu halaman profil, satu toko online, satu sistem pencatatan sederhana. Tetapi dari proyek-proyek itu kami belajar satu hal yang tetap kami bawa sampai sekarang: pekerjaan terbaik muncul ketika kita punya waktu untuk bertanya.</p>
                        <p data-reveal>Hari ini kami adalah studio yang lebih besar, tetapi masih memilih cara kerja yang dekat. Kami tidak mengambil semua proyek. Kami memilih yang membuat kami ingin tahu, yang punya masalah nyata, dan yang memberi ruang untuk membangun sesuatu dengan benar—bukan hanya cepat.</p>
                    </div>
                    <blockquote class="story-quote" data-reveal>“Kami tidak ingin menjadi studio yang paling banyak dikenal. Kami ingin menjadi studio yang diingat karena produknya terasa menyenangkan digunakan.”</blockquote>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--dark values-section">
        <div class="container">
            <x-section-label index="02" label="Nilai" light />
            <div class="section-heading section-heading--split">
                <h2 data-reveal>Hal yang kami jaga<br>ketika <em>tekanan datang.</em></h2>
                <p data-reveal>Nilai bukan poster di dinding. Ia terlihat dari keputusan sehari-hari—terutama ketika tenggat mendekat dan pilihan menjadi sulit.</p>
            </div>

            <div class="values-grid">
                @foreach([
                    ['num' => '01', 'title' => 'Jujur lebih awal', 'text' => 'Kami lebih memilih percakapan sulit di awal daripada kejutan di akhir. Batasan, risiko, dan hal yang belum diketahui disampaikan terbuka.'],
                    ['num' => '02', 'title' => 'Rasa ingin tahu', 'text' => 'Kami tidak menganggap solusi pertama adalah yang terbaik. Setiap proyek dimulai dengan keinginan untuk memahami sebelum menjawab.'],
                    ['num' => '03', 'title' => 'Rawat detail', 'text' => 'Detail bukan hiasan. Ia adalah bentuk hormat pada waktu dan perhatian orang yang akan memakai produk kita.'],
                    ['num' => '04', 'title' => 'Tumbuh bersama', 'text' => 'Kami ingin produk dan tim partner kami menjadi lebih kuat setelah bekerja bersama. Bukan bergantung pada kami selamanya.'],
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
                    <h2 class="statement" data-reveal>Kami bekerja di antara <em>logika</em> dan <em>rasa.</em></h2>
                </div>
                <div class="philosophy-grid__body">
                    <div class="philosophy-item" data-reveal>
                        <span>01 / Arah</span>
                        <h3>Mulai dari masalah yang benar</h3>
                        <p>Sebelum berbicara fitur, kami memastikan masalahnya dipahami dengan tepat. Kadang solusi terbaik adalah menyederhanakan ruang lingkup, bukan menambah kemampuan.</p>
                    </div>
                    <div class="philosophy-item" data-reveal>
                        <span>02 / Bentuk</span>
                        <h3>Desain untuk kejelasan</h3>
                        <p>Kami merancang antarmuka yang memberi ruang bagi pengguna untuk berpikir. Karakter hadir lewat detail yang tepat, bukan lewat kebisingan visual.</p>
                    </div>
                    <div class="philosophy-item" data-reveal>
                        <span>03 / Fondasi</span>
                        <h3>Kode yang menghormati masa depan</h3>
                        <p>Sistem yang baik harus bisa dirawat oleh orang yang belum bertemu kita. Kami menulis kode dan dokumentasi untuk tim yang akan datang setelah kami.</p>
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
                    ['year' => '2018', 'title' => 'Mulai dari satu meja', 'text' => 'LiniDepan berdiri dengan tiga orang, satu proyek pertama, dan kebiasaan menulis catatan keputusan.'],
                    ['year' => '2020', 'title' => 'Belajar membangun sistem', 'text' => 'Pekerjaan internal tools membawa kami lebih dalam ke alur operasi, data, dan kebutuhan tim yang saling bergantung.'],
                    ['year' => '2022', 'title' => 'Ruang studio sendiri', 'text' => 'Kami pindah ke Prawirotaman dan mulai membentuk tim lintas disiplin yang bekerja dalam satu ruangan.'],
                    ['year' => '2024', 'title' => 'Produk yang lebih beragam', 'text' => 'Dari pendidikan sampai retail, kami memperluas cara pandang tanpa meninggalkan pendekatan yang dekat.'],
                    ['year' => '2026', 'title' => 'Tetap kecil, tetap penasaran', 'text' => 'Delapan tahun kemudian, kami masih memilih proyek yang membuat kami ingin tahu dan partner yang ingin tumbuh bersama.'],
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
                <h2 data-reveal>Disiplin yang duduk<br>di <em>meja yang sama.</em></h2>
                <p data-reveal>Strategi, desain, dan engineering tidak kami lempar dari satu meja ke meja lain. Mereka bekerja bersama sejak percakapan pertama.</p>
            </div>

            <div class="capability-grid">
                <div class="capability" data-reveal>
                    <span class="capability__num">A</span>
                    <h3>Strategy & research</h3>
                    <p>Menemukan masalah yang layak diselesaikan dan memetakan jalan paling masuk akal.</p>
                    <ul>
                        <li>Discovery workshop</li>
                        <li>User research</li>
                        <li>Product roadmap</li>
                        <li>Information architecture</li>
                    </ul>
                </div>
                <div class="capability" data-reveal>
                    <span class="capability__num">B</span>
                    <h3>Design & experience</h3>
                    <p>Membentuk produk yang jelas, punya karakter, dan tidak membuat pengguna merasa bodoh.</p>
                    <ul>
                        <li>UX/UI design</li>
                        <li>Design systems</li>
                        <li>Prototyping</li>
                        <li>Brand digital</li>
                    </ul>
                </div>
                <div class="capability" data-reveal>
                    <span class="capability__num">C</span>
                    <h3>Engineering</h3>
                    <p>Membangun fondasi yang cepat, aman, dan cukup rapi untuk dirawat bertahun-tahun.</p>
                    <ul>
                        <li>Laravel & PHP</li>
                        <li>JavaScript & TypeScript</li>
                        <li>React & React Native</li>
                        <li>Cloud & integration</li>
                    </ul>
                </div>
                <div class="capability" data-reveal>
                    <span class="capability__num">D</span>
                    <h3>Care & growth</h3>
                    <p>Menemani produk setelah rilis: mengukur, memperbaiki, dan menumbuhkan tanpa kehilangan arah.</p>
                    <ul>
                        <li>Analytics</li>
                        <li>Performance audit</li>
                        <li>Accessibility</li>
                        <li>Iteration support</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Mari berkenalan"
        title="Butuh tim yang mau memahami sebelum membangun?"
        text="Kami membuka beberapa slot proyek setiap kuartal agar setiap partner mendapat perhatian yang cukup."
        label="Mulai percakapan"
    />
@endsection
