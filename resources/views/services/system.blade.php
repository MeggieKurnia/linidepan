@extends('layouts.app')

@section('title', 'Modernisasi Sistem & Perbaikan Aplikasi Legacy | Linidepan')
@section('description', 'Jasa modernisasi sistem dan perbaikan aplikasi legacy: audit database, migrasi sistem, optimasi server, refactor, dan bug fixing tanpa menghentikan operasi.')
@section('body_class', 'page-service-detail')

@section('content')
    @include('services._detail', [
        'number' => '03',
        'eyebrow' => 'System Modernization & Bug Fixing',
        'serviceName' => 'Modernisasi Sistem & Perbaikan Aplikasi Legacy',
        'accent' => '#AFCBBB',
        'titleLead' => 'Membenahi sistem yang sudah',
        'titleAccent' => 'berjalan.',
        'lede' => 'Tidak semua masalah butuh aplikasi baru. Saya menangani audit performa database, migrasi sistem legacy, optimasi server, dan perbaikan fitur kritis pada aplikasi yang sudah dipakai.',
        'image' => 'images/work/rangkai.svg',
        'imageAlt' => 'Ilustrasi modernisasi sistem, audit database, dan perbaikan bug',
        'tags' => ['Audit database', 'Migrasi legacy', 'Optimasi server', 'Bug fixing'],
        'statement' => 'Sistem yang berjalan sering hanya butuh diagnosis yang tepat, bukan pembangunan ulang dari nol.',
        'statementText' => 'Saya mulai dengan membaca kondisi nyata: log, query lambat, arsitektur, dan bagian kode yang paling sering bermasalah. Dari situ saya menyusun prioritas perbaikan yang memberi dampak terbesar tanpa menghentikan operasi.',
        'for' => [
            'Aplikasi yang melambat seiring bertambahnya data dan pengguna.',
            'Sistem lama yang masih dipakai tetapi sulit dikembangkan.',
            'Fitur kritis yang sering error dan mengganggu operasional.',
            'Server yang perlu dioptimasi tanpa menambah biaya berlebihan.',
        ],
        'features' => [
            ['title' => 'Audit performa database', 'text' => 'Query lambat, indeks yang hilang, dan struktur tabel dievaluasi untuk menemukan sumber masalah.'],
            ['title' => 'Migrasi legacy', 'text' => 'Sistem lama dipindahkan atau dijembatani secara bertahap agar data dan operasi tetap aman.'],
            ['title' => 'Optimasi server', 'text' => 'Konfigurasi, cache, dan sumber daya disesuaikan dengan beban kerja aplikasi.'],
            ['title' => 'Perbaikan bug kritis', 'text' => 'Masalah yang paling mengganggu ditelusuri sampai akar penyebabnya, bukan ditambal sementara.'],
            ['title' => 'Refactor terukur', 'text' => 'Bagian kode yang berisiko diperbaiki tanpa membongkar seluruh sistem sekaligus.'],
            ['title' => 'Monitoring', 'text' => 'Log dan peringatan disiapkan agar masalah berikutnya terdeteksi lebih awal.'],
        ],
        'approach' => [
            ['title' => 'Diagnosis sebelum tindakan', 'text' => 'Saya mengukur kondisi sistem terlebih dahulu agar perbaikan tidak berdasarkan tebakan.'],
            ['title' => 'Prioritas berdampak', 'text' => 'Perbaikan diurutkan berdasarkan dampak pada operasional dan risiko keamanan.'],
            ['title' => 'Uji regresi', 'text' => 'Setiap perubahan diuji agar fitur yang sudah berjalan tidak ikut rusak.'],
        ],
        'projectSlugs' => ['manufacturing-production-monitoring', 'distribution-stock-sync'],
        'faqs' => [
            ['q' => 'Apakah sistem lama harus diganti?', 'a' => 'Tidak selalu. Banyak kasus lebih efektif diselesaikan dengan perbaikan, optimasi, dan lapisan integrasi tanpa membangun ulang semuanya.'],
            ['q' => 'Bagaimana jika dokumentasi sistem lama tidak lengkap?', 'a' => 'Saya melakukan pemetaan langsung terhadap struktur data dan perilaku sistem, lalu menyusun perbaikan dengan asumsi yang diuji secara bertahap.'],
            ['q' => 'Apakah perbaikan bisa dilakukan tanpa downtime?', 'a' => 'Sebagian besar bisa. Untuk perubahan yang membutuhkan downtime, saya merencanakan jendela waktu dan langkah pemulihan bersama Anda.'],
            ['q' => 'Apakah tersedia perawatan setelah perbaikan?', 'a' => 'Ya. Saya menyediakan opsi retainer untuk monitoring, perbaikan lanjutan, dan pengembangan bertahap.'],
        ],
        'ctaTitle' => 'Buat sistem yang sudah berjalan kembali sehat.',
        'ctaText' => 'Ceritakan bagian yang paling sering bermasalah, lambat, atau membuat tim Anda kesulitan.',
    ])
@endsection
