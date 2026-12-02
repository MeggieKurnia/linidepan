@extends('layouts.app')

@section('title', 'LiniDepan — Rekayasa Sistem & Otomasi AI di Lapangan Operasional')
@section('description', 'LiniDepan menerjunkan engineer ke lapangan operasional untuk merekayasa sistem, otomasi AI, dan integrasi data yang siap produksi—dalam minggu, bukan bulan.')
@section('body_class', 'page-home')

@section('content')
    <section class="hero" data-hero>
        <canvas class="hero__canvas" data-tide aria-hidden="true"></canvas>
        <div class="hero__glow" aria-hidden="true"></div>

        <div class="container hero__topline" data-hero-item>
            <span class="hero__topline-item"><i class="hero__topline-dot" aria-hidden="true"></i> Menerima 2 proyek intervensi kuartal ini</span>
            <span class="hero__topline-item hero__topline-item--meta">Jakarta, ID <span aria-hidden="true">/</span> <span data-clock>--:--</span> WIB</span>
        </div>

        <div class="container hero__grid">
            <div class="hero__copy">
                <p class="eyebrow hero__eyebrow" data-hero-item>
                    <span class="eyebrow__dot"></span>
                    Rekayasa sistem & otomasi AI — Jakarta, ID
                </p>

                <h1 class="hero__title">
                    <span class="hero__line"><span class="hero__line-inner">Kami tidak</span></span>
                    <span class="hero__line"><span class="hero__line-inner">menunggu brief.</span></span>
                    <span class="hero__line hero__line--serif"><span class="hero__line-inner">Kami masuk ke <em>lapangan.</em></span></span>
                </h1>

                <div class="hero__lower" data-hero-item>
                    <p class="hero__lede">LiniDepan menerjunkan engineer langsung ke proses bisnis Anda untuk menemukan bottleneck yang tidak muncul di ruang meeting—lalu membangun AI workflow, integrasi ERP, dan sistem yang siap produksi. Dalam minggu, bukan bulan.</p>
                    <div class="hero__actions">
                        <a class="btn btn--dark" href="#bedah-masalah" data-magnetic>
                            <span>Bedah Masalah Operasional</span>
                            <span class="btn__icon" aria-hidden="true">
                                <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3M5 3h8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </a>
                        <a class="text-link" href="#studi-kasus">Lihat Studi Kasus <span aria-hidden="true">→</span></a>
                    </div>
                    <p class="hero__microcopy">30 menit. Tanpa komitmen. Tanpa proposal tebal.</p>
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
                        <span>Minggu 1</span>
                    </div>
                    <h2 class="field-card__title">Masalah tidak selalu ada di dashboard.</h2>
                    <ul class="field-card__list">
                        <li><span>06.40</span><span>Admin menyalin 40 pesanan dari WhatsApp ke ERP, satu per satu.</span></li>
                        <li><span>09.15</span><span>Stok gudang B berbeda dengan catatan pusat. Tidak ada yang tahu sejak kapan.</span></li>
                        <li><span>13.30</span><span>Rekap pengiriman baru dibuat setelah jam kerja. Keputusan menunggu besok.</span></li>
                    </ul>
                    <div class="field-card__foot">
                        <span>Bottleneck terverifikasi</span>
                        <strong>3 titik</strong>
                    </div>
                </article>

                <div class="hero-note" data-float>
                    <span class="hero-note__index">Sejak 2018</span>
                    <p>Engineer kami bekerja di lantai operasional, bukan hanya di ruang meeting.</p>
                </div>
            </aside>
        </div>

        <div class="container hero__footer">
            <span class="hero__scroll"><i aria-hidden="true"></i> Gulir untuk masuk</span>
            <span class="hero__coordinates">06°12′S / 106°49′E</span>
            <span class="hero__disciplines">Embedded <b>·</b> 2–4 minggu <b>·</b> Production-ready</span>
        </div>
    </section>

    <x-marquee :items="['Field discovery', 'AI workflow automation', 'Legacy ERP integration', 'Production hardening', 'Real-time field sync']" class="marquee--after-hero" />

    <section class="section fde-positioning" id="pendekatan">
        <div class="container">
            <x-section-label index="01" label="Kenapa berbeda" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Anda tidak kekurangan pilihan. <em>Anda kekurangan hasil.</em></h2>
                <p data-reveal>Ada yang lambat tapi rapi. Ada yang cepat tapi rapuh. Kami memilih jalur yang lebih sulit: masuk ke lapangan, membangun yang benar-benar dipakai, lalu memastikan ia tetap jalan.</p>
            </div>

            <div class="position-grid">
                <article class="position-card" data-reveal>
                    <span class="position-card__tag">Software house tradisional</span>
                    <h3>Menunggu brief, menjual jam kerja.</h3>
                    <ul>
                        <li>Mulai dari daftar fitur, bukan akar masalah.</li>
                        <li>Berbulan-bulan untuk rilis pertama.</li>
                        <li>Integrasi dianggap proyek terpisah.</li>
                        <li>Dampak bisnis baru terlihat di akhir.</li>
                    </ul>
                    <p class="position-card__foot">Rapi, tapi lambat.</p>
                </article>

                <article class="position-card" data-reveal style="--delay: .08s">
                    <span class="position-card__tag">Tools AI / no-code instan</span>
                    <h3>Menang di demo, mentok di produksi.</h3>
                    <ul>
                        <li>Cepat membuat prototipe yang meyakinkan.</li>
                        <li>Rapuh saat volume dan variasi naik.</li>
                        <li>Mentok di API, hak akses, dan data kotor.</li>
                        <li>Sulit diaudit dan dirawat jangka panjang.</li>
                    </ul>
                    <p class="position-card__foot">Cepat, tapi rapuh.</p>
                </article>

                <article class="position-card position-card--feature" data-reveal style="--delay: .16s">
                    <span class="position-card__tag">Forward deployed engineering</span>
                    <h3>Masuk lapangan, bangun yang dipakai.</h3>
                    <ul>
                        <li>Mulai dari observasi proses dan audit data.</li>
                        <li>Rilis irisan solusi dalam hitungan minggu.</li>
                        <li>Dirancang untuk ERP, database, dan sistem lama.</li>
                        <li>Diuji untuk reliability, keamanan, dan audit.</li>
                    </ul>
                    <p class="position-card__foot">Embedded. Terukur. Bisa dirawat.</p>
                </article>
            </div>

            <p class="position-note" data-reveal>Kalau tujuan Anda hanya menambah fitur, kami mungkin bukan pilihan pertama. Kalau tujuan Anda membuat operasional lebih cepat, lebih akurat, dan lebih murah dijalankan—itu pekerjaan kami.</p>
        </div>
    </section>

    <section class="section fde-framework" id="cara-kerja">
        <div class="container">
            <x-section-label index="02" label="Cara kami bekerja" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Dari masalah lapangan menjadi sistem produksi dalam <em>4 minggu.</em></h2>
                <p data-reveal>Tidak ada discovery tanpa akhir. Setiap minggu punya output yang bisa Anda lihat, uji, dan nilai—bukan hanya slide.</p>
            </div>

            <div class="process-track process-track--three" data-process-track>
                <span class="process-track__line" aria-hidden="true"><i></i></span>
                @foreach([
                    [
                        'num' => '01',
                        'title' => 'Field Discovery & Audit',
                        'meta' => 'Minggu 1 · Memahami sebelum membangun',
                        'points' => [
                            'Observasi alur kerja harian.',
                            'Wawancara operator dan supervisor.',
                            'Audit sumber serta kualitas data.',
                            'Ukur baseline waktu, error, dan volume.',
                        ],
                        'output' => 'Peta bottleneck, baseline metrik, dan prioritas solusi.',
                    ],
                    [
                        'num' => '02',
                        'title' => 'Rapid Prototyping & Integration',
                        'meta' => 'Minggu 2–3 · Membangun bagian paling berdampak',
                        'points' => [
                            'Prototipe di atas data riil.',
                            'Integrasi ERP, database, dan sistem lama.',
                            'Uji coba langsung bersama operator.',
                            'Iterasi berdasarkan hambatan nyata.',
                        ],
                        'output' => 'Irisan solusi yang berjalan dan sudah dipakai tim.',
                    ],
                    [
                        'num' => '03',
                        'title' => 'Deployment & Reliability',
                        'meta' => 'Minggu 4 · Aman dipakai setiap hari',
                        'points' => [
                            'Autentikasi dan hak akses.',
                            'Logging, monitoring, error handling.',
                            'Uji beban dan skenario gagal.',
                            'Pelatihan dan serah terima.',
                        ],
                        'output' => 'Sistem produksi, dokumentasi, dan tim yang siap merawatnya.',
                    ],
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

    <section class="section fde-problems" id="masalah">
        <div class="container">
            <x-section-label index="03" label="Yang kami selesaikan" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Empat masalah operasional yang paling sering <em>kami bedah.</em></h2>
                <p data-reveal>Bukan daftar teknologi. Ini adalah titik di mana pekerjaan manusia berhenti menghasilkan nilai karena sistem, data, dan lapangan tidak tersambung.</p>
            </div>

            <div class="problem-grid">
                <article class="problem-card" data-reveal>
                    <span class="problem-card__index">01</span>
                    <h3>Operasional macet karena data masih dipindah tangan.</h3>
                    <p class="problem-card__pain">Pesanan masuk lewat WhatsApp, invoice berupa PDF, rekap di Excel, dan keputusan menunggu satu orang yang paham semuanya. Volume naik, tim menambah jam kerja.</p>
                    <div class="problem-card__solution">
                        <span>Yang kami bangun</span>
                        <strong>AI Agent & Workflow Automation</strong>
                        <p>Pengambilan data otomatis, klasifikasi pesanan, validasi, dan sinkronisasi ke sistem tujuan—dengan jalur eskalasi untuk kasus yang tidak standar.</p>
                    </div>
                    <p class="problem-card__impact">Dampak: waktu proses turun, human error berkurang, tim pindah ke pekerjaan yang butuh penilaian.</p>
                </article>

                <article class="problem-card" data-reveal style="--delay: .06s">
                    <span class="problem-card__index">02</span>
                    <h3>Sistem lama menahan Anda, tetapi tidak bisa dibuang.</h3>
                    <p class="problem-card__pain">ERP sudah berjalan sepuluh tahun, database-nya tidak terdokumentasi, dan setiap integrasi baru berakhir dengan kerja manual atau file CSV tengah malam.</p>
                    <div class="problem-card__solution">
                        <span>Yang kami bangun</span>
                        <strong>Data Readiness & Bridge Layer</strong>
                        <p>Lapisan integrasi yang membaca, membersihkan, dan menyatukan data dari ERP, spreadsheet, dan aplikasi lapangan tanpa menghentikan operasi.</p>
                    </div>
                    <p class="problem-card__impact">Dampak: satu sumber kebenaran, laporan lebih cepat, dan sistem baru bisa hidup berdampingan dengan yang lama.</p>
                </article>

                <article class="problem-card" data-reveal style="--delay: .12s">
                    <span class="problem-card__index">03</span>
                    <h3>Prototipe AI berhenti di tahap demo.</h3>
                    <p class="problem-card__pain">Model sudah dibuat, presentasinya meyakinkan, tetapi belum ada yang berani memakainya untuk keputusan atau uang sungguhan. Tidak ada monitoring, tidak ada audit trail.</p>
                    <div class="problem-card__solution">
                        <span>Yang kami bangun</span>
                        <strong>Production Hardening & System Connector</strong>
                        <p>Kontrol akses, logging, evaluasi kualitas, penanganan kegagalan, dan koneksi aman ke sistem bisnis yang sudah ada.</p>
                    </div>
                    <p class="problem-card__impact">Dampak: AI berpindah dari slide ke alur kerja harian—terukur, bisa diaudit, dan bisa dihentikan saat perlu.</p>
                </article>

                <article class="problem-card" data-reveal style="--delay: .18s">
                    <span class="problem-card__index">04</span>
                    <h3>Lapangan bergerak lebih cepat dari sistem pusat.</h3>
                    <p class="problem-card__pain">Sales, teknisi, dan tim gudang mencatat di kertas atau grup chat. Data baru sampai ke kantor keesokan harinya, sering sudah tidak relevan.</p>
                    <div class="problem-card__solution">
                        <span>Yang kami bangun</span>
                        <strong>Real-Time Field Sync</strong>
                        <p>Aplikasi lapangan ringan yang tetap bekerja saat sinyal buruk, lalu menyinkronkan data, foto, dan status ke pusat secara konsisten.</p>
                    </div>
                    <p class="problem-card__impact">Dampak: keputusan dibuat dengan data hari ini, bukan data kemarin; konflik jadwal dan stok berkurang.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section fde-proof" id="studi-kasus">
        <div class="container">
            <x-section-label index="04" label="Bukti lapangan" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Yang berubah bukan hanya sistemnya. <em>Angkanya juga.</em></h2>
                <p data-reveal>Kami menilai keberhasilan dari waktu yang kembali, error yang hilang, dan keputusan yang lebih cepat—bukan dari jumlah fitur yang dirilis.</p>
            </div>

            <div class="proof-list">
                <article class="proof-card" data-reveal>
                    <header class="proof-card__head">
                        <span class="proof-card__sector">Distribusi & Logistik</span>
                        <h3>Distributor bahan bangunan nasional</h3>
                        <p>14 gudang · 220 personel lapangan · volume pesanan naik 30% dalam setahun</p>
                    </header>

                    <div class="proof-card__body">
                        <div class="proof-block">
                            <span>Situasi awal</span>
                            <ul>
                                <li>Pesanan dan stok dicatat di empat tempat berbeda.</li>
                                <li>Rekonsiliasi gudang memakan lima hari kerja.</li>
                                <li>Tim pusat baru tahu masalah pengiriman setelah pelanggan menelepon.</li>
                            </ul>
                        </div>

                        <div class="proof-block">
                            <span>Intervensi FDE</span>
                            <p>Kami menghabiskan minggu pertama di gudang dan kantor pusat, memetakan alur pesanan hingga pengiriman. Solusinya: agen otomasi untuk validasi pesanan, lapisan integrasi ke ERP lama, dan sinkronisasi stok antar-gudang dengan peringatan dini.</p>
                        </div>

                        <div class="proof-block">
                            <span>Dampak terukur</span>
                            <div class="proof-metrics">
                                <div class="proof-metric"><strong>12 → 2</strong><small>menit input per pesanan</small></div>
                                <div class="proof-metric"><strong>8% → 1,2%</strong><small>selisih stok gudang</small></div>
                                <div class="proof-metric"><strong>5 hari → 1 hari</strong><small>waktu rekonsiliasi</small></div>
                                <div class="proof-metric"><strong>+11 poin</strong><small>on-time in-full delivery</small></div>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="proof-card" data-reveal style="--delay: .08s">
                    <header class="proof-card__head">
                        <span class="proof-card__sector">B2B Alat Industri</span>
                        <h3>Pemasok peralatan industri dan MRO</h3>
                        <p>60 sales · 4.000+ SKU · siklus penawaran panjang dengan spesifikasi teknis</p>
                    </header>

                    <div class="proof-card__body">
                        <div class="proof-block">
                            <span>Situasi awal</span>
                            <ul>
                                <li>Setiap penawaran butuh enam hari karena dicek manual.</li>
                                <li>Sales dan tim teknis saling menunggu informasi.</li>
                                <li>Kesalahan harga dan spesifikasi mencapai 15%.</li>
                            </ul>
                        </div>

                        <div class="proof-block">
                            <span>Intervensi FDE</span>
                            <p>Kami membangun asisten penawaran yang membaca katalog dan riwayat harga, mencocokkan spesifikasi, serta menyiapkan draf untuk ditinjau tim teknis. Terintegrasi ke sistem stok dan hak akses yang sudah ada, dengan jejak audit setiap perubahan.</p>
                        </div>

                        <div class="proof-block">
                            <span>Dampak terukur</span>
                            <div class="proof-metrics">
                                <div class="proof-metric"><strong>6 hari → 8 jam</strong><small>waktu penyusunan penawaran</small></div>
                                <div class="proof-metric"><strong>15% → 2%</strong><small>error harga dan spesifikasi</small></div>
                                <div class="proof-metric"><strong>+18%</strong><small>win rate penawaran</small></div>
                                <div class="proof-metric"><strong>40 jam</strong><small>waktu tim teknis kembali per bulan</small></div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <p class="proof-note" data-reveal>Ilustrasi kasus berdasarkan pola intervensi nyata. Angka dan identitas disamarkan sesuai permintaan klien.</p>
        </div>
    </section>

    <section class="section section--dark fde-lead" id="bedah-masalah">
        <div class="container">
            <div class="lead-panel" data-reveal>
                <div class="lead-panel__copy">
                    <p class="eyebrow"><span class="eyebrow__dot"></span> Langkah pertama</p>
                    <h2>Ceritakan satu masalah operasional terbesar Anda. Kami akan mendengarkan tanpa proposal tebal.</h2>
                    <p>Dalam sesi 30 menit, kami memetakan proses yang mengganggu, menanyakan pertanyaan yang jarang ditanyakan vendor, lalu memberi tahu dengan jujur apakah ini bisa diselesaikan dalam hitungan minggu—atau belum layak dikerjakan.</p>
                    <ul class="lead-points">
                        <li>Tanpa biaya, tanpa komitmen, tanpa presentasi penjualan.</li>
                        <li>Anda keluar dengan peta bottleneck dan prioritas tindakan.</li>
                        <li>Kalau kami bukan pihak yang tepat, kami akan mengatakannya.</li>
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
                                <input id="lead-company" name="company" type="text" value="{{ old('company') }}" placeholder="Contoh: Distribusi bahan bangunan, 14 gudang" required>
                                @error('company')
                                    <span class="field__error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="lead-problem">Masalah operasional yang paling mengganggu</label>
                                <textarea id="lead-problem" name="problem" rows="4" placeholder="Contoh: Rekap stok dari 14 gudang masih manual dan sering selisih." required>{{ old('problem') }}</textarea>
                                @error('problem')
                                    <span class="field__error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <button class="btn btn--clay lead-form__submit" type="submit">
                            <span>Jadwalkan Sesi 30 Menit</span>
                            <span class="btn__icon" aria-hidden="true">
                                <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3M5 3h8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </button>
                        <p class="lead-form__note">Kami membalas dalam 1 hari kerja. Data Anda hanya digunakan untuk menjadwalkan sesi ini.</p>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
