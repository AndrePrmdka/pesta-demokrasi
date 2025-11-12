<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pengaturan->nama_aplikasi ?? 'E-Voting Sekolah' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --primary-color: #1e40af;
            --secondary-color: #2563eb;
        }

        body {
            font-family: 'Baloo 2', cursive;
            background-color: #f8fafc;
            line-height: 1.7;
            color: #334155;
        }

        .gradient-bg {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .candidate-card {
            background-color: #ffffff;
            border-radius: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid #e5e7eb;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .candidate-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: var(--primary-color);
        }

        .candidate-card-image {
            aspect-ratio: 1 / 1;
            width: 100%;
            object-fit: cover;
        }

        .btn-primary {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: #ffffff;
            font-weight: 700;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 4px 15px -2px rgba(37, 99, 235, 0.3);
        }

        .btn-primary:hover {
            opacity: .9;
            transform: scale(1.03);
            box-shadow: 0 6px 20px -3px rgba(30, 64, 175, 0.4);
        }


        #mobile-menu {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateX(100%);

            border-radius: 1.25rem 0 0 1.25rem;
        }

        #mobile-menu.is-open {
            transform: translateX(0);
        }

        #mobile-menu-overlay {
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease-in-out, visibility 0s 0.3s linear;
        }

        #mobile-menu-overlay.is-open {
            opacity: 1;
            visibility: visible;
            transition-delay: 0s;
        }

        #candidate-modal {
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0s 0.3s linear;
            z-index: 999;
        }

        #candidate-modal.is-open {
            opacity: 1;
            visibility: visible;
            transition-delay: 0s;
        }

        .modal-content-inner {
            opacity: 0;
            transform: scale(0.9) translateY(20px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #candidate-modal.is-open .modal-content-inner {
            opacity: 1;
            transform: scale(1) translateY(0);
            transition-delay: 0.1s;
        }

        .line-clamp-2 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .card-slider-container {
            position: relative;
            overflow: hidden;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .card-slider-track {
            display: flex;
            transition: transform 0.3s ease-in-out;
        }

        .card-slider-slide {
            flex-shrink: 0;
            width: 100%;
        }

        .card-slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            background-color: rgba(255, 255, 255, 0.7);
            border-radius: 9999px;
            padding: 0.25rem;
            transition: background-color 0.2s ease;
            cursor: pointer;
        }

        .card-slider-btn:hover {
            background-color: rgba(255, 255, 255, 1);
        }

        .card-slider-btn.prev {
            left: 0.5rem;
        }

        .card-slider-btn.next {
            right: 0.5rem;
        }

        .card-slider-dots {
            position: absolute;
            bottom: 0.75rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            display: flex;
            gap: 0.375rem;
        }

        .card-slider-dot {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 9999px;
            transition: background-color 0.2s ease;
        }

        .jargon-box {
            background-color: #f1f5f9;
            padding: 1rem;
            border-radius: 0.75rem;
            text-align: center;
            margin-bottom: 1.5rem;
            border-left: 5px solid var(--secondary-color);
        }
         .btn-secondary {
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background-color: white;
            color: var(--primary-color);
        }
    </style>
</head>

<body>

    <header id="main-header" class="sticky top-0 bg-white/95 backdrop-blur-sm z-50 shadow-sm">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center md:py-0 py-1">
                <a href="{{ route('index') }}" class="flex items-center ">
                    <div class="flex items-center justify-center ">
                        <img src="{{ asset('img/logo.png') }}" width="80px" class=" text-white" >
                            
                        </img>
                    </div>

                    <h1 class="text-2xl font-bold text-gray-800 hidden sm:block">
                        {{ $pengaturan->nama_aplikasi ?? 'E-Voting Sekolah' }}
                    </h1>

                    <h1 class="text-xl font-bold text-gray-800 sm:hidden">
                        {{ $pengaturan->nama_aplikasi ?? 'E-Voting' }}
                    </h1>
                </a>
                <nav class="hidden md:flex space-x-8 items-center font-semibold">
                    <a href="#" class="text-gray-600 hover:gradient-text transition-colors">Beranda</a>
                    <a href="#pemilihan" class="text-gray-600 hover:gradient-text transition-colors">Pemilihan</a>
                    <a href="#cara-vote" class="text-gray-600 hover:gradient-text transition-colors">Tata Cara</a>
                    @if (session('siswa'))
                        <a href="{{ route('dashboard') }}" class="btn-primary text-base px-6 py-2">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary text-base px-6 py-2">Login</a>
                    @endif
                </nav>

                <div class="md:hidden">
                    <button id="hamburger-btn"
                        class="text-gray-700 p-2 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-600"
                        aria-label="Buka menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>


    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/50 z-50"></div>

    <div id="mobile-menu" class="fixed top-0 right-0 h-full w-3/4 max-w-sm bg-white z-[60] shadow-xl">

        <div class="flex justify-between items-center p-5 border-b border-gray-200">
            <h2 class="text-xl font-bold gradient-text">Menu</h2>
            <button id="close-menu-btn" class="text-gray-500 hover:text-blue-600 p-1 rounded-md hover:bg-gray-100"
                aria-label="Tutup menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <nav class="flex flex-col p-5 space-y-4">
            <a href="#"
                class="text-gray-700 font-semibold hover:text-blue-600 text-lg py-2 px-3 rounded-md hover:bg-gray-50">Beranda</a>
            <a href="#pemilihan"
                class="text-gray-700 font-semibold hover:text-blue-600 text-lg py-2 px-3 rounded-md hover:bg-gray-50">Pemilihan</a>
            <a href="#cara-vote"
                class="text-gray-700 font-semibold hover:text-blue-600 text-lg py-2 px-3 rounded-md hover:bg-gray-50">Tata
                Cara</a>

            <hr class="pt-4 border-gray-200">

            @if (session('siswa'))
                <a href="{{ route('dashboard') }}" class="btn-primary text-center text-base py-3">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-primary text-center text-base py-3">Login</a>
            @endif
        </nav>
    </div>


    <section class="gradient-bg text-white py-24 md:py-32 text-center relative overflow-hidden">
        <div
            class="absolute top-0 left-0 w-64 h-64 bg-white/10 rounded-full opacity-50 transform -translate-x-16 -translate-y-16">
        </div>
        <div
            class="absolute bottom-0 right-0 w-80 h-80 bg-white/10 rounded-full opacity-50 transform translate-x-20 translate-y-20">
        </div>

        <div class="container mx-auto px-4 flex flex-col items-center relative z-10">
            <h2 class="text-5xl md:text-6xl font-extrabold mb-4 leading-tight">Selamat Datang di
                {{ $pengaturan->nama_aplikasi ?? 'E-Voting Sekolah' }}</h2>
            <p
                class="text-lg font-semibold bg-white/20 backdrop-blur-sm px-5 py-2 rounded-lg inline-block mb-6 shadow-sm">
                E-Voting System
            </p>
            <p class="text-xl max-w-3xl mx-auto mb-10 font-light">Wujudkan pemimpin yang aktif dan bertanggung jawab
                melalui pemilihan digital yang transparan.</p>
               <div class="flex  flex-row gap-4">
                  <a href="#pemilihan"
                class="inline-block bg-white text-blue-700 font-bold text-lg py-3 px-7 whitespace-nowrap rounded-xl shadow-xl transform transition-transform duration-200 hover:scale-105 hover:shadow-2xl">
                Lihat Kandidat
            </a>
                 <a href="#cara-vote" class="btn btn-secondary font-bold py-3 whitespace-nowrap px-7 rounded-lg transition text-lg">
                    Cara Memilih
                </a>
            </div>
        </div>
    </section>

    <section id="pemilihan" class="py-24 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            @foreach ($pemilihanList as $pemilihan)
                <div class="mb-24 last:mb-0">
                    <div class="text-center max-w-3xl mx-auto mb-16">
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">{{ $pemilihan->nama }}</h2>
                        <p class="text-xl text-gray-500 mb-2">{{ $pemilihan->periode }}</p>
                        <span
                            class="inline-block px-4 py-1 text-sm font-semibold {{ $pemilihan->isOpen() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded-full">{{ $pemilihan->status }}</span>
                    </div>

                    @if ($pemilihan->isOpen())
                        <div class="flex justify-center mb-16">
                            <div id="countdown-{{ $pemilihan->id }}" data-deadline="{{ $pemilihan->ditutup_pada }}"
                                class="bg-white rounded-2xl shadow-xl p-6 sm:p-8 flex flex-wrap justify-center gap-6 sm:gap-10 w-full max-w-3xl border border-gray-100">
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @forelse ($pemilihan->kandidat as $item)
                            @php
                                $misiList = is_array($item->misi) ? $item->misi : json_decode($item->misi, true);

                                $validMisi = [];
                                if (is_array($misiList)) {
                                    $validMisi = array_filter($misiList, function ($m) {
                                        return isset($m['deskripsi']) && !empty(trim($m['deskripsi']));
                                    });
                                }
                                $totalValidMisi = count($validMisi);

                                $misiString = implode('|', array_column($validMisi, 'deskripsi'));

                                $misiUntukCard = array_slice($validMisi, 0, 2);

                                $pasanganModalData = [];
                                if (!empty($item->pasangan) && is_array($item->pasangan)) {
                                    foreach ($item->pasangan as $p) {
                                        $pasanganModalData[] = [
                                            'nama' => $p['nama'] ?? 'Tanpa Nama',
                                            'foto' => asset('storage/' . ($p['foto'] ?? 'placeholder.jpg')),
                                            'kelas' => $p['kelas'] ?? '-',
                                        ];
                                    }
                                }
                                $pasanganJson = json_encode($pasanganModalData);

                                $allPeople = [];
                                $namaLengkapArr = [];

                                $allPeople[] = [
                                    'nama' => $item->nama,
                                    'foto' => asset('storage/' . $item->foto),
                                    'no_urut' => $item->no_urut ?? '',
                                ];

                                $jabatanSingkat = str_ireplace('Pemilihan', '', $pemilihan->nama);
                                $jabatanSingkat = trim($jabatanSingkat);
                                if (empty($jabatanSingkat)) {
                                    $jabatanSingkat = 'Kandidat';
                                }

                                $namaLengkapArr[] =
                                    'Kandidat ' .
                                  
                                    e($item->no_urut ?? '-') .
                                    ' ' .
                                    e($item->nama);

                                if (!empty($item->pasangan) && is_array($item->pasangan)) {
                                    foreach ($item->pasangan as $p) {
                                        $nama = $p['nama'] ?? 'Tanpa Nama';
                                        $allPeople[] = [
                                            'nama' => $nama,
                                            'foto' => asset('storage/' . ($p['foto'] ?? 'placeholder.jpg')),
                                            'no_urut' => null,
                                        ];
                                        $namaLengkapArr[] = e($nama);
                                    }
                                }

                                $namaLengkap = implode(' & ', $namaLengkapArr);
                            @endphp

                            <div class="candidate-card flex flex-col" data-name="{{ $item->nama }}"
                                data-kelas="{{ $item->kelas }}" data-visi="{{ $item->visi }}"
                                data-misi="{{ $misiString }}" data-foto="{{ asset('storage/' . $item->foto) }}"
                                data-pasangan="{{ $pasanganJson }}" data-no-urut="{{ $item->no_urut }}"
                                data-pemilihan-nama="{{ $pemilihan->nama }}"
                                data-jargon="{{ $item->jargon ?? '' }}">

                                <div class="p-5">
                                    <div class="card-slider-container">
                                        <div class="card-slider-track">
                                            @foreach ($allPeople as $person)
                                                <div class="card-slider-slide">
                                                    <img src="{{ $person['foto'] }}" alt="{{ $person['nama'] }}"
                                                        class="candidate-card-image">
                                                </div>
                                            @endforeach
                                        </div>

                                        @if (count($allPeople) > 1)
                                            <button type="button" class="card-slider-btn prev text-gray-700">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                                </svg>
                                            </button>
                                            <button type="button" class="card-slider-btn next text-gray-700">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                </svg>
                                            </button>
                                            <div class="card-slider-dots">
                                                @foreach ($allPeople as $index => $person)
                                                    <div
                                                        class="card-slider-dot {{ $index == 0 ? 'bg-white' : 'bg-white/50' }}">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-6 pt-0 flex flex-col flex-grow text-center">
                                    <h4 class="text-lg font-bold text-gray-800 mb-2 h-auto"
                                        title="{{ strip_tags($namaLengkap) }}">
                                        {!! $namaLengkap !!}
                                    </h4>

                                    @if ($item->kelas)
                                        <p
                                            class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full mb-4 self-center">
                                            {{ $item->kelas }} {{ !empty($item->pasangan) ? ' & Tim' : '' }}
                                        </p>
                                    @endif

                                    <div class="text-left text-sm text-gray-600 mt-4 mb-6 flex-grow border-t pt-4">
                                        <p class="font-bold text-gray-800 text-base mb-1">Visi</p>
                                        <p class="italic text-gray-500 mb-4 line-clamp-2">"{{ $item->visi }}"</p>

                                        <p class="font-bold text-gray-800 text-base mb-1">Misi</p>

                                        <ul class="list-disc list-inside text-gray-500 space-y-1 text-sm">
                                            @if ($totalValidMisi > 0)
                                                @foreach ($misiUntukCard as $misi_item)
                                                    <li>{{ $misi_item['deskripsi'] }}</li>
                                                @endforeach

                                                @if ($totalValidMisi > 2)
                                                    <li class="list-none text-gray-400 italic text-xs mt-1">
                                                        ...dan lainnya
                                                    </li>
                                                @endif
                                            @else
                                                <li class="list-none">-</li>
                                            @endif
                                        </ul>
                                    </div>

                                    <button class="w-full btn-primary py-3 rounded-lg font-semibold text-sm mt-auto">
                                        Lihat Detail & Visi Misi
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-500 md:col-span-2 lg:col-span-4 text-lg">Belum ada kandidat
                                untuk
                                pemilihan ini.</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section id="cara-vote" class="py-24 bg-slate-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Tata Cara Memilih</h2>
                <p class="text-lg text-gray-600">Ikuti 4 langkah mudah berikut untuk memberikan suara Anda dalam
                    pemilihan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div
                    class="bg-white p-8 rounded-2xl shadow-lg text-center transform transition-all duration-300 hover:shadow-2xl hover:-translate-y-2">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 mb-8 rounded-full gradient-bg text-white shadow-lg">
                        <i class="fa-solid fa-right-to-bracket text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">1. Login Akun</h3>
                    <p class="text-gray-600">Masuk menggunakan akun siswa yang telah terdaftar.</p>
                </div>
                <div
                    class="bg-white p-8 rounded-2xl shadow-lg text-center transform transition-all duration-300 hover:shadow-2xl hover:-translate-y-2">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 mb-8 rounded-full gradient-bg text-white shadow-lg">
                        <i class="fa-solid fa-user-check text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">2. Verifikasi Data</h3>
                    <p class="text-gray-600">Pastikan data diri Anda sudah benar dan sesuai.</p>
                </div>
                <div
                    class="bg-white p-8 rounded-2xl shadow-lg text-center transform transition-all duration-300 hover:shadow-2xl hover:-translate-y-2">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 mb-8 rounded-full gradient-bg text-white shadow-lg">
                        <i class="fa-solid fa-hand-pointer text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">3. Pilih Kandidat</h3>
                    <p class="text-gray-600">Pilih kandidat terbaik dari setiap pemilihan.</p>
                </div>
                <div
                    class="bg-white p-8 rounded-2xl shadow-lg text-center transform transition-all duration-300 hover:shadow-2xl hover:-translate-y-2">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 mb-8 rounded-full gradient-bg text-white shadow-lg">
                        <i class="fa-solid fa-check-to-slot text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">4. Konfirmasi Pilihan</h3>
                    <p class="text-gray-600">Selesaikan dan kirim suara Anda secara rahasia.</p>
                </div>
            </div>

            <div class="text-center mt-20">
                <a href="{{ route('login') }}" class="btn-primary text-xl py-4 px-12">
                    Mulai Memilih Sekarang
                </a>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-white py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center md:text-left">
                <div>
                    <h3 class="text-2xl font-bold mb-4">{{ $pengaturan->nama_aplikasi ?? 'E-Voting Sekolah' }}</h3>
                    <p class="text-gray-400">Sistem pemilihan digital yang transparan, aman, dan demokratis untuk
                        masa depan sekolah.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Beranda</a>
                        </li>
                        <li><a href="#pemilihan"
                                class="text-gray-400 hover:text-white transition-colors">Pemilihan</a></li>
                        <li><a href="#cara-vote" class="text-gray-400 hover:text-white transition-colors">Tata
                                Cara</a></li>
                        <li><a href="{{ route('login') }}"
                                class="text-gray-400 hover:text-white transition-colors">Login</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Kontak</h3>
                    <p class="text-gray-400 mb-2">{{ $pengaturan->nama_sekolah ?? 'SMA Negeri 1 Contoh' }}</p>
                    <p class="text-gray-400 mb-2">{{ $pengaturan->alamat ?? 'Jl. Pendidikan No. 123' }}</p>
                    <p class="text-gray-400">{{ $pengaturan->email ?? 'evoting@sekolah.sch.id' }}</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-10 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} {{ $pengaturan->nama_aplikasi ?? 'E-Voting Sekolah' }}. All rights
                    reserved.</p>
            </div>
        </div>
    </footer>

    <div id="candidate-modal"
        class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm flex items-center justify-center p-4">

        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden modal-content-inner relative">

            <button id="close-modal-btn"
                class="absolute top-4 right-4 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-full p-2 transition z-20"
                aria-label="Tutup modal">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="p-8 pb-0 flex-shrink-0">
                <div class="relative w-full mb-6">
                    <div
                        class="relative w-40 h-40 mx-auto overflow-hidden rounded-2xl shadow-lg border-4 border-white">
                        <div id="modal-slider-track-images"
                            class="flex h-full transition-transform duration-500 ease-in-out">
                        </div>
                    </div>

                    <div class="relative w-full text-center mt-4 h-24 overflow-hidden">
                        <div id="modal-slider-track-text"
                            class="flex h-full transition-transform duration-500 ease-in-out">
                        </div>
                    </div>

                    <button id="modal-slider-prev"
                        class="absolute left-0 top-1/2 -translate-y-1/2 bg-white/50 hover:bg-white text-gray-700 rounded-full p-2 transition shadow-md hidden">
                        <i class="fa-solid fa-chevron-left h-5 w-5"></i>
                    </button>
                    <button id="modal-slider-next"
                        class="absolute right-0 top-1/2 -translate-y-1/2 bg-white/50 hover:bg-white text-gray-700 rounded-full p-2 transition shadow-md hidden">
                        <i class="fa-solid fa-chevron-right h-5 w-5"></i>
                    </button>

                    <div id="modal-slider-dots" class="flex justify-center gap-2 mt-4">
                    </div>
                </div>
            </div>

            <div class="p-8 pt-0 overflow-y-auto">
                <div id="jargon-container" class="jargon-box hidden">
                    <p class="text-xl font-bold gradient-text mb-1">Jargon</p>
                    <p id="modal-candidate-jargon" class="text-gray-700 italic font-medium"></p>
                </div>

                <hr class="my-6 border-gray-200">
                <div class="space-y-6">
                    <div>
                        <h3 class="text-xl font-bold gradient-text mb-2">Visi</h3>
                        <p id="modal-candidate-visi" class="text-gray-600 leading-relaxed text-base"></p>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold gradient-text mb-2">Misi</h3>
                        <ul id="modal-candidate-misi"
                            class="list-decimal list-inside text-gray-600 space-y-2 leading-relaxed text-base">
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', () => {

            document.querySelectorAll('[id^="countdown-"]').forEach(el => {
                const deadline = new Date(el.dataset.deadline).getTime();
                const updateClock = () => {
                    const now = new Date().getTime();
                    const d = deadline - now;
                    if (d < 0) {
                        el.innerHTML =
                            `<h3 class='text-2xl font-bold text-red-500 text-center w-full'>Waktu Pemilihan Telah Berakhir!</h3>`;
                        clearInterval(interval);
                        return;
                    }
                    const days = Math.floor(d / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((d % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((d % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((d % (1000 * 60)) / 1000);
                    el.innerHTML =
                        `<div class='text-center'><span class='text-4xl sm:text-5xl font-bold gradient-text'>${String(days).padStart(2, '0')}</span><div class="text-sm sm:text-base text-gray-500">Hari</div></div>
                         <div class='text-center'><span class='text-4xl sm:text-5xl font-bold gradient-text'>${String(hours).padStart(2, '0')}</span><div class="text-sm sm:text-base text-gray-500">Jam</div></div>
                         <div class='text-center'><span class='text-4xl sm:text-5xl font-bold gradient-text'>${String(minutes).padStart(2, '0')}</span><div class="text-sm sm:text-base text-gray-500">Menit</div></div>
                         <div class='text-center'><span class='text-4xl sm:text-5xl font-bold gradient-text'>${String(seconds).padStart(2, '0')}</span><div class="text-sm sm:text-base text-gray-500">Detik</div></div>`;
                };
                updateClock();
                const interval = setInterval(updateClock, 1000);
            });

            document.querySelectorAll('.candidate-card').forEach(card => {
                const sliderContainer = card.querySelector('.card-slider-container');
                if (!sliderContainer) return;

                const track = sliderContainer.querySelector('.card-slider-track');
                const slides = Array.from(track.children);
                const nextBtn = sliderContainer.querySelector('.card-slider-btn.next');
                const prevBtn = sliderContainer.querySelector('.card-slider-btn.prev');
                const dots = sliderContainer.querySelectorAll('.card-slider-dot');

                let currentIndex = 0;
                const totalSlides = slides.length;

                if (totalSlides <= 1) return;

                const updateSlider = () => {
                    track.style.transform = `translateX(-${currentIndex * 100}%)`;
                    dots.forEach((dot, index) => {
                        dot.classList.toggle('bg-white', index === currentIndex);
                        dot.classList.toggle('bg-white/50', index !== currentIndex);
                    });
                };

                nextBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    e.preventDefault();
                    currentIndex = (currentIndex + 1) % totalSlides;
                    updateSlider();
                });

                prevBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    e.preventDefault();
                    currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
                    updateSlider();
                });
            });

            const modal = document.getElementById('candidate-modal');
            if (modal) {
                const modalVisi = document.getElementById('modal-candidate-visi');
                const modalMisi = document.getElementById('modal-candidate-misi');
                const modalJargon = document.getElementById('modal-candidate-jargon');
                const jargonContainer = document.getElementById('jargon-container');
                const closeModalBtn = document.getElementById('close-modal-btn');
                const imgTrack = document.getElementById('modal-slider-track-images');
                const textTrack = document.getElementById('modal-slider-track-text');
                const dotsContainer = document.getElementById('modal-slider-dots');
                const btnPrev = document.getElementById('modal-slider-prev');
                const btnNext = document.getElementById('modal-slider-next');

                let currentSlide = 0;
                let totalSlides = 0;
                let slideInterval;

                const showSlide = (index) => {
                    if (!imgTrack || !textTrack || !dotsContainer) return;
                    currentSlide = (index + totalSlides) % totalSlides;
                    imgTrack.style.transform = `translateX(-${currentSlide * 100}%)`;
                    textTrack.style.transform = `translateX(-${currentSlide * 100}%)`;
                    Array.from(dotsContainer.children).forEach((dot, i) => {
                        dot.classList.toggle('bg-blue-700', i === currentSlide);
                        dot.classList.toggle('bg-gray-300', i !== currentSlide);
                    });
                };

                btnNext.addEventListener('click', () => {
                    showSlide(currentSlide + 1);
                    clearInterval(slideInterval);
                });

                btnPrev.addEventListener('click', () => {
                    showSlide(currentSlide - 1);
                    clearInterval(slideInterval);
                });

                const openModal = (card, startSlide = 0) => {
                    currentSlide = 0;
                    totalSlides = 0;
                    imgTrack.innerHTML = '';
                    textTrack.innerHTML = '';
                    dotsContainer.innerHTML = '';
                    clearInterval(slideInterval);

                    const mainName = card.dataset.name;
                    const mainFoto = card.dataset.foto;
                    const mainKelas = card.dataset.kelas;
                    const noUrut = card.dataset.noUrut;
                    const pemilihanNama = card.dataset.pemilihanNama || 'Kandidat';
                    const visi = card.dataset.visi;
                    const misiString = card.dataset.misi;
                    const jargon = card.dataset.jargon;

                    let jabatanSingkat = pemilihanNama.replace(/Pemilihan/i, '').trim();
                    if (jabatanSingkat === '') jabatanSingkat = 'Kandidat';

                    let pasangan = [];
                    try {
                        pasangan = JSON.parse(card.dataset.pasangan || '[]');
                    } catch (e) {
                        console.error('Gagal mem-parsing data-pasangan JSON:', e);
                        pasangan = [];
                    }

                    const allPeople = [{
                            nama: mainName,
                            foto: mainFoto,
                            kelas: mainKelas,
                            title: `Kandidat ${jabatanSingkat} ${noUrut}`
                        },
                        ...pasangan.map(p => ({
                            nama: p.nama,
                            foto: p.foto,
                            kelas: p.kelas,
                            title: 'Pasangan'
                        }))
                    ];
                    totalSlides = allPeople.length;

                    allPeople.forEach((person, index) => {
                        const imgSlide = document.createElement('div');
                        imgSlide.className = 'w-full h-full flex-shrink-0';
                        imgSlide.innerHTML =
                            `<img src="${person.foto}" alt="${person.nama}" class="w-full h-full object-cover">`;
                        imgTrack.appendChild(imgSlide);

                        const textSlide = document.createElement('div');
                        textSlide.className =
                            'w-full h-full flex-shrink-0 flex flex-col justify-center';

                        let heading, subHeading;

                        if (index === 0) {
                            heading = `${person.title} ${person.nama}`;
                            subHeading = person.kelas ?? '-';
                        } else {
                            heading = person.nama;
                            subHeading = person.title;
                        }

                        textSlide.innerHTML = `
                            <h2 class="text-2xl font-bold text-gray-900 mb-1">${heading}</h2>
                            <p class="text-blue-600 font-semibold">${subHeading}</p>
                            ${ index !== 0 ? `<p class="text-gray-500">${person.kelas ?? '-'}</p>` : '' }
                        `;

                        textTrack.appendChild(textSlide);

                        const dot = document.createElement('button');
                        dot.className =
                            `w-2.5 h-2.5 rounded-full transition ${index === 0 ? 'bg-blue-700' : 'bg-gray-300'}`;
                        dot.addEventListener('click', () => {
                            showSlide(index);
                            clearInterval(slideInterval);
                        });
                        dotsContainer.appendChild(dot);
                    });

                    if (jargon && jargon.trim() !== '') {
                        modalJargon.textContent = jargon.trim();
                        jargonContainer.classList.remove('hidden');
                    } else {
                        jargonContainer.classList.add('hidden');
                    }

                    modalVisi.textContent = visi;
                    modalMisi.innerHTML = '';

                    const misiList = misiString.split('|');
                    if (misiList.length > 0 && misiList[0].trim() !== '') {
                        misiList.forEach(m => {
                            if (m.trim()) {
                                const li = document.createElement('li');
                                li.textContent = m;
                                modalMisi.appendChild(li);
                            }
                        });
                    } else {
                        modalMisi.innerHTML = '<li>Belum ada misi yang dicantumkan.</li>';
                    }

                    if (totalSlides > 1) {
                        btnPrev.classList.remove('hidden');
                        btnNext.classList.remove('hidden');
                        dotsContainer.classList.remove('hidden');
                        slideInterval = setInterval(() => {
                            showSlide(currentSlide + 1);
                        }, 4000);
                    } else {
                        btnPrev.classList.add('hidden');
                        btnNext.classList.add('hidden');
                        dotsContainer.classList.add('hidden');
                    }

                    showSlide(startSlide);
                    modal.classList.add('is-open');
                    document.body.style.overflow = 'hidden';
                };

                const closeModal = () => {
                    modal.classList.remove('is-open');
                    document.body.style.overflow = 'auto';
                    clearInterval(slideInterval);
                };

                document.querySelectorAll('.candidate-card').forEach(card => {
                    card.addEventListener('click', (e) => {
                        if (e.target.closest('.card-slider-btn')) {
                            return;
                        }
                        e.preventDefault();
                        openModal(card, 0);
                    });
                });

                if (closeModalBtn) {
                    closeModalBtn.onclick = closeModal;
                }

                modal.onclick = e => {
                    if (e.target === modal) {
                        closeModal();
                    }
                };

                document.addEventListener('keydown', (e) => {
                    if (e.key === "Escape" && modal.classList.contains('is-open')) {
                        closeModal();
                    }
                });
            }


            const hamburgerBtn = document.getElementById('hamburger-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
            const closeMenuBtn = document.getElementById('close-menu-btn');

            const openMenu = () => {
                mobileMenu.classList.add('is-open');
                mobileMenuOverlay.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            };

            const closeMenu = () => {
                mobileMenu.classList.remove('is-open');
                mobileMenuOverlay.classList.remove('is-open');
                document.body.style.overflow = 'auto';
            };

            if (hamburgerBtn) {
                hamburgerBtn.addEventListener('click', openMenu);
            }
            if (closeMenuBtn) {
                closeMenuBtn.addEventListener('click', closeMenu);
            }
            if (mobileMenuOverlay) {
                mobileMenuOverlay.addEventListener('click', closeMenu);
            }


            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {

                    if (link.getAttribute('href').startsWith('#') || link.getAttribute('href') ===
                        '#') {
                        closeMenu();
                    }


                });
            });

        });
    </script>
</body>

</html>
