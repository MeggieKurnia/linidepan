@extends('layouts.app')

@section('title', 'Business Process Automation & AI Workflow | Linidepan')
@section('description', 'Integrasi AI workflow dan business process automation: LLM API, otomatisasi data, asisten internal, kontrol kualitas, dan review manusia.')
@section('body_class', 'page-service-detail')

@section('content')
    @include('services._detail', [
        'number' => '04',
        'eyebrow' => 'AI Workflow & Automation',
        'serviceName' => 'Business Process Automation & AI Workflow',
        'accent' => '#DDB65C',
        'titleLead' => 'AI yang masuk akal ke dalam',
        'titleAccent' => 'alur kerja.',
        'lede' => 'Integrasi LLM API, otomatisasi pengolahan data, dan asisten cerdas yang membantu tim bekerja lebih cepat—dengan kontrol kualitas dan jalur review manusia tetap terjaga.',
        'image' => 'images/work/luma.svg',
        'imageAlt' => 'Ilustrasi integrasi AI workflow dan otomasi data',
        'tags' => ['LLM API', 'Otomatisasi data', 'Asisten cerdas', 'Human-in-the-loop'],
        'statement' => 'AI yang baik bukan yang paling banyak bicara, tetapi yang menyelesaikan pekerjaan tepat pada bagian yang memang layak diotomatiskan.',
        'statementText' => 'Saya memetakan proses terlebih dahulu, lalu menentukan bagian mana yang cocok dibantu AI dan bagian mana yang tetap membutuhkan penilaian manusia. Hasil AI selalu punya jalur kontrol, validasi, dan eskalasi.',
        'for' => [
            'Pekerjaan berulang yang menghabiskan waktu tim setiap hari.',
            'Data tidak terstruktur yang perlu diringkas atau diklasifikasikan.',
            'Tim yang butuh asisten internal untuk mencari dan menyusun informasi.',
            'Proses yang ingin dipercepat tanpa kehilangan kendali kualitas.',
        ],
        'features' => [
            ['title' => 'Integrasi LLM API', 'text' => 'Model dipilih dan dihubungkan sesuai kebutuhan, dengan pengelolaan kunci dan biaya yang jelas.'],
            ['title' => 'Otomatisasi data', 'text' => 'Ekstraksi, ringkasan, klasifikasi, dan pembersihan data dapat berjalan otomatis dengan aturan yang terukur.'],
            ['title' => 'Asisten cerdas', 'text' => 'Asisten internal dibuat untuk membantu tim menemukan dan menyusun informasi dengan konteks yang tepat.'],
            ['title' => 'Human-in-the-loop', 'text' => 'Keputusan penting tetap melewati review manusia dengan konteks yang cukup untuk menilai.'],
            ['title' => 'Kontrol kualitas', 'text' => 'Output divalidasi dan dipantau agar kesalahan bisa terdeteksi dan diperbaiki.'],
            ['title' => 'Log & evaluasi', 'text' => 'Interaksi dan hasil dicatat untuk evaluasi, audit, serta perbaikan berkelanjutan.'],
        ],
        'approach' => [
            ['title' => 'Mulai dari proses yang jelas', 'text' => 'Saya memilih satu alur dengan batas dan keluaran yang jelas sebelum memperluas otomasi.'],
            ['title' => 'Uji dengan data nyata', 'text' => 'Alur diuji dengan data harian dan kasus sulit, bukan hanya contoh yang rapi.'],
            ['title' => 'Pantau setelah rilis', 'text' => 'Setelah dipakai, kualitas hasil dipantau dan aturan disesuaikan bila diperlukan.'],
        ],
        'projectSlugs' => ['fmcg-field-sales', 'property-project-tracking'],
        'faqs' => [
            ['q' => 'Apakah semua proses harus memakai AI?', 'a' => 'Tidak. AI hanya dipakai jika masalahnya memang cocok. Banyak proses lebih tepat diselesaikan dengan aturan dan workflow biasa.'],
            ['q' => 'Bagaimana jika hasil AI salah?', 'a' => 'Saya merancang validasi dan jalur review manusia. Kesalahan yang mungkin terjadi harus bisa terdeteksi dan diperbaiki tanpa merusak alur kerja.'],
            ['q' => 'Data perusahaan aman?', 'a' => 'Pengelolaan data dan pemilihan layanan dibahas sejak awal, termasuk batasan data yang boleh diproses oleh model.'],
            ['q' => 'Apakah AI bisa terhubung ke sistem yang sudah ada?', 'a' => 'Bisa. Integrasi dirancang agar AI bekerja bersama aplikasi, database, dan API yang sudah Anda pakai.'],
        ],
        'ctaTitle' => 'Mulai dari satu alur yang layak diotomatiskan.',
        'ctaText' => 'Ceritakan pekerjaan berulang yang paling menyita waktu dan hasil seperti apa yang Anda harapkan.',
    ])
@endsection
