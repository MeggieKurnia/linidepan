@extends('layouts.app')

@section('title', 'Custom Software Engineering — Aplikasi Internal & Dashboard | LiniDepan')
@section('description', 'Pengembangan aplikasi internal, manajemen inventori, distribusi, dan dashboard operasional yang mengikuti proses bisnis perusahaan.')
@section('body_class', 'page-service-detail')

@section('content')
    @include('services._detail', [
        'number' => '01',
        'eyebrow' => 'Custom Software Engineering',
        'accent' => '#D98262',
        'titleLead' => 'Aplikasi yang mengikuti',
        'titleAccent' => 'cara kerja tim.',
        'lede' => 'Ketika spreadsheet dan alat terpisah mulai menghambat, saatnya membangun aplikasi internal yang menyatukan data, peran, dan keputusan—tanpa memaksa tim bekerja dengan cara yang tidak wajar.',
        'image' => 'images/work/nadi.svg',
        'imageAlt' => 'Ilustrasi aplikasi internal dan dashboard operasional',
        'tags' => ['Internal applications', 'Inventory management', 'Distribution management', 'Operational dashboards'],
        'statement' => 'Aplikasi internal yang baik terasa sederhana di permukaan karena kerumitan ditempatkan pada tempat yang tepat.',
        'statementText' => 'Kami memetakan alur kerja sebelum menulis kode. Siapa menciptakan data, siapa mengubahnya, dan siapa yang harus bisa mempercayainya? Dari peta itu, kami merancang aplikasi yang mengurangi pekerjaan ganda dan memperjelas tanggung jawab.',
        'for' => [
            'Operasi yang mulai bergantung pada banyak spreadsheet.',
            'Tim yang butuh satu sumber data untuk mengambil keputusan.',
            'Distribusi dan inventori yang tidak sinkron antar-lokasi.',
            'Manajemen yang membutuhkan dashboard operasional yang bisa dipercaya.',
        ],
        'features' => [
            ['title' => 'Peta alur kerja', 'text' => 'Kami memetakan perpindahan data dan tanggung jawab sebelum merancang layar atau basis data.'],
            ['title' => 'Peran & izin', 'text' => 'Setiap orang melihat informasi yang relevan. Hak akses dirancang sebagai bagian dari alur, bukan tambalan.'],
            ['title' => 'Integritas data', 'text' => 'Validasi, aturan, dan riwayat perubahan disusun agar data bisa dipercaya dan ditelusuri.'],
            ['title' => 'Integrasi', 'text' => 'Aplikasi baru dapat berbicara dengan ERP, database, dan layanan yang sudah ada.'],
            ['title' => 'Dashboard yang berguna', 'text' => 'Ringkasan dibuat untuk mendukung keputusan, bukan sekadar menampilkan semua angka.'],
            ['title' => 'Dokumentasi', 'text' => 'Keputusan dan perilaku sistem dicatat agar tim berikutnya dapat merawatnya.'],
        ],
        'approach' => [
            ['title' => 'Pahami pekerjaan sebenarnya', 'text' => 'Kami duduk bersama tim operasi dan mengamati alur nyata. Proses terdokumentasi sering berbeda dari yang terjadi setiap hari.'],
            ['title' => 'Buat ruang untuk kenyataan', 'text' => 'Sistem harus mendukung pengecualian yang wajar. Kami merancang jalur utama dan jalur alternatifnya.'],
            ['title' => 'Luncurkan tanpa menghentikan operasi', 'text' => 'Migrasi dan peluncuran direncanakan bertahap agar pekerjaan tetap berjalan.'],
        ],
        'projectSlugs' => ['distribution-stock-sync', 'manufacturing-production-monitoring'],
        'faqs' => [
            ['q' => 'Apakah aplikasi bisa menggantikan beberapa alat sekaligus?', 'a' => 'Bisa, jika memang masuk akal. Kami memetakan alat dan data yang ada, lalu menentukan apa yang sebaiknya disatukan dan apa yang lebih baik tetap terpisah dengan integrasi.'],
            ['q' => 'Bagaimana jika proses bisnis belum rapi?', 'a' => 'Justru itu momen yang tepat untuk memetakan. Kami membantu memperjelas alur dan pengecualian sebelum sistem mengunci kebiasaan yang belum diputuskan.'],
            ['q' => 'Apakah kami bisa memakai sistem lama sambil membangun yang baru?', 'a' => 'Bisa. Kami merancang migrasi bertahap, termasuk sinkronisasi data dan masa transisi, agar operasi tetap berjalan.'],
            ['q' => 'Siapa yang memiliki kode dan data?', 'a' => 'Kepemilikan source code dan data disepakati dalam perjanjian kerja sama sebelum proyek dimulai.'],
        ],
        'ctaTitle' => 'Aplikasi yang membuat pekerjaan terasa lebih ringan.',
        'ctaText' => 'Ceritakan alur kerja yang paling merepotkan saat ini dan dampaknya pada tim.',
    ])
@endsection
