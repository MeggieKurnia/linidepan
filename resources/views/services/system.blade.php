@extends('layouts.app')

@section('title', 'Enterprise System Integration — ERP, API & Legacy | LiniDepan')
@section('description', 'Integrasi ERP, API, database synchronization, dan sistem legacy agar data operasional bergerak tanpa input ulang.')
@section('body_class', 'page-service-detail')

@section('content')
    @include('services._detail', [
        'number' => '03',
        'eyebrow' => 'Enterprise System Integration',
        'accent' => '#AFCBBB',
        'titleLead' => 'Sistem yang akhirnya',
        'titleAccent' => 'saling bicara.',
        'lede' => 'ERP, database, dan aplikasi lapangan sering berjalan sendiri-sendiri. Kami membangun lapisan integrasi agar data berpindah tanpa input ulang, termasuk dari sistem lama yang tidak punya dokumentasi lengkap.',
        'image' => 'images/work/rangkai.svg',
        'imageAlt' => 'Ilustrasi integrasi ERP dan sistem enterprise',
        'tags' => ['ERP integration', 'API integration', 'Database synchronization', 'Legacy system integration'],
        'statement' => 'Integrasi yang baik membuat sistem lama dan baru bisa bekerja berdampingan tanpa menciptakan pulau data baru.',
        'statementText' => 'Kami memetakan aliran data sebelum menulis integrasi. Data apa yang menjadi acuan, siapa yang mengubahnya, dan bagaimana konflik diselesaikan? Dari situ kami merancang sinkronisasi yang bisa dipercaya dan diaudit.',
        'for' => [
            'ERP yang sudah berjalan tetapi sulit terhubung dengan sistem baru.',
            'Data yang harus dipindahkan manual antar aplikasi setiap hari.',
            'Sistem lama yang masih menyimpan data penting dan tidak bisa dimatikan.',
            'Tim yang butuh satu sumber data untuk pelaporan dan keputusan.',
        ],
        'features' => [
            ['title' => 'Peta data', 'text' => 'Kami memetakan sumber, pemilik, dan alur data sebelum integrasi dibangun.'],
            ['title' => 'Integrasi API', 'text' => 'Koneksi dibuat dengan dokumentasi dan penanganan kegagalan yang jelas.'],
            ['title' => 'Sinkronisasi database', 'text' => 'Data diselaraskan dengan aturan konflik yang disepakati, bukan ditimpa diam-diam.'],
            ['title' => 'Legacy bridge', 'text' => 'Sistem lama dihubungkan melalui lapisan perantara tanpa menghentikan operasi.'],
            ['title' => 'Monitoring', 'text' => 'Kegagalan sinkronisasi terdeteksi lebih awal melalui log dan peringatan.'],
            ['title' => 'Audit trail', 'text' => 'Perubahan data penting tercatat agar bisa ditelusuri saat diperlukan.'],
        ],
        'approach' => [
            ['title' => 'Pahami sistem yang ada', 'text' => 'Kami menelusuri struktur data dan keterbatasan sistem lama sebelum menentukan pendekatan.'],
            ['title' => 'Integrasi bertahap', 'text' => 'Sinkronisasi dijalankan per modul agar operasi tidak berhenti saat transisi.'],
            ['title' => 'Uji skenario gagal', 'text' => 'Kami menguji koneksi terputus, data ganda, dan konflik agar integrasi tetap dapat dipulihkan.'],
        ],
        'projectSlugs' => ['manufacturing-production-monitoring', 'distribution-stock-sync'],
        'faqs' => [
            ['q' => 'Apakah sistem lama harus diganti?', 'a' => 'Tidak selalu. Banyak kasus lebih efektif diselesaikan dengan lapisan integrasi yang membuat sistem lama dan baru bekerja berdampingan.'],
            ['q' => 'Bagaimana jika dokumentasi sistem lama tidak lengkap?', 'a' => 'Kami melakukan pemetaan langsung terhadap struktur data dan perilaku sistem, lalu merancang integrasi dengan asumsi yang diuji secara bertahap.'],
            ['q' => 'Bagaimana konflik data diselesaikan?', 'a' => 'Aturan konflik disepakati sebelum implementasi, termasuk data mana yang menjadi acuan dan bagaimana perubahan dicatat.'],
            ['q' => 'Apakah integrasi bisa dipantau?', 'a' => 'Ya. Kami menyiapkan log, peringatan, dan pemeriksaan status agar kegagalan sinkronisasi terdeteksi lebih awal.'],
        ],
        'ctaTitle' => 'Hubungkan sistem tanpa menghentikan operasi.',
        'ctaText' => 'Ceritakan sistem yang saat ini harus dihubungkan dan data yang paling sering bermasalah.',
    ])
@endsection
