@extends('layouts.app')

@section('title', 'Cara saya bekerja — Dari diskusi ke produksi | Linidepan')
@section('description', 'Alur kerja Linidepan: diskusi dan pemetaan kebutuhan, proposal teknis dengan estimasi transparan, pengembangan bertahap per sprint, lalu deployment, dokumentasi, dan handover penuh.')
@section('body_class', 'page-process')

@section('content')
    <section class="page-hero page-hero--process">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Proses</p>
                <span class="page-hero__meta" data-reveal>04 langkah / 01 cara kerja</span>
            </div>
            <div class="process-hero-grid">
                <h1 class="page-hero__title" data-reveal>Dari diskusi<br><em>ke produksi.</em></h1>
                <div class="process-hero-grid__aside" data-reveal>
                    <p>Alur kerja yang baik tidak menjanjikan durasi yang seragam untuk semua proyek. Ia memastikan setiap langkah menghasilkan keluaran yang jelas, bisa dinilai, dan tidak meninggalkan asumsi yang tidak tercatat.</p>
                    <span class="process-hero-grid__note">Durasi menyesuaikan kompleksitas proyek.</span>
                </div>
            </div>

            <div class="process-map process-map--four" data-reveal>
                <div class="process-map__line" aria-hidden="true"></div>
                @foreach(['Diskusi', 'Proposal', 'Sprint', 'Handover'] as $index => $phase)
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
                <h2 class="statement" data-reveal>Saya bekerja dengan tiga hal yang tidak <em>saya tawar:</em> kejelasan ruang lingkup, keputusan yang tercatat, dan hasil yang bisa dinilai.</h2>
                <div class="process-values__list">
                    <div data-reveal>
                        <span>01</span>
                        <h3>Keputusan tercatat</h3>
                        <p>Setiap keputusan penting punya catatan: apa, mengapa, dan apa yang sengaja tidak dilakukan.</p>
                    </div>
                    <div data-reveal>
                        <span>02</span>
                        <h3>Demo, bukan laporan</h3>
                        <p>Saya menunjukkan pekerjaan yang bisa dicoba, bukan hanya presentasi slide tentang progres.</p>
                    </div>
                    <div data-reveal>
                        <span>03</span>
                        <h3>Komunikasi langsung</h3>
                        <p>Anda berbicara langsung dengan orang yang menulis kode. Tidak ada pesan yang diperantarai.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--dark process-detail">
        <div class="container">
            <x-section-label index="02" label="Langkah" light />
            <div class="process-detail__grid">
                <aside class="process-detail__rail">
                    <p class="eyebrow eyebrow--light">Alur kerja</p>
                    <ol>
                        @foreach(['Diskusi & Pemetaan', 'Proposal & Estimasi', 'Pengembangan Sprint', 'Deployment & Handover'] as $index => $phase)
                            <li><span>{{ str_pad($index + 1, 2, '0') }}</span>{{ $phase }}</li>
                        @endforeach
                    </ol>
                    <p class="process-detail__rail-note">Proses menyesuaikan konteks dan kompleksitas proyek. Yang tidak berubah: setiap langkah punya keluaran yang jelas.</p>
                </aside>

                <div class="process-detail__steps">
                    @foreach([
                        [
                            'num' => '01',
                            'title' => 'Diskusi & Pemetaan Kebutuhan',
                            'duration' => '1–2 sesi',
                            'intro' => 'Kita mulai dari percakapan langsung. Saya ingin memahami masalah, tujuan bisnis, pengguna, dan batasan yang Anda hadapi sebelum membicarakan solusi.',
                            'activities' => ['Konsultasi langsung dengan developer', 'Pemetaan proses dan kebutuhan', 'Identifikasi risiko dan ketergantungan'],
                            'outputs' => ['Ringkasan kebutuhan', 'Ruang lingkup awal', 'Catatan risiko'],
                        ],
                        [
                            'num' => '02',
                            'title' => 'Proposal Teknis & Estimasi Transparan',
                            'duration' => '3–5 hari kerja',
                            'intro' => 'Saya menyusun proposal tertulis yang bisa Anda pegang: fitur apa yang dibangun, bagaimana pendekatannya, berapa lama, dan berapa biayanya.',
                            'activities' => ['Rincian fitur dan keluaran', 'Penyusunan timeline', 'Estimasi biaya menyeluruh'],
                            'outputs' => ['Proposal teknis', 'Timeline', 'Biaya pasti tanpa biaya tersembunyi'],
                        ],
                        [
                            'num' => '03',
                            'title' => 'Pengembangan Bertahap',
                            'duration' => 'Per sprint / milestone',
                            'intro' => 'Pekerjaan berjalan dalam sprint atau milestone yang bisa Anda lihat dan uji. Progres tidak menunggu akhir proyek untuk diketahui.',
                            'activities' => ['Pengembangan per milestone', 'Update progres rutin', 'Demo dan pengujian bersama'],
                            'outputs' => ['Fitur yang bisa dicoba', 'Laporan progres', 'Catatan keputusan teknis'],
                        ],
                        [
                            'num' => '04',
                            'title' => 'Deployment, Dokumentasi & Handover',
                            'duration' => 'Sesuai kesiapan',
                            'intro' => 'Setelah sistem siap, saya membantu deployment, menyiapkan dokumentasi, dan menyerahkan kepemilikan penuh kepada Anda.',
                            'activities' => ['Deployment ke produksi', 'Dokumentasi teknis dan panduan', 'Sesi knowledge transfer'],
                            'outputs' => ['Sistem live', 'Source code dan akses server', 'Dokumentasi handover'],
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
                    <p data-reveal>Tidak perlu menunggu rapat besar untuk tahu progres. Saya membangun ritme kecil yang konsisten.</p>
                </div>
                <div class="collaboration-grid__items">
                    <div class="collab-item" data-reveal>
                        <span class="collab-item__num">Mingguan</span>
                        <h3>Update singkat</h3>
                        <p>Fokus minggu ini, keputusan yang dibutuhkan, dan hal yang mungkin menghambat.</p>
                    </div>
                    <div class="collab-item" data-reveal>
                        <span class="collab-item__num">Per milestone</span>
                        <h3>Demo yang bisa dicoba</h3>
                        <p>Bukan laporan status. Anda melihat dan mencoba hasil kerja langsung.</p>
                    </div>
                    <div class="collab-item" data-reveal>
                        <span class="collab-item__num">Kapan saja</span>
                        <h3>Ruang kerja bersama</h3>
                        <p>Akses ke board, prototipe, dan catatan keputusan agar tidak ada informasi yang tersembunyi.</p>
                    </div>
                    <div class="collab-item" data-reveal>
                        <span class="collab-item__num">Setiap milestone</span>
                        <h3>Refleksi singkat</h3>
                        <p>Apa yang berjalan, apa yang perlu diperbaiki, dan apa yang dibawa ke tahap berikutnya.</p>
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
                        ['q' => 'Apakah prosesnya selalu empat langkah?', 'a' => 'Kerangka langkah selalu ada, tetapi bobot dan durasinya menyesuaikan proyek. Untuk audit, diskusi dan proposal bisa menjadi inti. Untuk pengembangan penuh, tahap sprint berjalan lebih panjang.'],
                        ['q' => 'Siapa yang perlu terlibat dari tim Anda?', 'a' => 'Idealnya satu pemilik keputusan yang bisa memberi arahan, satu orang yang memahami proses bisnis, dan satu orang teknis jika ada sistem yang perlu diintegrasikan. Saya menyesuaikan dengan struktur Anda.'],
                        ['q' => 'Bagaimana jika prioritas berubah di tengah proyek?', 'a' => 'Perubahan wajar. Kita menanganinya melalui percakapan prioritas dan penyesuaian ruang lingkup yang tercatat. Yang saya hindari adalah perubahan diam-diam yang membuat kualitas dan jadwal berkorban.'],
                        ['q' => 'Apakah bisa bekerja dengan vendor atau tim lain?', 'a' => 'Bisa. Saya sering bekerja bersama tim internal, vendor ERP, atau penyedia integrasi. Peran dan batas kerja disepakati sejak awal agar tidak ada duplikasi.'],
                        ['q' => 'Bagaimana serah terima dilakukan?', 'a' => 'Serah terima mencakup source code, dokumentasi, akses server, dan sesi pengetahuan. Ketentuannya juga dicantumkan dalam perjanjian kerja sama agar tim Anda dapat melanjutkan perawatan.'],
                    ]" />
                </div>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Siap mulai?"
        title="Mulai dari satu masalah yang paling menghambat."
        text="Ceritakan kondisi saat ini, termasuk hal yang belum jelas. Justru di situlah saya bisa paling membantu."
        label="Diskusikan Proyek Anda"
    />
@endsection
