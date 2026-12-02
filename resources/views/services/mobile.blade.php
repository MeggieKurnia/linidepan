@extends('layouts.app')

@section('title', 'Jasa Pembuatan Aplikasi Mobile — LiniDepan')
@section('description', 'Pengembangan aplikasi mobile iOS dan Android yang cepat, jelas, dan terasa ringan—dirancang untuk konteks penggunaan nyata.')
@section('body_class', 'page-service-detail')

@section('content')
    @include('services._detail', [
        'number' => '02',
        'eyebrow' => 'Aplikasi mobile',
        'accent' => '#6F8F7A',
        'titleLead' => 'Aplikasi yang terasa',
        'titleAccent' => 'ringan di tangan.',
        'lede' => 'Aplikasi yang baik tidak menambah pekerjaan. Ia mengurangi gesekan, mengingat konteks, dan tetap berguna ketika sinyal atau waktu sedang tidak bersahabat.',
        'image' => 'images/work/tanam.svg',
        'imageAlt' => 'Tampilan aplikasi mobile Tanam yang dirancang LiniDepan',
        'tags' => ['iOS', 'Android', 'React Native', 'Offline-first', 'Mobile design'],
        'statement' => 'Aplikasi mobile bukan website yang diperkecil. Ia punya ritme, jarak, dan kebiasaan pengguna yang berbeda.',
        'statementText' => 'Kami merancang untuk tangan yang sibuk, ruang layar yang kecil, dan perhatian yang terbagi. Setiap fitur diuji apakah layak mendapat tempat di ponsel—bukan hanya apakah bisa dibuat.',
        'for' => [
            'Produk yang perlu menemani pengguna sehari-hari.',
            'Layanan lapangan yang bekerja di kondisi sinyal tidak stabil.',
            'Komunitas atau pelanggan yang ingin akses lebih cepat.',
            'Bisnis yang ingin menyatukan pengalaman web dan mobile.',
        ],
        'features' => [
            ['title' => 'Onboarding yang jelas', 'text' => 'Pengguna memahami nilai aplikasi sejak menit pertama. Tidak ada tur panjang yang bisa dilewati.'],
            ['title' => 'Offline-first', 'text' => 'Data penting tetap bisa diakses dan diantrekan ketika koneksi kembali. Pengalaman tidak berhenti karena sinyal.'],
            ['title' => 'Navigasi yang wajar', 'text' => 'Struktur mengikuti kebiasaan pengguna dan batasan platform, bukan memaksakan pola dari web.'],
            ['title' => 'Performa', 'text' => 'Aplikasi dijaga ringan di perangkat kelas menengah dengan optimasi aset, state, dan pemuatan bertahap.'],
            ['title' => 'Gerak yang membantu', 'text' => 'Transisi dan umpan balik memberi konteks, bukan sekadar mempercantik perpindahan layar.'],
            ['title' => 'Siap tumbuh', 'text' => 'Arsitektur dan komponen disusun agar fitur baru bisa ditambahkan tanpa membongkar alur utama.'],
        ],
        'approach' => [
            ['title' => 'Riset di konteks nyata', 'text' => 'Kami mengamati penggunaan di tempat kejadian—bukan hanya di ruang rapat. Konteks menentukan keputusan desain.'],
            ['title' => 'Prototipe di perangkat', 'text' => 'Prototipe diuji langsung di ponsel. Ukuran, kontras, dan jangkauan jempol diperiksa sejak awal.'],
            ['title' => 'Rilis bertahap', 'text' => 'Peluncuran dilakukan dengan lingkup yang terukur. Umpan balik nyata menjadi bahan iterasi berikutnya.'],
        ],
        'projectSlugs' => ['tanam', 'nadi'],
        'faqs' => [
            ['q' => 'Apakah aplikasi dibuat native atau cross-platform?', 'a' => 'Kami memilih berdasarkan kebutuhan. React Native sering menjadi pilihan efisien untuk banyak produk, sementara fitur yang sangat bergantung pada performa perangkat bisa memerlukan pendekatan native.'],
            ['q' => 'Bagaimana dengan publikasi ke App Store dan Play Store?', 'a' => 'Kami membantu proses persiapan build, aset, metadata, dan persyaratan platform. Akun developer tetap milik Anda agar kendali penuh berada di tangan Anda.'],
            ['q' => 'Apakah aplikasi bisa terhubung ke sistem internal?', 'a' => 'Bisa. Kami merancang API dan sinkronisasi data dengan sistem yang sudah ada, termasuk penanganan konflik dan mode offline.'],
            ['q' => 'Bagaimana jika kami sudah punya desain?', 'a' => 'Kami dapat melakukan review desain, menyesuaikan dengan perilaku platform, lalu melanjutkan ke engineering. Kami juga bisa bekerja langsung dari sistem desain Anda.'],
        ],
        'ctaTitle' => 'Produk yang layak menemani pengguna setiap hari.',
        'ctaText' => 'Ceritakan konteks penggunaan, perangkat, dan hal yang paling sering menghambat pengguna saat ini.',
    ])
@endsection
