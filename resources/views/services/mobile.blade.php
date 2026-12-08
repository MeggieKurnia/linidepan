@extends('layouts.app')

@section('title', 'Jasa Pembuatan Aplikasi Mobile Android & iOS | Linidepan')
@section('description', 'Jasa pembuatan aplikasi mobile Android & iOS dengan Flutter untuk operasional lapangan dan layanan pelanggan, plus integrasi API dan mode offline.')
@section('body_class', 'page-service-detail')

@section('content')
    @include('services._detail', [
        'number' => '02',
        'eyebrow' => 'Mobile App Development',
        'serviceName' => 'Jasa Pembuatan Aplikasi Mobile Android & iOS',
        'accent' => '#6F8F7A',
        'titleLead' => 'Aplikasi Android & iOS dari',
        'titleAccent' => 'satu basis kode.',
        'lede' => 'Aplikasi mobile yang cepat dan stabil menggunakan Flutter, untuk kebutuhan lapangan, operasional, maupun layanan pelanggan—lengkap dengan integrasi REST API dan alur offline atau realtime.',
        'image' => 'images/work/arka.svg',
        'imageAlt' => 'Ilustrasi aplikasi mobile Android dan iOS dengan Flutter',
        'tags' => ['Flutter', 'Android & iOS', 'REST API', 'Offline & realtime'],
        'statement' => 'Aplikasi mobile yang baik terasa ringan digunakan, tetapi tetap andal ketika jaringan tidak bersahabat.',
        'statementText' => 'Saya merancang alur mobile berdasarkan cara pengguna bergerak di lapangan: kapan mereka butuh data, bagaimana ketika koneksi putus, dan bagaimana perubahan disinkronkan tanpa konflik. Satu basis kode Flutter menjaga konsistensi Android dan iOS.',
        'for' => [
            'Tim lapangan yang masih mencatat data di kertas atau aplikasi chat.',
            'Aplikasi operasional yang butuh akses cepat dari ponsel.',
            'Layanan pelanggan yang perlu terhubung ke sistem pusat.',
            'Produk digital yang ingin hadir di Android dan iOS sekaligus.',
        ],
        'features' => [
            ['title' => 'Satu basis kode', 'text' => 'Flutter memungkinkan Android dan iOS dibangun dari basis kode yang sama tanpa kehilangan rasa native.'],
            ['title' => 'Integrasi REST API', 'text' => 'Aplikasi terhubung ke layanan yang sudah ada dengan penanganan error dan status yang jelas.'],
            ['title' => 'Mode offline', 'text' => 'Data penting tetap bisa dicatat saat sinyal buruk, lalu disinkronkan ketika koneksi kembali.'],
            ['title' => 'Sinkronisasi realtime', 'text' => 'Perubahan data tersampaikan ke perangkat yang relevan tanpa harus memuat ulang manual.'],
            ['title' => 'Notifikasi', 'text' => 'Pemberitahuan dibuat relevan agar tim tidak melewatkan hal penting.'],
            ['title' => 'Siap rilis', 'text' => 'Build, konfigurasi, dan proses rilis ke Play Store maupun App Store disiapkan dengan rapi.'],
        ],
        'approach' => [
            ['title' => 'Pahami konteks penggunaan', 'text' => 'Saya memetakan kapan dan di mana aplikasi dipakai, termasuk kondisi jaringan dan kebiasaan pengguna.'],
            ['title' => 'Uji di perangkat nyata', 'text' => 'Alur diuji di perangkat dengan ukuran layar dan performa yang beragam, bukan hanya di emulator.'],
            ['title' => 'Rilis bertahap', 'text' => 'Versi awal diluncurkan ke kelompok kecil, dievaluasi, lalu diperluas dengan aman.'],
        ],
        'projectSlugs' => ['fmcg-field-sales', 'logistics-shipment-visibility'],
        'faqs' => [
            ['q' => 'Apakah Flutter cukup untuk kebutuhan aplikasi bisnis?', 'a' => 'Untuk sebagian besar kebutuhan operasional dan layanan, Flutter sangat memadai dan mempercepat pengembangan lintas platform. Jika ada kebutuhan native yang sangat spesifik, saya akan menyampaikannya di awal.'],
            ['q' => 'Bagaimana aplikasi bekerja tanpa internet?', 'a' => 'Data yang dibutuhkan dapat disimpan lokal dan disinkronkan ketika koneksi tersedia. Aturan konflik disepakati agar data tidak saling menimpa.'],
            ['q' => 'Apakah termasuk proses rilis ke Play Store dan App Store?', 'a' => 'Ya. Saya membantu menyiapkan build, konfigurasi, dan kebutuhan rilis. Akun developer tetap milik Anda.'],
            ['q' => 'Apakah aplikasi bisa terhubung ke sistem yang sudah ada?', 'a' => 'Bisa. Aplikasi dirancang untuk memakai REST API atau layanan yang sudah berjalan, dengan penanganan error yang jelas.'],
        ],
        'ctaTitle' => 'Aplikasi mobile yang siap dipakai di lapangan.',
        'ctaText' => 'Ceritakan alur kerja yang ingin dipindahkan ke ponsel dan kondisi jaringan di lapangan.',
    ])
@endsection
