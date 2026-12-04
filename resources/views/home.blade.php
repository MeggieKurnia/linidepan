@extends('layouts.app')

@section('title', 'LiniDepan — Operational Engineering untuk Efisiensi Bisnis')
@section('description', 'LiniDepan membantu perusahaan menengah dan besar membenahi proses operasional melalui otomasi, integrasi sistem, dan software kustom yang siap produksi.')
@section('body_class', 'page-home')

@section('content')
    <section class="hero" data-hero>
        <canvas class="hero__canvas" data-tide aria-hidden="true"></canvas>
        <div class="hero__glow" aria-hidden="true"></div>

        <div class="container hero__topline" data-hero-item>
            <span class="hero__topline-item"><i class="hero__topline-dot" aria-hidden="true"></i> Menerima 2 engagement operasional kuartal ini</span>
            <span class="hero__topline-item hero__topline-item--meta">Jakarta, ID <span aria-hidden="true">/</span> <span data-clock>--:--</span> WIB</span>
        </div>

        <div class="container hero__grid">
            <div class="hero__copy">
                <p class="eyebrow hero__eyebrow" data-hero-item>
                    <span class="eyebrow__dot"></span>
                    Operational engineering — Jakarta, ID
                </p>

                <h1 class="hero__title">
                    <span class="hero__line"><span class="hero__line-inner">Kami membenahi</span></span>
                    <span class="hero__line"><span class="hero__line-inner">operasional bisnis</span></span>
                    <span class="hero__line hero__line--serif"><span class="hero__line-inner">lewat <em>rekayasa teknologi.</em></span></span>
                </h1>

                <div class="hero__lower" data-hero-item>
                    <p class="hero__lede">LiniDepan membantu perusahaan mengatasi proses manual, sistem yang terpisah, dan data yang tidak sinkron—melalui otomasi, integrasi, dan software kustom yang siap produksi. Kami tidak menunggu brief. Kami masuk ke lapangan.</p>
                    <div class="hero__actions">
                        <a class="btn btn--dark" href="#bedah-masalah" data-magnetic>
                            <span>Diskusikan Masalah Operasional Anda</span>
                            <span class="btn__icon" aria-hidden="true">
                                <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3M5 3h8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </a>
                        <a class="text-link" href="{{ route('services.index') }}">Lihat Solusi Kami <span aria-hidden="true">→</span></a>
                    </div>
                    <p class="hero__microcopy">Untuk CEO, COO, CTO, Head of Operations, dan IT Director.</p>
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
                        <span>Pola yang sering kami temui</span>
                        <strong>Manual · Silo · Tidak sinkron</strong>
                    </div>
                </article>

                <div class="hero-note" data-float>
                    <span class="hero-note__index">Sejak 2018</span>
                    <p>Engineer kami bekerja bersama tim operasional, bukan hanya di ruang meeting.</p>
                </div>
            </aside>
        </div>

        <div class="container hero__footer">
            <span class="hero__scroll"><i aria-hidden="true"></i> Gulir untuk masuk</span>
            <span class="hero__coordinates">06°12′S / 106°49′E</span>
            <span class="hero__disciplines">Discovery <b>·</b> Integrasi <b>·</b> Otomasi <b>·</b> Production-ready</span>
        </div>
    </section>

    <x-marquee :items="['Operational automation', 'ERP & API integration', 'Custom internal systems', 'Data synchronization', 'Business process improvement']" class="marquee--after-hero" />

    <section class="section fde-problems" id="masalah">
        <div class="container">
            <x-section-label index="01" label="Masalah operasional" />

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

    <section class="section fde-framework" id="solusi">
        <div class="container">
            <x-section-label index="02" label="Solusi" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Empat cara kami memperbaiki <em>operasional.</em></h2>
                <p data-reveal>Setiap layanan dimulai dari masalah yang ingin diselesaikan, bukan dari daftar teknologi. Kami memilih pendekatan yang paling masuk akal untuk proses Anda.</p>
            </div>

            <div class="capability-grid">
                @foreach([
                    ['num' => 'A', 'title' => 'Operational Automation', 'text' => 'Mengurangi pekerjaan berulang dan mempercepat keputusan dengan alur yang terukur.', 'items' => ['Otomatisasi pekerjaan berulang.', 'AI agent dan workflow automation.', 'Approval dan reporting automation.']],
                    ['num' => 'B', 'title' => 'Enterprise System Integration', 'text' => 'Menghubungkan sistem yang sudah dipakai agar data bergerak tanpa input ulang.', 'items' => ['ERP integration.', 'API integration.', 'Database synchronization.', 'Legacy system integration.']],
                    ['num' => 'C', 'title' => 'Custom Software Engineering', 'text' => 'Membangun aplikasi internal yang mengikuti proses bisnis, bukan memaksa proses mengikuti alat.', 'items' => ['Internal business applications.', 'Inventory management.', 'Distribution management.', 'Operational dashboards.']],
                    ['num' => 'D', 'title' => 'Data & Operational Intelligence', 'text' => 'Membuat data operasional tersedia tepat waktu dan bisa dipercaya untuk pengambilan keputusan.', 'items' => ['Real-time data synchronization.', 'Reporting automation.', 'Business monitoring.', 'Operational analytics.']],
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

    <section class="section fde-positioning" id="industri">
        <div class="container">
            <x-section-label index="03" label="Industri" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Konteks industri menentukan <em>solusinya.</em></h2>
                <p data-reveal>Kami mempelajari cara kerja lapangan sebelum merancang sistem. Berikut area yang paling sering kami tangani.</p>
            </div>

            <div class="capability-grid">
                @foreach([
                    ['title' => 'Distribution & Wholesale', 'text' => 'Menyatukan stok, pesanan, dan penjualan lintas gudang dan kanal.', 'items' => ['Inventory synchronization.', 'Order management.', 'Warehouse operations.', 'Sales reporting.']],
                    ['title' => 'Logistics & Supply Chain', 'text' => 'Memberi visibilitas pada pergerakan barang dan pengiriman.', 'items' => ['Shipment tracking.', 'Delivery management.', 'Fleet operations.', 'Logistics reporting.']],
                    ['title' => 'Manufacturing', 'text' => 'Menghubungkan lantai produksi dengan stok dan pelaporan.', 'items' => ['Production monitoring.', 'Inventory integration.', 'Production reporting.', 'Operational workflow.']],
                    ['title' => 'FMCG', 'text' => 'Menjaga distribusi dan penjualan lapangan tetap sinkron.', 'items' => ['Distribution monitoring.', 'Sales order synchronization.', 'Stock visibility.', 'Field sales automation.']],
                    ['title' => 'Property & Construction', 'text' => 'Memantau proyek, pengadaan, dan material secara terukur.', 'items' => ['Project monitoring.', 'Procurement workflow.', 'Material tracking.', 'Progress reporting.']],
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
            <x-section-label index="04" label="Cara kami bekerja" />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Lima fase yang membuat pekerjaan <em>terukur.</em></h2>
                <p data-reveal>Kami tidak menjanjikan durasi universal. Setiap proyek punya kompleksitas, ketergantungan, dan risiko yang berbeda. Yang konsisten adalah keluaran di setiap fase.</p>
            </div>

            <div class="process-track process-track--five" data-process-track>
                <span class="process-track__line" aria-hidden="true"><i></i></span>
                @foreach([
                    ['num' => '01', 'title' => 'Operational Discovery', 'meta' => 'Fase 1', 'points' => ['Observasi proses dan alur kerja harian.', 'Wawancara operator, supervisor, dan pemilik keputusan.', 'Pemetaan sistem dan sumber data yang dipakai.'], 'output' => 'Gambaran kondisi operasional saat ini.'],
                    ['num' => '02', 'title' => 'Business Analysis', 'meta' => 'Fase 2', 'points' => ['Identifikasi bottleneck dan akar masalah.', 'Penilaian dampak bisnis dan prioritas.', 'Penentuan ruang lingkup yang realistis.'], 'output' => 'Peta masalah, prioritas, dan definisi keberhasilan.'],
                    ['num' => '03', 'title' => 'Solution Architecture', 'meta' => 'Fase 3', 'points' => ['Perancangan alur dan arsitektur sistem.', 'Strategi integrasi dengan sistem yang ada.', 'Rencana implementasi dan mitigasi risiko.'], 'output' => 'Rancangan solusi dan rencana kerja.'],
                    ['num' => '04', 'title' => 'Engineering & Integration', 'meta' => 'Fase 4', 'points' => ['Pengembangan dan pengujian solusi.', 'Integrasi ERP, API, dan database.', 'Demo berkala bersama tim Anda.'], 'output' => 'Solusi yang berjalan dan teruji.'],
                    ['num' => '05', 'title' => 'Deployment & Continuous Improvement', 'meta' => 'Fase 5', 'points' => ['Implementasi dan monitoring.', 'Pendampingan tim operasional.', 'Perbaikan berdasarkan penggunaan nyata.'], 'output' => 'Sistem produksi dan rencana perawatan.'],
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
                <p data-reveal>Skenario di bawah menggambarkan pola intervensi yang umum. Nama klien, angka, dan hasil aktual tidak kami tampilkan karena belum diverifikasi untuk publikasi.</p>
            </div>

            <div class="proof-list">
                @foreach(array_slice(config('site.projects'), 0, 2) as $slug => $project)
                    <article class="proof-card" data-reveal>
                        <header class="proof-card__head">
                            <span class="proof-card__sector">{{ $project['category'] }} · Illustrative Scenario</span>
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

            <p class="proof-note" data-reveal>Semua skenario diberi label Illustrative Scenario. Angka, nama klien, dan testimoni akan ditambahkan hanya setelah tersedia data terverifikasi.</p>
        </div>
    </section>

    <section class="section section--dark values-section" id="kenapa">
        <div class="container">
            <x-section-label index="06" label="Mengapa LiniDepan" light />

            <div class="section-heading section-heading--split">
                <h2 data-reveal>Yang membedakan cara kami <em>bekerja.</em></h2>
                <p data-reveal>Kami tidak menilai keberhasilan dari jumlah fitur. Kami menilainya dari proses yang lebih efisien dan sistem yang bisa dirawat.</p>
            </div>

            <div class="values-grid">
                @foreach([
                    ['num' => '01', 'title' => 'Mulai dari masalah operasional', 'text' => 'Kami memetakan proses dan dampaknya sebelum membicarakan fitur.'],
                    ['num' => '02', 'title' => 'Memahami proses bisnis', 'text' => 'Solusi dirancang setelah kami memahami cara kerja tim, bukan hanya permintaan di dokumen.'],
                    ['num' => '03', 'title' => 'Mengutamakan integrasi', 'text' => 'Sistem baru dirancang untuk terhubung dengan ERP, database, dan aplikasi yang sudah dipakai.'],
                    ['num' => '04', 'title' => 'Solusi sesuai kebutuhan', 'text' => 'Kami tidak memaksakan satu stack atau satu template untuk semua perusahaan.'],
                    ['num' => '05', 'title' => 'Reliability & maintainability', 'text' => 'Kami memperhatikan keamanan, performa, dan kemudahan perawatan jangka panjang.'],
                    ['num' => '06', 'title' => 'Mendampingi implementasi', 'text' => 'Kami bekerja bersama tim Anda sampai solusi dipakai, bukan berhenti saat serah terima.'],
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

    <section class="section faq-section" id="faq">
        <div class="container">
            <x-section-label index="08" label="Pertanyaan" />
            <div class="faq-grid">
                <div class="faq-grid__head">
                    <h2 data-reveal>Hal yang sering <em>ditanyakan.</em></h2>
                    <p data-reveal>Jawaban di bawah bersifat umum. Detail kerja sama selalu disepakati setelah kami memahami kebutuhan Anda.</p>
                </div>
                <div class="faq-grid__items" data-reveal>
                    <x-faq :items="[
                        ['q' => 'Apakah LiniDepan menerima pengembangan software custom?', 'a' => 'Ya. Kami mengembangkan aplikasi internal, sistem operasional, dashboard, dan integrasi yang disesuaikan dengan proses bisnis Anda.'],
                        ['q' => 'Apakah bisa mengintegrasikan ERP yang sudah digunakan?', 'a' => 'Bisa. Kami memetakan struktur data dan akses yang tersedia lebih dulu, lalu menentukan pendekatan integrasi yang sesuai dengan kondisi sistem.'],
                        ['q' => 'Apakah bisa mengembangkan sistem internal perusahaan?', 'a' => 'Ya. Sistem internal adalah salah satu fokus kami, termasuk inventory, distribusi, operasional lapangan, dan pelaporan.'],
                        ['q' => 'Apakah LiniDepan menyediakan AI automation?', 'a' => 'Ya, jika masalahnya memang cocok diselesaikan dengan otomasi. Kami selalu mempertimbangkan kualitas data, kontrol, dan kebutuhan audit sebelum menyarankan AI.'],
                        ['q' => 'Bagaimana proses awal kerja sama?', 'a' => 'Dimulai dari percakapan untuk memahami masalah, dilanjutkan dengan assessment bila diperlukan. Setelah itu kami menyusun pendekatan dan ruang lingkup yang jelas.'],
                        ['q' => 'Berapa lama implementasi proyek?', 'a' => 'Durasi bergantung pada kompleksitas, jumlah sistem yang harus diintegrasikan, dan kesiapan data. Kami tidak menggunakan patokan waktu universal dan akan menyampaikan estimasi setelah analisis awal.'],
                        ['q' => 'Apakah tersedia maintenance?', 'a' => 'Kami menyediakan opsi maintenance, monitoring, dan pengembangan berkelanjutan. Cakupan dan ketentuannya disesuaikan dengan kebutuhan sistem Anda.'],
                        ['q' => 'Apakah source code menjadi milik klien?', 'a' => 'Kepemilikan source code dan data dibahas serta disepakati dalam perjanjian kerja sama sebelum proyek dimulai. Kami tidak menggunakan kebijakan yang tidak tertulis.'],
                        ['q' => 'Apakah LiniDepan dapat bekerja dengan sistem legacy?', 'a' => 'Ya. Kami sering bekerja dengan sistem lama yang tidak memiliki dokumentasi lengkap dan merancang lapisan integrasi agar sistem baru dapat berjalan berdampingan.'],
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
                    <h2>Operasional bisnis Anda bisa berjalan lebih efisien.</h2>
                    <p>Mulai dari satu proses yang paling menghambat bisnis Anda. Diskusikan bersama tim LiniDepan untuk menemukan pendekatan teknologi yang tepat—tanpa presentasi penjualan yang panjang.</p>
                    <ul class="lead-points">
                        <li>Kami mendengarkan proses dan hambatannya lebih dulu.</li>
                        <li>Anda keluar dengan gambaran prioritas yang lebih jelas.</li>
                        <li>Jika kami bukan pihak yang tepat, kami akan mengatakannya.</li>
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
                                <label for="lead-problem">Masalah operasional yang paling mengganggu</label>
                                <textarea id="lead-problem" name="problem" rows="4" placeholder="Contoh: Stok antar-gudang tidak sinkron dan rekap penjualan masih manual." required>{{ old('problem') }}</textarea>
                                @error('problem')
                                    <span class="field__error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <button class="btn btn--clay lead-form__submit" type="submit">
                            <span>Diskusikan Kebutuhan Anda</span>
                            <span class="btn__icon" aria-hidden="true">
                                <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3M5 3h8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </button>
                        <p class="lead-form__note">Kami membalas dalam 1–2 hari kerja. Data Anda hanya digunakan untuk menindaklanjuti diskusi ini.</p>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
