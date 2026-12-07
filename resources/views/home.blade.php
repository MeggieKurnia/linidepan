@extends('layouts.app')

@section('title', 'Linidepan — Software Developer Independen | Meggi Kurnia Putra')
@section('description', 'Linidepan adalah studio independen Meggi Kurnia Putra, Senior Fullstack & Mobile Engineer. Anda bekerja langsung dengan developer untuk membangun web app, aplikasi mobile, modernisasi sistem, dan integrasi AI.')
@section('body_class', 'page-home')

@section('content')
    <section class="hero" data-hero>
        <canvas class="hero__canvas" data-tide aria-hidden="true"></canvas>
        <div class="hero__glow" aria-hidden="true"></div>

        <div class="container hero__topline" data-hero-item>
            <span class="hero__topline-item"><i class="hero__topline-dot" aria-hidden="true"></i> Menerima 2 proyek pengembangan kuartal ini</span>
            <span class="hero__topline-item hero__topline-item--meta">Jakarta, ID <span aria-hidden="true">/</span> <span data-clock>--:--</span> WIB</span>
        </div>

        <div class="container hero__grid">
            <div class="hero__copy">
                <p class="eyebrow hero__eyebrow" data-hero-item>
                    <span class="eyebrow__dot"></span>
                    Software developer independen — Jakarta, ID
                </p>

                <h1 class="hero__title">
                    <span class="hero__line"><span class="hero__line-inner">Anda bekerja langsung</span></span>
                    <span class="hero__line"><span class="hero__line-inner">dengan developer</span></span>
                    <span class="hero__line hero__line--serif"><span class="hero__line-inner">yang <em>membangunnya.</em></span></span>
                </h1>

                <div class="hero__lower" data-hero-item>
                    <p class="hero__lede">Linidepan adalah praktik independen Meggi Kurnia Putra—Senior Fullstack &amp; Mobile Engineer dengan pengalaman lebih dari 9 tahun. Tidak ada account manager atau perantara: Anda berdiskusi, merancang, dan menguji sistem langsung bersama orang yang menulis kodenya.</p>
                    <div class="hero__actions">
                        <a class="btn btn--dark" href="#bedah-masalah" data-magnetic>
                            <span>Diskusikan Proyek Anda</span>
                            <span class="btn__icon" aria-hidden="true">
                                <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3M5 3h8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </a>
                        <a class="text-link" href="{{ route('services.index') }}">Lihat layanan <span aria-hidden="true">→</span></a>
                    </div>
                    <p class="hero__microcopy">Untuk founder, CTO, manajer operasional, dan tim IT.</p>
                </div>
            </div>

            <aside class="hero__aside" data-hero-item>
                <div class="hero-orbit" aria-hidden="true">
                    <span class="hero-orbit__ring hero-orbit__ring--one"></span>
                    <span class="hero-orbit__ring hero-orbit__ring--two"></span>
                    <span class="hero-orbit__satellite"></span>
                </div>

                <article class="field-card">
                    <div class="field-card__head">
                        <span class="field-card__live"><i aria-hidden="true"></i> Field log</span>
                        <span>Observasi</span>
                    </div>
                    <h2 class="field-card__title">Masalah tidak selalu ada di dashboard.</h2>
                    <ul class="field-card__list">
                        <li><span>06.40</span><span>Pesanan masuk dari banyak kanal, lalu diketik ulang ke ERP.</span></li>
                        <li><span>09.15</span><span>Stok gudang B tidak cocok dengan catatan pusat. Tidak ada yang tahu sejak kapan.</span></li>
                        <li><span>13.30</span><span>Rekap pengiriman baru selesai setelah jam kerja. Keputusan menunggu besok.</span></li>
                    </ul>
                    <div class="field-card__foot">
                        <span>Pola yang sering saya temui</span>
                        <strong>Manual · Silo · Tidak sinkron</strong>
                    </div>
                </article>

                <div class="hero-note" data-float>
                    <span class="hero-note__index">Sejak 2015</span>
                    <p>Saya bekerja bersama tim operasional, bukan hanya di ruang meeting.</p>
                </div>
            </aside>
        </div>

        <div class="container hero__footer">
            <span class="hero__scroll"><i aria-hidden="true"></i> Gulir untuk masuk</span>
            <span class="hero__coordinates">06°12′S / 106°49′E</span>
            <span class="hero__disciplines">Web <b>·</b> Mobile <b>·</b> Modernisasi <b>·</b> AI Workflow</span>
        </div>
    </section>

    <x-marquee :items="['Custom web application', 'Flutter mobile app', 'System modernization', 'AI workflow automation', 'Laravel · Node.js · React']" class="marquee--after-hero" />

    <section class="section fde-problems" id="masalah">
        <div class="container">
            <x-section-label index="01" label="Masalah yang saya tangani" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Tujuh hambatan yang paling sering <em>menahan pertumbuhan.</em></h2>
                <p data-reveal>Bukan daftar teknologi. Ini adalah titik di mana pekerjaan berhenti menghasilkan nilai karena proses, data, dan sistem tidak tersambung.</p>
            </div>

            <div class="problem-grid">
                @foreach([
                    ['title' => 'Data tersebar di banyak sistem.', 'pain' => 'Informasi pelanggan, stok, penjualan, dan pengiriman tersimpan di ERP, spreadsheet, dan aplikasi terpisah. Setiap laporan harus direkonsiliasi manual sebelum bisa dipercaya.', 'impact' => 'Dampak: keputusan lambat, laporan saling bertentangan, dan tim menghabiskan waktu untuk mencocokkan angka.'],
                    ['title' => 'Input data masih dilakukan manual.', 'pain' => 'Pesanan, faktur, dan data pelanggan diketik ulang dari chat, email, atau kertas ke sistem. Semakin tinggi volume, semakin besar beban administrasi dan risiko salah input.', 'impact' => 'Dampak: biaya administrasi naik, error berulang, dan tim lembur untuk pekerjaan yang seharusnya otomatis.'],
                    ['title' => 'Stok tidak sinkron antar-gudang.', 'pain' => 'Setiap gudang memiliki catatan sendiri. Barang yang tersedia di satu lokasi bisa terlihat kosong di lokasi lain, dan penjualan tetap menerima pesanan yang tidak bisa dipenuhi.', 'impact' => 'Dampak: kehilangan penjualan, pengiriman tertunda, dan kepercayaan pelanggan menurun.'],
                    ['title' => 'Proses approval terlalu panjang.', 'pain' => 'Persetujuan pembelian, penawaran, atau pengeluaran harus melewati banyak pihak melalui chat dan tanda tangan fisik. Tidak ada visibilitas siapa yang sedang menahan proses.', 'impact' => 'Dampak: siklus penjualan dan pengadaan melambat, peluang hilang, dan biaya operasional membengkak.'],
                    ['title' => 'Laporan membutuhkan waktu berhari-hari.', 'pain' => 'Rekap penjualan, produksi, atau pengiriman disusun manual di spreadsheet setiap akhir periode. Angka baru tersedia ketika keputusan sudah terlambat diambil.', 'impact' => 'Dampak: manajemen bersifat reaktif, masalah baru terlihat setelah menjadi kerugian.'],
                    ['title' => 'Sistem lama tidak bisa berkomunikasi dengan sistem baru.', 'pain' => 'ERP lama masih dipakai karena menyimpan data penting, tetapi tidak punya API atau dokumentasi yang memadai. Integrasi baru berakhir dengan file CSV dan pekerjaan manual.', 'impact' => 'Dampak: integrasi mahal, data tetap silo, dan inisiatif digital berhenti di tengah jalan.'],
                    ['title' => 'Ketergantungan terhadap spreadsheet.', 'pain' => 'Proses bisnis penting bergantung pada file yang disalin dari satu orang ke orang lain. Versi bercabang, rumus rusak, dan hanya satu orang yang memahami isinya.', 'impact' => 'Dampak: risiko operasional tinggi, sulit diaudit, dan pengetahuan bisnis terpusat pada individu.'],
                ] as $index => $problem)
                    <article class="problem-card" data-reveal @if($index % 2 === 1) style="--delay: .06s" @endif>
                        <span class="problem-card__index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $problem['title'] }}</h3>
                        <p class="problem-card__pain">{{ $problem['pain'] }}</p>
                        <p class="problem-card__impact">{{ $problem['impact'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section fde-framework" id="layanan">
        <div class="container">
            <x-section-label index="02" label="Layanan" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Empat layanan yang saya kerjakan <em>langsung.</em></h2>
                <p data-reveal>Setiap layanan dimulai dari masalah yang ingin diselesaikan, bukan dari daftar teknologi. Pekerjaan inti saya tangani sendiri, dengan kolaborasi tim kecil bila proyek menuntut demikian.</p>
            </div>

            <div class="capability-grid">
                @foreach([
                    ['num' => 'A', 'title' => 'Custom Web Application & Sistem Internal', 'text' => 'ERP ringan, dashboard operasional, portal bisnis, dan API yang mengikuti proses kerja nyata.', 'items' => ['Laravel & Node.js.', 'Angular & React.', 'PostgreSQL / MySQL.', 'API dan integrasi internal.']],
                    ['num' => 'B', 'title' => 'Mobile App Development', 'text' => 'Aplikasi Android dan iOS lintas platform yang cepat dan stabil dari satu basis kode.', 'items' => ['Flutter untuk Android & iOS.', 'Integrasi REST API.', 'Offline & realtime workflow.', 'Notifikasi dan sinkronisasi data.']],
                    ['num' => 'C', 'title' => 'System Modernization & Bug Fixing', 'text' => 'Membenahi sistem yang sudah berjalan, bukan hanya membangun dari nol.', 'items' => ['Audit performa database.', 'Migrasi sistem legacy.', 'Optimasi server.', 'Perbaikan fitur kritis.']],
                    ['num' => 'D', 'title' => 'AI Workflow & Automation', 'text' => 'Integrasi AI yang masuk akal ke dalam alur kerja bisnis, dengan kontrol dan batas yang jelas.', 'items' => ['Integrasi LLM API.', 'Otomatisasi pengolahan data.', 'Asisten cerdas internal.', 'Review manusia tetap terjaga.']],
                ] as $solution)
                    <article class="capability" data-reveal>
                        <span class="capability__num">{{ $solution['num'] }}</span>
                        <h3>{{ $solution['title'] }}</h3>
                        <p>{{ $solution['text'] }}</p>
                        <ul>
                            @foreach($solution['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>

            <div style="margin-top: clamp(1.6rem, 3vw, 2.5rem);" data-reveal>
                <a class="text-link" href="{{ route('services.index') }}">Pelajari layanan selengkapnya <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="section fde-positioning" id="pengalaman">
        <div class="container">
            <x-section-label index="03" label="Pengalaman" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Sembilan tahun membangun sistem di <em>berbagai sektor.</em></h2>
                <p data-reveal>Sejak 2015 saya terlibat dalam pengembangan sistem yang dipakai sehari-hari—dari aplikasi enterprise dan pemerintahan hingga sekuritas, kesehatan, dan operasional UMKM.</p>
            </div>

            <div class="capability-grid">
                @foreach([
                    ['title' => 'Enterprise & Korporasi', 'text' => 'Sistem internal dengan proses bisnis kompleks, banyak peran, dan kebutuhan integrasi.', 'items' => ['ERP ringan.', 'Dashboard operasional.', 'Portal bisnis.', 'API internal.']],
                    ['title' => 'Pemerintahan', 'text' => 'Aplikasi layanan dan pengelolaan data yang menuntut alur jelas serta jejak audit.', 'items' => ['Aplikasi layanan publik.', 'Pengelolaan data.', 'Role & permission.', 'Pelaporan.']],
                    ['title' => 'Sekuritas & Keuangan', 'text' => 'Sistem yang membutuhkan ketelitian data, keamanan akses, dan perhitungan yang dapat dipercaya.', 'items' => ['Pengolahan transaksi.', 'Rekonsiliasi data.', 'Audit trail.', 'Integrasi layanan keuangan.']],
                    ['title' => 'Kesehatan', 'text' => 'Aplikasi operasional yang membantu alur layanan dan pencatatan tetap rapi.', 'items' => ['Pencatatan operasional.', 'Alur layanan.', 'Manajemen pengguna.', 'Pelaporan.']],
                    ['title' => 'UMKM & Operasional', 'text' => 'Aplikasi praktis yang membantu pemilik usaha bekerja lebih cepat dan terukur.', 'items' => ['Point of sale.', 'Manajemen stok.', 'Aplikasi lapangan.', 'Laporan penjualan.']],
                ] as $industry)
                    <article class="capability" data-reveal>
                        <h3>{{ $industry['title'] }}</h3>
                        <p>{{ $industry['text'] }}</p>
                        <ul>
                            @foreach($industry['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section fde-framework" id="cara-kerja">
        <div class="container">
            <x-section-label index="04" label="Cara saya bekerja" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Empat langkah yang membuat proyek <em>terukur.</em></h2>
                <p data-reveal>Alur kerja yang sama saya pakai untuk proyek kecil maupun besar. Yang berubah adalah ruang lingkupnya, bukan kejelasan prosesnya.</p>
            </div>

            <div class="process-track" data-process-track>
                <span class="process-track__line" aria-hidden="true"><i></i></span>
                @foreach([
                    ['num' => '01', 'title' => 'Diskusi & Pemetaan Kebutuhan', 'meta' => 'Langkah 1', 'points' => ['Konsultasi langsung dengan developer.', 'Pemahaman proses, tujuan, dan batasan.', 'Identifikasi risiko dan ketergantungan awal.'], 'output' => 'Ringkasan kebutuhan dan ruang lingkup awal.'],
                    ['num' => '02', 'title' => 'Proposal Teknis & Estimasi Transparan', 'meta' => 'Langkah 2', 'points' => ['Rincian fitur dan keluaran.', 'Timeline yang realistis.', 'Biaya pasti tanpa biaya tersembunyi.'], 'output' => 'Proposal tertulis yang bisa Anda pegang.'],
                    ['num' => '03', 'title' => 'Pengembangan Bertahap', 'meta' => 'Langkah 3', 'points' => ['Sprint atau milestone yang jelas.', 'Update progres rutin.', 'Demo yang bisa dicoba dan diuji.'], 'output' => 'Progres yang terlihat di setiap milestone.'],
                    ['num' => '04', 'title' => 'Deployment, Dokumentasi & Handover', 'meta' => 'Langkah 4', 'points' => ['Deployment ke lingkungan produksi.', 'Dokumentasi teknis dan panduan.', 'Source code dan akses server milik Anda.'], 'output' => 'Sistem live dan serah terima penuh.'],
                ] as $step)
                    <div class="process-step" data-reveal>
                        <span class="process-step__num">{{ $step['num'] }}</span>
                        <span class="process-step__dot" aria-hidden="true"></span>
                        <h3>{{ $step['title'] }}</h3>
                        <p class="fde-step__meta">{{ $step['meta'] }}</p>
                        <ul class="fde-step__list">
                            @foreach($step['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                        <p class="fde-step__output"><span>Output</span>{{ $step['output'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section fde-proof" id="studi-kasus">
        <div class="container">
            <x-section-label index="05" label="Skenario ilustratif" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Bagaimana masalah operasional bisa <em>diselesaikan.</em></h2>
                <p data-reveal>Skenario di bawah menggambarkan pola pekerjaan yang umum. Nama klien, angka, dan hasil aktual tidak saya tampilkan karena belum diverifikasi untuk publikasi.</p>
            </div>

            <div class="proof-list">
                @foreach(array_slice(config('site.projects'), 0, 2) as $slug => $project)
                    <article class="proof-card" data-reveal>
                        <header class="proof-card__head">
                            <span class="proof-card__sector">{{ $project['category'] }} · Skenario Ilustratif</span>
                            <h3>{{ $project['name'] }}</h3>
                            <p>{{ $project['descriptor'] }}</p>
                        </header>

                        <div class="proof-card__body">
                            <div class="proof-block">
                                <span>Situasi &amp; hambatan</span>
                                <ul>
                                    @foreach($project['existing_process'] as $process)
                                        <li>{{ $process }}</li>
                                    @endforeach
                                    <li>{{ $project['bottleneck'] }}</li>
                                </ul>
                            </div>

                            <div class="proof-block">
                                <span>Solusi yang diusulkan</span>
                                <p>{{ $project['solution'] }}</p>
                            </div>

                            <div class="proof-block">
                                <span>Dampak bisnis</span>
                                <p>{{ $project['impact'] }}</p>
                                <a class="text-link" href="{{ route('work.'.$slug) }}" style="margin-top: .8rem; display: inline-block;">Lihat skenario lengkap <span aria-hidden="true">→</span></a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <p class="proof-note" data-reveal>Semua skenario diberi label Skenario Ilustratif. Angka, nama klien, dan testimoni akan ditambahkan hanya setelah tersedia data terverifikasi.</p>
        </div>
    </section>

    <section class="section section--dark values-section" id="kenapa">
        <div class="container">
            <x-section-label index="06" label="Kenapa Linidepan" light />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Yang membuat kerja sama langsung <em>berbeda.</em></h2>
                <p data-reveal>Anda tidak membeli lapisan presentasi. Anda bekerja dengan orang yang memahami arsitektur, menulis kode, dan bertanggung jawab sampai sistem berjalan.</p>
            </div>

            <div class="values-grid">
                @foreach([
                    ['num' => '01', 'title' => 'Tanpa perantara', 'text' => 'Komunikasi langsung dengan developer yang mengerjakan proyek, bukan account manager.'],
                    ['num' => '02', 'title' => 'Arsitektur yang rapi', 'text' => 'Struktur sistem dirancang agar mudah dipahami, diuji, dan dikembangkan di kemudian hari.'],
                    ['num' => '03', 'title' => 'Transparan soal biaya', 'text' => 'Rincian fitur, timeline, dan biaya disepakati di awal—tanpa kejutan di tengah jalan.'],
                    ['num' => '04', 'title' => 'Tanggung jawab penuh', 'text' => 'Dari perancangan hingga deployment, saya yang mengawal pekerjaan sampai selesai.'],
                    ['num' => '05', 'title' => 'Pengalaman lintas sektor', 'text' => 'Enterprise, pemerintahan, keuangan, kesehatan, dan UMKM memberi sudut pandang yang luas.'],
                    ['num' => '06', 'title' => 'Dokumentasi yang jelas', 'text' => 'Keputusan teknis dicatat agar tim Anda dapat merawat sistem tanpa bergantung pada saya.'],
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

    <section class="section section--dark engagement-section" id="kerja-sama">
        <div class="container">
            <x-section-label index="07" label="Cara bekerja sama" light />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Tiga model kerja sama yang <em>jelas.</em></h2>
                <p data-reveal>Bentuk kerja sama disesuaikan dengan tingkat kejelasan kebutuhan dan kondisi sistem Anda.</p>
            </div>

            <div class="engagement-grid">
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">01</span>
                    <p class="eyebrow eyebrow--light">Sebelum membangun</p>
                    <h3>Konsultasi &amp; Technical Audit</h3>
                    <p>Penilaian arsitektur, performa, dan kualitas kode untuk menemukan hambatan serta prioritas perbaikan.</p>
                    <ul><li>Review arsitektur</li><li>Audit database &amp; server</li><li>Rekomendasi prioritas</li></ul>
                </article>
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">02</span>
                    <p class="eyebrow eyebrow--light">Untuk ruang lingkup yang jelas</p>
                    <h3>Proyek Berbasis Milestone</h3>
                    <p>Pengembangan web, mobile, atau integrasi dengan rincian fitur, timeline, dan biaya yang disepakati.</p>
                    <ul><li>Ruang lingkup terukur</li><li>Sprint &amp; demo rutin</li><li>Serah terima penuh</li></ul>
                </article>
                <article class="engagement-card" data-reveal>
                    <span class="engagement-card__num">03</span>
                    <p class="eyebrow eyebrow--light">Untuk sistem yang berjalan</p>
                    <h3>Retainer &amp; Pendampingan</h3>
                    <p>Perawatan, perbaikan, dan pengembangan berkelanjutan untuk sistem yang sudah dipakai.</p>
                    <ul><li>Maintenance &amp; bug fixing</li><li>Monitoring performa</li><li>Pengembangan bertahap</li></ul>
                </article>
            </div>
        </div>
    </section>

    <section class="section faq-section" id="faq">
        <div class="container">
            <x-section-label index="08" label="Pertanyaan" />
            <div class="faq-grid">
                <div class="faq-grid__head">
                    <h2 data-reveal>Hal yang sering <em>ditanyakan.</em></h2>
                    <p data-reveal>Jawaban di bawah bersifat umum. Detail kerja sama selalu disepakati setelah saya memahami kebutuhan Anda.</p>
                </div>
                <div class="faq-grid__items" data-reveal>
                    <x-faq :items="[
                        ['q' => 'Apakah saya bekerja sendiri?', 'a' => 'Pekerjaan inti saya kerjakan langsung. Untuk kebutuhan tertentu, saya berkolaborasi dengan tim kecil yang sudah saya percaya—tetapi Anda tetap berkomunikasi langsung dengan saya sebagai penanggung jawab.'],
                        ['q' => 'Teknologi apa yang biasa dipakai?', 'a' => 'Untuk web dan sistem internal saya memakai Laravel, Node.js, Angular, React, serta PostgreSQL atau MySQL. Untuk aplikasi mobile saya memakai Flutter. Pilihan akhir selalu disesuaikan dengan kebutuhan proyek.'],
                        ['q' => 'Apakah bisa memperbaiki sistem yang sudah berjalan?', 'a' => 'Bisa. Saya menangani audit performa database, migrasi sistem legacy, optimasi server, dan perbaikan fitur kritis pada aplikasi yang sudah dipakai.'],
                        ['q' => 'Apakah bisa mengintegrasikan AI ke alur kerja?', 'a' => 'Bisa, jika memang cocok. Saya membantu integrasi LLM API, otomatisasi pengolahan data, dan asisten cerdas dengan kontrol kualitas serta jalur review manusia.'],
                        ['q' => 'Bagaimana proses awal kerja sama?', 'a' => 'Dimulai dari diskusi untuk memahami kebutuhan. Setelah itu saya menyusun proposal teknis berisi rincian fitur, timeline, dan estimasi biaya yang transparan.'],
                        ['q' => 'Berapa lama sebuah proyek dikerjakan?', 'a' => 'Durasi bergantung pada kompleksitas dan ruang lingkup. Saya tidak memakai patokan waktu universal; estimasi disampaikan setelah pemetaan kebutuhan awal.'],
                        ['q' => 'Apakah tersedia maintenance?', 'a' => 'Ya. Saya menyediakan opsi retainer untuk perawatan, monitoring, perbaikan, dan pengembangan berkelanjutan sesuai kebutuhan sistem Anda.'],
                        ['q' => 'Apakah source code dan akses server menjadi milik klien?', 'a' => 'Ya. Pada serah terima, source code, dokumentasi, dan akses server sepenuhnya menjadi milik Anda. Ketentuannya juga dicantumkan dalam perjanjian kerja sama.'],
                        ['q' => 'Apakah bisa bekerja secara remote?', 'a' => 'Bisa. Saya bekerja dengan klien dari berbagai kota melalui komunikasi rutin, demo milestone, dan dokumentasi yang jelas.'],
                    ]" />
                </div>
            </div>
        </div>
    </section>

    <section class="section section--dark fde-lead" id="bedah-masalah">
        <div class="container">
            <div class="lead-panel" data-reveal>
                <div class="lead-panel__copy">
                    <p class="eyebrow"><span class="eyebrow__dot"></span> Langkah pertama</p>
                    <h2>Mari bicarakan proyek Anda.</h2>
                    <p>Ceritakan satu masalah atau ide yang paling mendesak. Diskusikan langsung dengan saya untuk menemukan pendekatan teknologi yang tepat—tanpa presentasi penjualan yang panjang.</p>
                    <ul class="lead-points">
                        <li>Saya mendengarkan kebutuhan dan hambatannya lebih dulu.</li>
                        <li>Anda keluar dengan gambaran prioritas yang lebih jelas.</li>
                        <li>Jika saya bukan pihak yang tepat, saya akan mengatakannya.</li>
                    </ul>
                </div>

                <div class="lead-panel__form">
                    @if (session('lead_status'))
                        <div class="form-alert form-alert--success" role="status">
                            <span class="form-alert__icon" aria-hidden="true">✓</span>
                            <div>
                                <strong>Permintaan terkirim.</strong>
                                <p>{{ session('lead_status') }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="form-alert form-alert--error" role="alert">
                            <span class="form-alert__icon" aria-hidden="true">!</span>
                            <div>
                                <strong>Ada yang perlu dilengkapi.</strong>
                                <p>{{ $errors->first() }}</p>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('lead.send') }}" method="POST">
                        @csrf

                        <div class="lead-form__fields">
                            <div class="field">
                                <label for="lead-name">Nama &amp; jabatan</label>
                                <input id="lead-name" name="name" type="text" value="{{ old('name') }}" placeholder="Contoh: Rani Hartono, Head of Operations" required>
                                @error('name')
                                    <span class="field__error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="lead-company">Perusahaan &amp; industri</label>
                                <input id="lead-company" name="company" type="text" value="{{ old('company') }}" placeholder="Contoh: Distribusi FMCG, 3 gudang" required>
                                @error('company')
                                    <span class="field__error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="lead-problem">Masalah atau proyek yang ingin dibahas</label>
                                <textarea id="lead-problem" name="problem" rows="4" placeholder="Contoh: Stok antar-gudang tidak sinkron dan rekap penjualan masih manual." required>{{ old('problem') }}</textarea>
                                @error('problem')
                                    <span class="field__error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <button class="btn btn--clay lead-form__submit" type="submit">
                            <span>Diskusikan Proyek Anda</span>
                            <span class="btn__icon" aria-hidden="true">
                                <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3M5 3h8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </button>
                        <p class="lead-form__note">Saya membalas dalam 1–2 hari kerja. Data Anda hanya digunakan untuk menindaklanjuti diskusi ini.</p>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
