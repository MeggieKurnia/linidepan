@extends('layouts.app')

@section('title', 'Jasa Pembuatan Aplikasi Web & Sistem Internal | Linidepan')
@section('description', 'Jasa pembuatan aplikasi web & sistem informasi perusahaan: ERP ringan, dashboard operasional, portal bisnis, dan API dengan Laravel, Node.js, atau React.')
@section('body_class', 'page-service-detail')

@section('content')
    @include('services._detail', [
        'number' => '01',
        'eyebrow' => 'Custom Web Application',
        'serviceName' => 'Jasa Pembuatan Aplikasi Web & Sistem Internal',
        'accent' => '#D98262',
        'titleLead' => 'Sistem internal yang mengikuti',
        'titleAccent' => 'cara kerja tim.',
        'lede' => 'Ketika spreadsheet dan alat terpisah mulai menghambat, saatnya membangun aplikasi web yang menyatukan data, peran, dan keputusan—tanpa memaksa tim bekerja dengan cara yang tidak wajar.',
        'image' => 'images/work/nadi.svg',
        'imageAlt' => 'Ilustrasi aplikasi web dan dashboard operasional',
        'tags' => ['Laravel', 'Node.js', 'Angular & React', 'PostgreSQL / MySQL'],
        'statement' => 'Aplikasi internal yang baik terasa sederhana di permukaan karena kerumitan ditempatkan pada tempat yang tepat.',
        'statementText' => 'Saya memetakan alur kerja sebelum menulis kode. Siapa menciptakan data, siapa mengubahnya, dan siapa yang harus bisa mempercayainya? Dari peta itu, saya merancang aplikasi yang mengurangi pekerjaan ganda dan memperjelas tanggung jawab.',
        'for' => [
            'Tim dengan proses bisnis yang mulai bergantung pada banyak spreadsheet.',
            'Perusahaan yang butuh ERP ringan atau portal bisnis yang sesuai alur sendiri.',
            'Operasional yang membutuhkan dashboard dan API yang bisa dipercaya.',
            'Sistem internal yang perlu berbicara dengan layanan dan database yang sudah ada.',
        ],
        'features' => [
            ['title' => 'Peta alur kerja', 'text' => 'Saya memetakan perpindahan data dan tanggung jawab sebelum merancang layar atau basis data.'],
            ['title' => 'Peran & izin', 'text' => 'Setiap orang melihat informasi yang relevan. Hak akses dirancang sebagai bagian dari alur, bukan tambalan.'],
            ['title' => 'Integritas data', 'text' => 'Validasi, aturan, dan riwayat perubahan disusun agar data bisa dipercaya dan ditelusuri.'],
            ['title' => 'API yang rapi', 'text' => 'Endpoint dirancang konsisten dan terdokumentasi agar mudah dipakai aplikasi lain.'],
            ['title' => 'Dashboard yang berguna', 'text' => 'Ringkasan dibuat untuk mendukung keputusan, bukan sekadar menampilkan semua angka.'],
            ['title' => 'Dokumentasi', 'text' => 'Keputusan dan perilaku sistem dicatat agar tim berikutnya dapat merawatnya.'],
        ],
        'approach' => [
            ['title' => 'Pahami pekerjaan sebenarnya', 'text' => 'Saya duduk bersama tim operasi dan mengamati alur nyata. Proses terdokumentasi sering berbeda dari yang terjadi setiap hari.'],
            ['title' => 'Buat ruang untuk kenyataan', 'text' => 'Sistem harus mendukung pengecualian yang wajar. Saya merancang jalur utama dan jalur alternatifnya.'],
            ['title' => 'Luncurkan tanpa menghentikan operasi', 'text' => 'Migrasi dan peluncuran direncanakan bertahap agar pekerjaan tetap berjalan.'],
        ],
        'projectSlugs' => ['distribution-stock-sync', 'manufacturing-production-monitoring'],
        'faqs' => [
            ['q' => 'Apakah aplikasi bisa menggantikan beberapa alat sekaligus?', 'a' => 'Bisa, jika memang masuk akal. Saya memetakan alat dan data yang ada, lalu menentukan apa yang sebaiknya disatukan dan apa yang lebih baik tetap terpisah dengan integrasi.'],
            ['q' => 'Bagaimana jika proses bisnis belum rapi?', 'a' => 'Justru itu momen yang tepat untuk memetakan. Saya membantu memperjelas alur dan pengecualian sebelum sistem mengunci kebiasaan yang belum diputuskan.'],
            ['q' => 'Apakah bisa memakai sistem lama sambil membangun yang baru?', 'a' => 'Bisa. Saya merancang migrasi bertahap, termasuk sinkronisasi data dan masa transisi, agar operasi tetap berjalan.'],
            ['q' => 'Siapa yang memiliki kode dan data?', 'a' => 'Source code, data, dan akses server menjadi milik Anda pada saat serah terima. Ketentuannya dicantumkan dalam perjanjian kerja sama.'],
        ],
        'ctaTitle' => 'Aplikasi yang membuat pekerjaan terasa lebih ringan.',
        'ctaText' => 'Ceritakan alur kerja yang paling merepotkan saat ini dan dampaknya pada tim.',
    ])
@endsection
