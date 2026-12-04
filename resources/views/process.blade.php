@extends('layouts.app')

@section('title', 'Cara kami bekerja — Dari lapangan ke produksi | LiniDepan')
@section('description', 'Proses kerja LiniDepan: operational discovery, business analysis, solution architecture, engineering & integration, serta deployment dan continuous improvement.')
@section('body_class', 'page-process')

@section('content')
    <section class="page-hero page-hero--process">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Proses</p>
                <span class="page-hero__meta" data-reveal>05 fase / 01 cara kerja</span>
            </div>
            <div class="process-hero-grid">
                <h1 class="page-hero__title" data-reveal>Dari lapangan<br><em>ke produksi.</em></h1>
                <div class="process-hero-grid__aside" data-reveal>
                    <p>Proses yang baik tidak menjanjikan durasi yang seragam untuk semua proyek. Ia memastikan setiap fase menghasilkan keluaran yang jelas, bisa dinilai, dan tidak meninggalkan asumsi yang tidak tercatat.</p>
                    <span class="process-hero-grid__note">Durasi menyesuaikan kompleksitas proyek.</span>
                </div>
            </div>

            <div class="process-map" data-reveal>
                <div class="process-map__line" aria-hidden="true">
                    <span></span><span></span><span></span><span></span><span></span>
                </div>
                @foreach(['Discovery', 'Analisis', 'Arsitektur', 'Engineering', 'Deployment'] as $index => $phase)
                    <div class="process-map__node">
                        <span>{{ str_pad($index + 1, 2, '0') }}</span>
                        <strong>{{ $phase }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section process-values">
        <div class="container">
            <x-section-label index="01" label="Prinsip kerja" />
            <div class="process-values__grid">
                <h2 class="statement" data-reveal>Kami bekerja dengan tiga hal yang tidak <em>kami tawar:</em> kejelasan ruang lingkup, keputusan yang tercatat, dan hasil yang bisa dinilai.</h2>
                <div class="process-values__list">
                    <div data-reveal>
                        <span>01</span>
                        <h3>Keputusan tercatat</h3>
                        <p>Setiap keputusan penting punya catatan: apa, mengapa, dan apa yang sengaja tidak dilakukan.</p>
                    </div>
                    <div data-reveal>
                        <span>02</span>
                        <h3>Demo, bukan laporan</h3>
                        <p>Kami menunjukkan pekerjaan yang bisa dicoba, bukan hanya presentasi slide tentang progres.</p>
                    </div>
                    <div data-reveal>
                        <span>03</span>
                        <h3>Kolaborasi nyata</h3>
                        <p>Tim Anda punya akses ke ruang kerja, prototipe, dan orang yang membuat keputusan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--dark process-detail">
        <div class="container">
            <x-section-label index="02" label="Fase" light />
            <div class="process-detail__grid">
                <aside class="process-detail__rail">
                    <p class="eyebrow eyebrow--light">Alur kerja</p>
                    <ol>
                        @foreach(['Operational Discovery', 'Business Analysis', 'Solution Architecture', 'Engineering & Integration', 'Deployment & Improvement'] as $index => $phase)
                            <li><span>{{ str_pad($index + 1, 2, '0') }}</span>{{ $phase }}</li>
                        @endforeach
                    </ol>
                    <p class="process-detail__rail-note">Proses menyesuaikan konteks dan kompleksitas proyek. Yang tidak berubah: setiap fase punya keluaran yang jelas.</p>
                </aside>

                <div class="process-detail__steps">
                    @foreach([
                        [
                            'num' => '01',
                            'title' => 'Operational Discovery',
                            'duration' => 'Menyesuaikan lingkup',
                            'intro' => 'Kami masuk ke proses bisnis dan lapangan kerja untuk memahami kondisi aktual, bukan hanya asumsi di ruang meeting.',
                            'activities' => ['Observasi alur kerja harian', 'Wawancara operator dan supervisor', 'Pemetaan sistem dan sumber data'],
                            'outputs' => ['Peta proses saat ini', 'Daftar sistem dan data', 'Catatan hambatan awal'],
                        ],
                        [
                            'num' => '02',
                            'title' => 'Business Analysis',
                            'duration' => 'Menyesuaikan lingkup',
                            'intro' => 'Temuan diterjemahkan menjadi prioritas bisnis. Kami memisahkan gejala dari akar masalah dan menilai dampaknya terhadap operasional.',
                            'activities' => ['Identifikasi bottleneck', 'Penilaian dampak bisnis', 'Prioritas dan ruang lingkup'],
                            'outputs' => ['Peta masalah', 'Prioritas perbaikan', 'Definisi keberhasilan'],
                        ],
                        [
                            'num' => '03',
                            'title' => 'Solution Architecture',
                            'duration' => 'Menyesuaikan lingkup',
                            'intro' => 'Kami merancang solusi dan strategi integrasi yang sesuai dengan sistem, data, dan batasan yang ada.',
                            'activities' => ['Perancangan arsitektur sistem', 'Strategi integrasi', 'Rencana implementasi dan risiko'],
                            'outputs' => ['Rancangan solusi', 'Rencana kerja', 'Daftar risiko'],
                        ],
                        [
                            'num' => '04',
                            'title' => 'Engineering & Integration',
                            'duration' => 'Menyesuaikan lingkup',
                            'intro' => 'Pengembangan berjalan dalam iterasi yang bisa dilihat dan diuji. Integrasi dengan sistem lama dilakukan bertahap agar operasi tetap berjalan.',
                            'activities' => ['Pengembangan dan pengujian', 'Integrasi ERP, API, dan database', 'Demo berkala'],
                            'outputs' => ['Solusi berjalan', 'Dokumentasi teknis', 'Release teruji'],
                        ],
                        [
                            'num' => '05',
                            'title' => 'Deployment & Continuous Improvement',
                            'duration' => 'Berkelanjutan',
                            'intro' => 'Implementasi bukan garis akhir. Kami memantau, mendampingi tim, dan memperbaiki hal yang hanya terlihat setelah sistem dipakai.',
                            'activities' => ['Implementasi bertahap', 'Monitoring dan pendampingan', 'Iterasi berdasarkan penggunaan'],
                            'outputs' => ['Sistem produksi', 'Rencana perawatan', 'Laporan implementasi'],
                        ],
                    ] as $phase)
                        <article class="process-phase" data-reveal>
                            <div class="process-phase__head">
                                <span class="process-phase__num">{{ $phase['num'] }}</span>
                                <h2>{{ $phase['title'] }}</h2>
                                <span class="process-phase__duration">{{ $phase['duration'] }}</span>
                            </div>
                            <p class="process-phase__intro">{{ $phase['intro'] }}</p>
                            <div class="process-phase__columns">
                                <div>
                                    <span class="process-phase__label">Yang terjadi</span>
                                    <ul>
                                        @foreach($phase['activities'] as $activity)
                                            <li>{{ $activity }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div>
                                    <span class="process-phase__label">Yang Anda dapat</span>
                                    <ul>
                                        @foreach($phase['outputs'] as $output)
                                            <li>{{ $output }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section collaboration-section">
        <div class="container">
            <x-section-label index="03" label="Ritme" />
            <div class="collaboration-grid">
                <div class="collaboration-grid__head">
                    <h2 data-reveal>Ritme yang membuat<br>semua orang <em>tenang.</em></h2>
                    <p data-reveal>Tidak perlu menunggu rapat besar untuk tahu progres. Kami membangun ritme kecil yang konsisten.</p>
                </div>
                <div class="collaboration-grid__items">
                    <div class="collab-item" data-reveal>
                        <span class="collab-item__num">Senin</span>
                        <h3>Rencana singkat</h3>
                        <p>Fokus minggu ini, keputusan yang dibutuhkan, dan hal yang mungkin menghambat.</p>
                    </div>
                    <div class="collab-item" data-reveal>
                        <span class="collab-item__num">Kamis</span>
                        <h3>Demo yang bisa dicoba</h3>
                        <p>Bukan laporan status. Anda melihat dan mencoba hasil kerja langsung.</p>
                    </div>
                    <div class="collab-item" data-reveal>
                        <span class="collab-item__num">Kapan saja</span>
                        <h3>Ruang kerja bersama</h3>
                        <p>Akses ke board, prototipe, dan catatan keputusan agar tidak ada informasi yang tersembunyi.</p>
                    </div>
                    <div class="collab-item" data-reveal>
                        <span class="collab-item__num">Setiap fase</span>
                        <h3>Refleksi singkat</h3>
                        <p>Apa yang berjalan, apa yang perlu diperbaiki, dan apa yang kita bawa ke fase berikutnya.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section process-faq">
        <div class="container">
            <x-section-label index="04" label="Pertanyaan" />
            <div class="faq-grid">
                <div class="faq-grid__head">
                    <h2 data-reveal>Sebelum kita<br><em>bekerja.</em></h2>
                    <p data-reveal>Hal-hal yang biasanya ingin diketahui sebelum proyek dimulai.</p>
                </div>
                <div class="faq-grid__items" data-reveal>
                    <x-faq :items="[
                        ['q' => 'Apakah proses selalu lima fase?', 'a' => 'Kerangka fase selalu ada, tetapi bobot dan durasinya menyesuaikan proyek. Untuk assessment, Operational Discovery dan Business Analysis bisa menjadi inti. Untuk implementasi penuh, Engineering & Integration berjalan lebih panjang.'],
                        ['q' => 'Siapa yang perlu terlibat dari tim kami?', 'a' => 'Idealnya satu pemilik keputusan yang bisa memberi arahan, satu orang yang memahami proses operasional, dan satu orang teknis jika ada sistem yang perlu diintegrasikan. Kami menyesuaikan dengan struktur Anda.'],
                        ['q' => 'Bagaimana jika prioritas berubah di tengah proyek?', 'a' => 'Perubahan wajar. Kami menanganinya melalui percakapan prioritas dan penyesuaian ruang lingkup yang tercatat. Yang kami hindari adalah perubahan diam-diam yang membuat kualitas dan jadwal berkorban.'],
                        ['q' => 'Apakah LiniDepan bisa bekerja dengan vendor lain?', 'a' => 'Bisa. Kami sering bekerja bersama tim internal, vendor ERP, atau penyedia integrasi. Peran dan batas kerja disepakati sejak awal agar tidak ada duplikasi.'],
                        ['q' => 'Bagaimana serah terima dilakukan?', 'a' => 'Serah terima mencakup akses repositori, dokumentasi, dan sesi pengetahuan. Ketentuannya disepakati dalam perjanjian kerja sama agar tim Anda dapat melanjutkan perawatan.'],
                    ]" />
                </div>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Siap mulai?"
        title="Mulai dari satu proses yang paling menghambat."
        text="Ceritakan kondisi operasional saat ini, termasuk hal yang belum jelas. Justru di situlah kami bisa paling membantu."
        label="Diskusikan Kebutuhan Anda"
    />
@endsection
