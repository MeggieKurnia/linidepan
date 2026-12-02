@extends('layouts.app')

@section('title', 'Privasi — LiniDepan')
@section('description', 'Kebijakan privasi LiniDepan: bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi yang Anda kirimkan.')
@section('body_class', 'page-privacy')

@section('content')
    <section class="page-hero page-hero--privacy">
        <div class="container">
            <div class="page-hero__top">
                <p class="eyebrow" data-reveal><span class="eyebrow__dot"></span> Legal</p>
                <span class="page-hero__meta" data-reveal>Diperbarui 12 November 2026</span>
            </div>
            <h1 class="page-hero__title" data-reveal>Privasi, dengan <em>jelas.</em></h1>
            <p class="page-hero__lede" data-reveal>Kami hanya mengumpulkan informasi yang benar-benar dibutuhkan untuk membalas pesan dan menjalankan hubungan kerja. Tidak lebih.</p>
        </div>
    </section>

    <section class="section legal-section">
        <div class="container legal-layout">
            <aside class="legal-aside">
                <span>Daftar isi</span>
                <a href="#informasi">Informasi yang dikumpulkan</a>
                <a href="#penggunaan">Bagaimana kami menggunakannya</a>
                <a href="#penyimpanan">Penyimpanan & keamanan</a>
                <a href="#hak">Hak Anda</a>
                <a href="#kontak">Kontak</a>
            </aside>
            <article class="legal-body">
                <section id="informasi" data-reveal>
                    <h2>Informasi yang dikumpulkan</h2>
                    <p>Saat Anda mengirim formulir kontak, kami menerima nama, alamat email, nama perusahaan (jika diisi), layanan yang diminati, dan isi pesan. Jika Anda menghubungi kami lewat email, kami juga menerima informasi yang Anda sertakan dalam pesan tersebut.</p>
                    <p>Website ini tidak memasang iklan pihak ketiga dan tidak menjual data pengunjung.</p>
                </section>
                <section id="penggunaan" data-reveal>
                    <h2>Bagaimana kami menggunakannya</h2>
                    <p>Informasi digunakan untuk membalas pertanyaan, memahami kebutuhan proyek, dan menjaga kelangsungan komunikasi yang Anda mulai. Kami tidak menggunakannya untuk mengirim promosi tanpa persetujuan.</p>
                </section>
                <section id="penyimpanan" data-reveal>
                    <h2>Penyimpanan & keamanan</h2>
                    <p>Pesan disimpan hanya selama diperlukan untuk menindaklanjuti komunikasi atau kewajiban administratif. Akses dibatasi pada anggota tim yang relevan, dan data disimpan pada layanan yang kami anggap memiliki praktik keamanan yang wajar.</p>
                    <p>Meskipun demikian, tidak ada transmisi melalui internet yang dapat dijamin sepenuhnya aman. Kami menganjurkan Anda tidak mengirim informasi sensitif melalui formulir kontak.</p>
                </section>
                <section id="hak" data-reveal>
                    <h2>Hak Anda</h2>
                    <p>Anda dapat meminta informasi tentang data yang kami simpan, meminta koreksi, atau meminta penghapusan dengan menghubungi kami. Kami akan merespons dalam waktu yang wajar dan sesuai dengan kewajiban yang berlaku.</p>
                </section>
                <section id="kontak" data-reveal>
                    <h2>Kontak</h2>
                    <p>Pertanyaan tentang privasi dapat dikirim ke <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>.</p>
                </section>
            </article>
        </div>
    </section>
@endsection
