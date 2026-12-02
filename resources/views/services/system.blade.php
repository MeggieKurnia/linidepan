@extends('layouts.app')

@section('title', 'Jasa Pembuatan Sistem Kustom & Internal Tools — LiniDepan')
@section('description', 'Perancangan dan pengembangan sistem kustom, ERP, CRM, dan internal tools yang mengikuti cara kerja tim Anda.')
@section('body_class', 'page-service-detail')

@section('content')
    @include('services._detail', [
        'number' => '03',
        'eyebrow' => 'Sistem kustom',
        'accent' => '#AFCBBB',
        'titleLead' => 'Sistem yang mengikuti',
        'titleAccent' => 'cara kerja Anda.',
        'lede' => 'Ketika spreadsheet mulai menjadi beban, saatnya membangun sistem yang menyatukan data, peran, dan keputusan—tanpa memaksa tim bekerja dengan cara yang tidak wajar.',
        'image' => 'images/work/rangkai.svg',
        'imageAlt' => 'Tampilan sistem logistik Rangkai yang dirancang LiniDepan',
        'tags' => ['ERP', 'CRM', 'Internal tools', 'Dashboard', 'API integration'],
        'statement' => 'Sistem yang baik terasa sederhana di permukaan karena kerumitannya ditempatkan di tempat yang tepat.',
        'statementText' => 'Kami memetakan aliran kerja sebelum menulis kode. Siapa menciptakan data, siapa mengubahnya, dan siapa yang harus bisa mempercayainya? Dari peta itu, kami merancang sistem yang mengurangi pekerjaan ganda dan memperjelas tanggung jawab.',
        'for' => [
            'Operasi yang mulai bergantung pada banyak spreadsheet.',
            'Tim yang butuh satu sumber data untuk mengambil keputusan.',
            'Perusahaan yang ingin menghubungkan CRM, ERP, dan layanan lain.',
            'Layanan internal yang perlu lebih mudah dipakai oleh karyawan.',
        ],
        'features' => [
            ['title' => 'Peta alur kerja', 'text' => 'Kami memetakan perpindahan data dan tanggung jawab sebelum merancang layar atau basis data.'],
            ['title' => 'Peran & izin', 'text' => 'Setiap orang melihat informasi yang relevan. Hak akses dirancang sebagai bagian dari alur, bukan tambalan.'],
            ['title' => 'Integritas data', 'text' => 'Aturan, validasi, dan riwayat perubahan disusun agar data bisa dipercaya dan ditelusuri.'],
            ['title' => 'Integrasi', 'text' => 'Sistem baru dapat berbicara dengan layanan yang sudah ada tanpa menciptakan pulau data baru.'],
            ['title' => 'Dasbor yang berguna', 'text' => 'Ringkasan dibuat untuk mendukung keputusan, bukan sekadar menampilkan semua angka yang tersedia.'],
            ['title' => 'Dokumentasi', 'text' => 'Keputusan dan perilaku sistem dicatat agar tim berikutnya dapat merawatnya dengan tenang.'],
        ],
        'approach' => [
            ['title' => 'Pahami pekerjaan sebenarnya', 'text' => 'Kami duduk bersama tim operasi dan mengamati alur nyata. Proses yang terdokumentasi sering berbeda dari yang terjadi setiap hari.'],
            ['title' => 'Buat ruang untuk kenyataan', 'text' => 'Sistem harus mendukung pengecualian yang wajar. Kami merancang jalur utama dan jalur alternatifnya dengan sadar.'],
            ['title' => 'Luncurkan tanpa menghentikan operasi', 'text' => 'Migrasi dan peluncuran direncanakan bertahap agar pekerjaan tetap berjalan dan tim bisa beradaptasi.'],
        ],
        'projectSlugs' => ['rangkai', 'nadi'],
        'faqs' => [
            ['q' => 'Apakah sistem bisa menggantikan beberapa alat sekaligus?', 'a' => 'Bisa, jika memang masuk akal. Kami memetakan alat dan data yang ada, lalu menentukan apa yang sebaiknya disatukan dan apa yang lebih baik tetap terpisah dengan integrasi.'],
            ['q' => 'Bagaimana jika proses bisnis kami belum rapi?', 'a' => 'Justru itu momen yang tepat untuk memetakan. Kami membantu memperjelas alur dan pengecualian sebelum sistem mengunci kebiasaan yang belum diputuskan.'],
            ['q' => 'Apakah kami bisa memakai sistem lama sambil membangun yang baru?', 'a' => 'Bisa. Kami merancang migrasi bertahap, termasuk sinkronisasi data dan masa transisi, agar operasi tetap berjalan.'],
            ['q' => 'Siapa yang memiliki kode dan data?', 'a' => 'Anda. Kami bekerja dengan akun, repositori, dan infrastruktur milik Anda sejak awal. Serah terima mencakup dokumentasi dan pengetahuan yang dibutuhkan tim internal.'],
        ],
        'ctaTitle' => 'Satu sistem yang membuat pekerjaan terasa lebih ringan.',
        'ctaText' => 'Ceritakan alur kerja yang paling merepotkan saat ini dan dampaknya pada tim.',
    ])
@endsection
