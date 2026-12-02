@extends('layouts.app')

@section('title', 'Proses kerja — Dari percakapan menjadi produk | LiniDepan')
@section('description', 'Proses kerja LiniDepan: discovery, define, design, build, dan care. Transparan, iteratif, dan dirancang agar tim Anda tetap memegang kendali.')
@section('body_class', 'page-process')

@section('content')
    <section class="page-hero page-hero--process">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Proses</p>
                <span class="page-hero__meta" data-reveal>05 fase / 01 cara kerja</span>
            </div>
            <div class="process-hero-grid">
                <h1 class="page-hero__title" data-reveal>Cara kami bekerja,<br><em>tanpa drama.</em></h1>
                <div class="process-hero-grid__aside" data-reveal>
                    <p>Proses yang baik tidak menghilangkan kejutan kreatif. Ia menghilangkan kejutan yang tidak perlu—seperti tenggat yang tiba-tiba berubah, keputusan yang tidak tercatat, atau hasil yang berbeda dari kesepakatan.</p>
                    <span class="process-hero-grid__note">Transparan sejak hari pertama.</span>
                </div>
            </div>

            <div class="process-map" data-reveal>
                <div class="process-map__line" aria-hidden="true">
                    <span></span><span></span><span></span><span></span><span></span>
                </div>
                @foreach(['Dengarkan', 'Petakan', 'Bentuk', 'Bangun', 'Rawat'] as $index => $phase)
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
                <h2 class="statement" data-reveal>Kami bekerja dengan tiga hal yang tidak <em>kami tawar:</em> kejelasan, waktu untuk berpikir, dan komunikasi yang jujur.</h2>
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
                        @foreach(['Discover', 'Define', 'Design', 'Build', 'Launch & care'] as $index => $phase)
                            <li><span>{{ str_pad($index + 1, 2, '0') }}</span>{{ $phase }}</li>
                        @endforeach
                    </ol>
                    <p class="process-detail__rail-note">Proses dapat menyesuaikan konteks proyek. Yang tidak berubah: setiap fase punya keluaran yang jelas.</p>
                </aside>

                <div class="process-detail__steps">
                    @foreach([
                        [
                            'num' => '01',
                            'title' => 'Discover',
                            'duration' => '1—2 minggu',
                            'intro' => 'Kami mendengarkan sebelum menjawab. Tujuannya bukan mengumpulkan semua keinginan, tetapi menemukan masalah yang paling layak diselesaikan.',
                            'activities' => ['Wawancara pemangku kepentingan', 'Riset pengguna', 'Audit produk atau sistem'],
                            'outputs' => ['Peta masalah', 'Tujuan proyek', 'Kriteria keberhasilan'],
                        ],
                        [
                            'num' => '02',
                            'title' => 'Define',
                            'duration' => '1—2 minggu',
                            'intro' => 'Temuan diterjemahkan menjadi arah. Kami menyusun prioritas, alur, dan batas yang membuat proyek bisa bergerak tanpa kehilangan konteks.',
                            'activities' => ['Workshop prioritas', 'Information architecture', 'Penyusunan alur utama'],
                            'outputs' => ['Ruang lingkup', 'Peta alur', 'Roadmap awal'],
                        ],
                        [
                            'num' => '03',
                            'title' => 'Design',
                            'duration' => '3—6 minggu',
                            'intro' => 'Desain dibangun bertahap: dari kerangka sampai detail. Kami menguji prototipe sebelum satu komponen pun dianggap selesai.',
                            'activities' => ['Wireframe', 'Prototipe interaktif', 'Sistem desain', 'Uji kegunaan'],
                            'outputs' => ['Prototipe', 'Design system', 'Aset produksi'],
                        ],
                        [
                            'num' => '04',
                            'title' => 'Build',
                            'duration' => '6—14 minggu',
                            'intro' => 'Engineering berjalan dalam iterasi pendek. Setiap minggu ada sesuatu yang bisa dilihat, dicoba, dan diperbaiki bersama.',
                            'activities' => ['Pengembangan komponen', 'Integrasi data', 'Quality assurance', 'Demo mingguan'],
                            'outputs' => ['Produk berjalan', 'Dokumentasi teknis', 'Release candidate'],
                        ],
                        [
                            'num' => '05',
                            'title' => 'Launch & care',
                            'duration' => 'Berkelanjutan',
                            'intro' => 'Peluncuran bukan garis akhir. Kami memantau, mendengarkan, dan merapikan hal-hal yang hanya terlihat setelah produk dipakai.',
                            'activities' => ['Peluncuran bertahap', 'Pemantauan performa', 'Iterasi berdasarkan data'],
                            'outputs' => ['Produk live', 'Laporan rilis', 'Rencana perawatan'],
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
                        ['q' => 'Apakah proses selalu lima fase?', 'a' => 'Kerangkanya selalu ada, tetapi bobotnya menyesuaikan proyek. Untuk audit singkat, Discover dan Define bisa menjadi inti. Untuk produk baru, Design dan Build berjalan lebih panjang.'],
                        ['q' => 'Siapa yang perlu terlibat dari tim kami?', 'a' => 'Idealnya satu pemilik keputusan yang bisa memberi arahan, satu orang yang memahami pengguna atau operasi, dan satu orang teknis jika ada sistem yang perlu diintegrasikan. Kami fleksibel mengikuti struktur Anda.'],
                        ['q' => 'Bagaimana jika prioritas berubah di tengah proyek?', 'a' => 'Perubahan wajar. Kami menanganinya lewat percakapan prioritas dan penyesuaian ruang lingkup yang tercatat. Yang kami hindari adalah perubahan diam-diam yang membuat tenggat dan kualitas berkorban.'],
                        ['q' => 'Apakah LiniDepan bisa bekerja dengan vendor lain?', 'a' => 'Bisa. Kami sering bekerja bersama tim internal, agensi brand, atau vendor integrasi. Peran dan batas kerja disepakati sejak awal agar tidak ada duplikasi.'],
                        ['q' => 'Bagaimana serah terima dilakukan?', 'a' => 'Serah terima mencakup akses repositori, dokumentasi, panduan sistem desain, dan sesi pengetahuan. Tujuannya agar tim Anda bisa melanjutkan tanpa ketergantungan pada kami.'],
                    ]" />
                </div>
            </div>
        </div>
    </section>

    <x-cta
        eyebrow="Siap mulai?"
        title="Proses yang baik dimulai dengan percakapan yang jujur."
        text="Ceritakan kondisi saat ini, termasuk hal yang belum jelas. Justru di situlah kami bisa paling membantu."
        label="Mulai percakapan"
    />
@endsection
