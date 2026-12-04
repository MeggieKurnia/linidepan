@extends('layouts.app')

@section('title', 'Operational Automation — Otomasi Proses & AI Workflow | LiniDepan')
@section('description', 'Otomasi pekerjaan berulang, approval, dan pelaporan dengan workflow dan AI agent yang dirancang untuk operasional bisnis.')
@section('body_class', 'page-service-detail')

@section('content')
    @include('services._detail', [
        'number' => '02',
        'eyebrow' => 'Operational Automation',
        'accent' => '#6F8F7A',
        'titleLead' => 'Pekerjaan berulang yang',
        'titleAccent' => 'berhenti menyita waktu.',
        'lede' => 'Untuk proses yang masih dikerjakan manual: input data, validasi, persetujuan, dan pelaporan. Kami merancang otomasi yang mengurangi pekerjaan berulang, dengan jalur eskalasi untuk kasus yang tidak standar.',
        'image' => 'images/work/luma.svg',
        'imageAlt' => 'Ilustrasi otomasi proses dan workflow operasional',
        'tags' => ['Workflow automation', 'AI agent', 'Approval automation', 'Reporting automation'],
        'statement' => 'Otomasi yang baik bukan sekadar memindahkan pekerjaan manual ke mesin. Ia mengurangi kesalahan dan memberi ruang untuk pekerjaan yang butuh penilaian.',
        'statementText' => 'Kami memetakan proses yang paling sering menghabiskan waktu, lalu menentukan bagian mana yang layak diotomatiskan. Untuk kasus yang tidak standar, kami menyiapkan jalur eskalasi agar keputusan manusia tetap ada di tempat yang tepat.',
        'for' => [
            'Proses input data dan validasi yang masih manual.',
            'Approval berlapis yang berjalan lewat chat dan tanda tangan fisik.',
            'Pelaporan rutin yang menyita waktu tim setiap periode.',
            'Pekerjaan berulang yang menimbulkan kesalahan dan lembur.',
        ],
        'features' => [
            ['title' => 'Pemetaan proses', 'text' => 'Kami memetakan langkah, keputusan, dan pengecualian sebelum satu otomasi pun dirancang.'],
            ['title' => 'Workflow terukur', 'text' => 'Setiap langkah memiliki status, penanggung jawab, dan jejak agar mudah dipantau.'],
            ['title' => 'AI dengan batas', 'text' => 'AI digunakan ketika memang relevan, dengan kontrol kualitas dan jalur review manusia.'],
            ['title' => 'Approval otomatis', 'text' => 'Persetujuan berjalan sesuai aturan, dengan visibilitas siapa yang menahan proses.'],
            ['title' => 'Pelaporan otomatis', 'text' => 'Rekap dibuat tanpa menunggu akhir periode dan dapat diakses tim yang berkepentingan.'],
            ['title' => 'Eskalasi', 'text' => 'Kasus tidak standar diteruskan ke orang yang tepat, bukan dipaksa mengikuti alur mesin.'],
        ],
        'approach' => [
            ['title' => 'Mulai dari bottleneck', 'text' => 'Kami memilih satu proses yang paling menghambat untuk diuji, sebelum memperluas otomasi.'],
            ['title' => 'Uji dengan kasus nyata', 'text' => 'Alur diuji dengan data harian dan pengecualian yang sering terjadi di lapangan.'],
            ['title' => 'Pantau setelah rilis', 'text' => 'Setelah dipakai, kami memantau kualitas hasil dan menyesuaikan aturan bila diperlukan.'],
        ],
        'projectSlugs' => ['fmcg-field-sales', 'logistics-shipment-visibility'],
        'faqs' => [
            ['q' => 'Apakah semua proses harus diotomatiskan sekaligus?', 'a' => 'Tidak. Kami menyarankan memulai dari proses yang paling berdampak dan paling jelas batasnya, lalu mengevaluasi hasilnya sebelum memperluas.'],
            ['q' => 'Apakah AI selalu dipakai?', 'a' => 'Tidak. AI hanya dipakai jika masalahnya memang cocok. Banyak proses lebih tepat diselesaikan dengan aturan dan workflow biasa.'],
            ['q' => 'Bagaimana jika ada kasus yang tidak standar?', 'a' => 'Kami merancang jalur eskalasi agar kasus tersebut diteruskan ke manusia yang berwenang, lengkap dengan konteks yang dibutuhkan.'],
            ['q' => 'Apakah otomasi bisa terhubung ke sistem yang ada?', 'a' => 'Bisa. Otomasi dirancang untuk bekerja dengan ERP, database, dan aplikasi yang sudah dipakai.'],
        ],
        'ctaTitle' => 'Kurangi pekerjaan berulang di tim Anda.',
        'ctaText' => 'Ceritakan proses yang paling banyak menyita waktu dan kesalahannya paling sering terjadi.',
    ])
@endsection
