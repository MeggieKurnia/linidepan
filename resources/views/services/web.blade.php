@extends('layouts.app')

@section('title', 'Jasa Pembuatan Website & Web App — LiniDepan')
@section('description', 'Jasa pembuatan website company profile, commerce, dan web application yang responsif, cepat, dan dirancang untuk membangun kepercayaan.')
@section('body_class', 'page-service-detail')

@section('content')
    @include('services._detail', [
        'number' => '01',
        'eyebrow' => 'Website & web app',
        'accent' => '#D98262',
        'titleLead' => 'Website yang bukan sekadar',
        'titleAccent' => 'katalog.',
        'lede' => 'Website adalah tempat orang memutuskan apakah Anda layak dipercaya. Kami merancangnya untuk menjawab pertanyaan itu dengan jelas—dan membuat langkah berikutnya terasa wajar.',
        'image' => 'images/work/luma.svg',
        'imageAlt' => 'Tampilan web application Luma yang dirancang LiniDepan',
        'tags' => ['Company profile', 'Commerce', 'Web application', 'CMS', 'Design system'],
        'statement' => 'Website harus membawa orang dari mengenal ke memahami—dan membuat langkah berikutnya terasa wajar.',
        'statementText' => 'Kami tidak mulai dari template atau daftar halaman. Kami mulai dari pertanyaan: siapa yang datang, apa yang mereka cari, dan keputusan apa yang perlu mereka ambil. Struktur, bahasa, dan desain dibangun dari jawaban itu.',
        'for' => [
            'Bisnis yang ingin terlihat lebih matang dan dipercaya.',
            'Produk baru yang butuh tempat untuk menjelaskan nilai dengan jernih.',
            'Toko online yang ingin berjualan tanpa membuat pembeli lelah.',
            'Tim internal yang butuh web app untuk pekerjaan sehari-hari.',
        ],
        'features' => [
            ['title' => 'Struktur pesan', 'text' => 'Kami menyusun urutan cerita, bukan sekadar halaman. Setiap bagian punya peran dalam membangun pemahaman.'],
            ['title' => 'Identitas yang hidup', 'text' => 'Tipografi, warna, dan gerak dipilih untuk mencerminkan karakter brand tanpa mengorbankan kejelasan.'],
            ['title' => 'Responsif dengan niat', 'text' => 'Bukan hanya mengecil di ponsel. Setiap breakpoint punya komposisi dan prioritasnya sendiri.'],
            ['title' => 'CMS yang ramah', 'text' => 'Tim Anda bisa mengubah konten tanpa takut merusak tampilan. Struktur editor dibuat sesuai kebiasaan kerja.'],
            ['title' => 'Performa', 'text' => 'Gambar, font, dan animasi dikelola agar halaman tetap ringan—termasuk di jaringan yang tidak sempurna.'],
            ['title' => 'Aksesibilitas', 'text' => 'Kontras, fokus keyboard, dan struktur heading diperiksa agar website dapat digunakan lebih banyak orang.'],
        ],
        'approach' => [
            ['title' => 'Tujuan sebelum tampilan', 'text' => 'Kami menyepakati definisi berhasil lebih dulu. Dari sana, keputusan desain punya alasan yang bisa diuji.'],
            ['title' => 'Tulis sebelum merancang', 'text' => 'Pesan disusun dalam dokumen ringkas sebelum masuk ke Figma. Ini membuat desain lebih jernih dan revisi lebih murah.'],
            ['title' => 'Bangun untuk dirawat', 'text' => 'Komponen, konten, dan kode disiapkan agar perubahan di masa depan tidak berarti memulai dari nol.'],
        ],
        'projectSlugs' => ['luma', 'arka'],
        'faqs' => [
            ['q' => 'Apakah website akan mudah diubah sendiri?', 'a' => 'Ya. Jika dibutuhkan, kami membangun CMS atau panel konten yang disesuaikan dengan kebiasaan tim Anda. Kami juga menyediakan sesi serah terima dan dokumentasi singkat.'],
            ['q' => 'Apakah desain mengikuti template?', 'a' => 'Tidak. Setiap proyek dimulai dari kebutuhan dan karakter brand. Kami bisa memakai fondasi sistem desain, tetapi hasil akhirnya dirancang untuk konteks Anda.'],
            ['q' => 'Bisakah website terhubung dengan sistem yang sudah ada?', 'a' => 'Bisa. Kami sering menghubungkan website dengan CRM, payment gateway, ERP, atau API internal. Integrasi dipetakan sejak awal agar tidak menjadi kejutan di akhir.'],
            ['q' => 'Bagaimana proses revisi berjalan?', 'a' => 'Revisi dilakukan dalam siklus pendek dengan fokus yang jelas. Kami mengumpulkan umpan balik pada momen yang tepat agar tidak menumpuk di akhir proyek.'],
        ],
        'ctaTitle' => 'Website yang membuat orang ingin tahu lebih jauh.',
        'ctaText' => 'Ceritakan siapa yang ingin Anda jangkau dan apa yang perlu mereka pahami.',
    ])
@endsection
