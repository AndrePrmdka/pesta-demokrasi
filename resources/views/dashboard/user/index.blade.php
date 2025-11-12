<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilih | {{ $pengaturan->nama_aplikasi ?? 'E-Voting OSIS' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1e40af;
            --secondary-color: #2563eb;
        }

        body {
            font-family: 'Baloo 2', cursive;
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23e2e8f0' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .gradient-bg {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .candidate-card {
            background-color: #ffffff;
            border-radius: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid #e5e7eb;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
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

        .alert-fade-out {
            transition: opacity 0.5s ease, max-height 0.5s ease, margin 0.5s ease, padding 0.5s ease;
            opacity: 1;
            max-height: 100px;
            overflow: hidden;
        }

        .alert-fading-out {
            opacity: 0;
            max-height: 0;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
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

        #confirmation-modal {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            backdrop-filter: blur(0px);
            transition: opacity 0.3s ease, visibility 0s 0.3s linear, backdrop-filter 0.3s ease;
        }

        #confirmation-modal.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            backdrop-filter: blur(4px);
            transition: opacity 0.3s ease, visibility 0s 0s linear, backdrop-filter 0.3s ease;
        }

        #confirmation-modal .modal-content-inner {
            opacity: 0;
            transform: scale(0.9) translateY(20px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #confirmation-modal.is-open .modal-content-inner {
            opacity: 1;
            transform: scale(1) translateY(0);
            transition-delay: 0.1s;
        }
    </style>
</head>

<body class="bg-gray-50">

    <header class="bg-white shadow-md sticky top-0 z-40">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="gradient-bg rounded-lg p-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ $pengaturan->nama_aplikasi ?? 'E-Voting OSIS' }}
                    </h1>
                </a>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex items-center gap-2 text-red-500 font-semibold hover:text-red-700 transition">
                    <span>Logout</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <main class="container mx-auto p-4 md:p-8">
        @if (session('success'))
            <div id="success-alert"
                class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg shadow-md mb-6 flex justify-between items-center alert-fade-out"
                role="alert">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-green-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="font-bold">{{ session('success') }}</p>
                </div>
                <button type="button" id="close-alert-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 hover:text-green-800"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        <section class="gradient-bg text-white rounded-xl shadow-lg p-8 mb-8">
            <h2 class="text-3xl font-bold">Selamat Datang, {{ $siswa->nama ?? 'Pemilih' }}!</h2>
            <p class="opacity-80 mt-1">{{ $siswa->nis ? 'NIS: ' . $siswa->nis : 'Token: ' . $siswa->password }}</p>
            <p class="mt-4 font-semibold">Gunakan hak pilih Anda untuk setiap pemilihan di bawah ini.</p>
        </section>

        @foreach ($pemilihanList as $pemilihan)
            @php
                $sudahVote = isset($votes[$pemilihan->id]);
            @endphp

            <section class="mb-20">
                <h3 class="text-3xl font-bold text-center text-gray-800 mb-6">{{ $pemilihan->nama }}</h3>
                <p class="text-center text-gray-500 mb-8">Periode: {{ $pemilihan->periode ?? '-' }}</p>

                @if (now()->lt($pemilihan->dibuka_pada))
                    <div class="text-center bg-white rounded-xl shadow-lg p-12">
                        <h2 class="text-4xl font-bold text-amber-500">Pemilihan Belum Dibuka</h2>
                        <p class="text-gray-600 mt-4 text-lg">
                            Pemilihan ini akan dibuka pada
                            <strong>{{ $pemilihan->dibuka_pada->format('d M Y H:i') }}</strong>.
                        </p>
                    </div>
                @elseif (now()->gt($pemilihan->ditutup_pada))
                    <div class="text-center bg-white rounded-xl shadow-lg p-12">
                        <h2 class="text-4xl font-bold text-gray-800">Pemilihan Ditutup</h2>
                        <p class="text-gray-600 mt-4 text-lg">Waktu pemilihan ini telah berakhir.</p>
                    </div>
                @elseif ($sudahVote)
                    <div class="text-center bg-white rounded-xl shadow-lg p-12">
                        <h2 class="text-4xl font-bold text-green-600">Terima Kasih Telah Memilih!</h2>
                        <p class="text-gray-600 mt-4 text-lg">Suara Anda untuk pemilihan ini telah tercatat.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 gap-6">
                        @foreach ($pemilihan->kandidat as $item)
                            @php
                                $misiList = is_array($item->misi) ? $item->misi : json_decode($item->misi, true);
                                $jargon = $item->jargon ?? null;

                                $allPeople = [];
                                $namaLengkapArr = [];

                                $jabatanSingkat = str_ireplace('Pemilihan', '', $pemilihan->nama);
                                $jabatanSingkat = trim($jabatanSingkat);
                                if (empty($jabatanSingkat)) {
                                    $jabatanSingkat = 'Kandidat';
                                }

                                $namaKandidatUtama = $item->nama;
                                $noUrut = $item->no_urut ?? '-';
                                $namaKlik = "Calon {$jabatanSingkat} {$noUrut} {$namaKandidatUtama}"; // Nama yang dikirim ke modal

                                $allPeople[] = [
                                    'nama' => $namaKandidatUtama,
                                    'foto' => asset('storage/' . $item->foto),
                                ];

                                $namaLengkapArr[] = $namaKlik;

                                if (!empty($item->pasangan) && is_array($item->pasangan)) {
                                    foreach ($item->pasangan as $p) {
                                        $nama = $p['nama'] ?? 'Pasangan';

                                        $allPeople[] = [
                                            'nama' => $nama,
                                            'foto' => asset('storage/' . ($p['foto'] ?? 'placeholder.jpg')),
                                        ];

                                        $namaLengkapArr[] = e($nama);
                                    }
                                }

                                $namaTampilan = implode(' & ', $namaLengkapArr);
                            @endphp

                            <div class="flex flex-col candidate-card cursor-pointer" data-id="{{ $item->id }}"
                                data-name="{{ $namaKlik }}" data-pemilihan="{{ $pemilihan->id }}"
                                data-no-urut="{{ $noUrut }}" data-jargon="{{ $jargon }}">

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

                                <div class="p-5 pt-0 flex flex-col flex-grow text-center">
                                    <h4 class="text-lg font-bold text-gray-800 mb-2 h-auto"
                                        title="{{ strip_tags($namaTampilan) }}">
                                        {!! $namaTampilan !!}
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
                                        <ul class="list-disc list-inside text-gray-500 space-y-1 text-sm mb-4">
                                            @if (is_array($misiList) && count($misiList) > 0)
                                                @foreach ($misiList as $misi_item)
                                                    @if (isset($misi_item['deskripsi']) && !empty($misi_item['deskripsi']))
                                                        <li>{{ $misi_item['deskripsi'] }}</li>
                                                    @endif
                                                @endforeach
                                            @else
                                                <li class="list-none">-</li>
                                            @endif
                                        </ul>

                                        @if ($jargon)
                                            <p class="font-bold text-gray-800 text-base mb-1">Jargon</p>
                                            <p class="text-xs italic text-gray-600">
                                                "{{ $jargon }}"
                                            </p>
                                        @endif
                                    </div>

                                    <button type="button"
                                        class="w-full mt-auto bg-blue-600 text-white py-3 rounded-lg font-semibold text-base btn hover:bg-blue-700 shadow-lg hover:shadow-xl">
                                        Pilih {{ Str::words($item->nama, 1, '') }}
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endforeach
    </main>

    <div id="confirmation-modal"
        class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center p-4 z-50">
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all p-8 text-center modal-content-inner">
            <div
                class="w-20 h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Konfirmasi Pilihan Anda</h3>
            <p class="text-gray-600 mt-4">Apakah Anda yakin ingin memilih <strong id="modal-candidate-name"
                    class="text-blue-600"></strong>?</p>

            <form id="vote-form" action="{{ route('dashboard.vote') }}" method="POST">
                @csrf
                <input type="hidden" name="kandidat_id" id="kandidat_id_input">
                <input type="hidden" name="pemilihan_id" id="pemilihan_id_input">
                <div class="mt-8 flex justify-center gap-4">
                    <button type="button" id="cancel-vote-btn"
                        class="bg-gray-200 text-gray-800 font-bold py-3 px-8 rounded-lg btn hover:bg-gray-300">Batal</button>
                    <button type="submit" id="confirm-vote-btn"
                        class="gradient-bg text-white font-bold py-3 px-8 rounded-lg btn flex items-center justify-center relative overflow-hidden disabled:opacity-75">
                        <span>Ya, Konfirmasi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('confirmation-modal');
            const candidateCards = document.querySelectorAll('.candidate-card');
            const modalCandidateName = document.getElementById('modal-candidate-name');
            const cancelVoteBtn = document.getElementById('cancel-vote-btn');
            const kandidatIdInput = document.getElementById('kandidat_id_input');
            const pemilihanIdInput = document.getElementById('pemilihan_id_input');
            const voteForm = document.getElementById('vote-form');
            const confirmBtn = document.getElementById('confirm-vote-btn');

            const openModal = (id, name, pemilihan) => {
                kandidatIdInput.value = id;
                pemilihanIdInput.value = pemilihan;
                modalCandidateName.textContent = name;
                modal.classList.add('is-open');
            };

            const closeModal = () => {
                modal.classList.remove('is-open');
            };

            document.querySelectorAll('.candidate-card').forEach(card => {
                const sliderContainer = card.querySelector('.card-slider-container');
                const track = sliderContainer.querySelector('.card-slider-track');
                const slides = Array.from(track.children);
                const nextBtn = sliderContainer.querySelector('.card-slider-btn.next');
                const prevBtn = sliderContainer.querySelector('.card-slider-btn.prev');
                const dots = sliderContainer.querySelectorAll('.card-slider-dot');

                let currentIndex = 0;
                const totalSlides = slides.length;

                if (totalSlides > 1) {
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
                }

                card.addEventListener('click', (e) => {
                    if (!e.target.closest('.card-slider-btn') && !e.target.closest('button')) {
                        openModal(card.dataset.id, card.dataset.name, card.dataset.pemilihan);
                    }
                });
            });

            candidateCards.forEach(card => {
                const selectButton = card.querySelector('button');
                selectButton.addEventListener('click', (e) => {
                    e.preventDefault();
                    e
                        .stopPropagation();
                    openModal(card.dataset.id, card.dataset.name, card.dataset.pemilihan);
                });
            });

            cancelVoteBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', e => {
                if (e.target === modal) {
                    closeModal();
                }
            });

            if (voteForm && confirmBtn) {
                voteForm.addEventListener('submit', () => {
                    confirmBtn.disabled = true;

                    confirmBtn.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Memproses...</span>
                    `;
                });
            }

            const alert = document.getElementById('success-alert');
            const closeAlertBtn = document.getElementById('close-alert-btn');

            const closeAlert = () => {
                if (!alert) return;

                alert.classList.add('alert-fading-out');

                alert.addEventListener('transitionend', () => {
                    alert.style.display = 'none';
                }, {
                    once: true
                });
            };

            if (closeAlertBtn) {
                closeAlertBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    closeAlert();
                });
            }

            if (alert) {
                setTimeout(() => {
                    closeAlert();
                }, 3000);
            }
        });
    </script>
</body>

</html>
