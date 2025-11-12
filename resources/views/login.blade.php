<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | {{ $pengaturan->nama_aplikasi ?? 'E-Voting Sekolah' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        xintegrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --primary-color: #1e40af;
            --secondary-color: #2563eb;
        }

        body {
            font-family: 'Baloo 2', cursive;
            background-color: #f1f5f9;
        }

        .gradient-bg {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -8px rgba(30, 64, 175, 0.4);
        }

        .role-switch-btn {
            transition: all 0.25s ease;
            flex: 1;
            text-align: center;
        }

        .role-switch-btn.active {
            background-color: white;
            color: var(--primary-color) !important;
            box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
        }

        .input-focus:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.2);
            outline: none;
        }
    </style>
</head>

<body class="text-gray-800">

    <div class="min-h-screen flex items-center justify-center p-6">

        <div class="w-full max-w-5xl bg-white rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

            <div
                class="gradient-bg text-white p-10 sm:p-12 flex flex-col justify-center items-center text-center relative overflow-hidden">

                <div class="absolute -top-16 -left-16 w-40 h-40 bg-white/10 rounded-full opacity-50 z-0"></div>
                <div class="absolute -bottom-20 -right-10 w-48 h-48 bg-white/10 rounded-full opacity-50 z-0"></div>

                <div class="relative z-10">
                    <div class="inline-block  " style="margin-top: -30px">
                        <img src="{{ asset('img/logo.png') }}" width="150px" class="  text-white" >
                            
                        </img>
                    </div>
                    <h1 class="text-4xl font-extrabold mb-3">{{ $pengaturan->nama_aplikasi ?? 'E-Voting Sekolah' }}</h1>
                    <p class="text-lg opacity-90 max-w-xs mx-auto">Selamat datang! Silakan masuk untuk memberikan suara
                        Anda secara jujur dan rahasia.</p>
                </div>
            </div>

            <div class="p-10 sm:p-12 bg-white relative">

                <a href="{{ route('index') }}"
                    class="absolute top-6 left-6 flex items-center gap-2 text-gray-500 font-semibold hover:text-blue-600 transition group">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5 transition-transform group-hover:-translate-x-1" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                    Beranda
                </a>

                <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center mt-12 md:mt-0">Login Akun</h2>

                <form id="login-form" action="{{ route('login.post') }}" method="POST">
                    @csrf

                    @if (session('success'))
                        <div
                            class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 text-sm">
                            <p class="font-bold mb-1">Oops! Terjadi kesalahan:</p>
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="bg-gray-100 p-1.5 rounded-xl flex gap-1.5 mb-6">
                        <button type="button" id="btn-regular"
                            class="role-switch-btn px-6 py-2.5 rounded-lg font-semibold text-gray-600 active">
                            Regular
                        </button>
                        <button type="button" id="btn-mandiri"
                            class="role-switch-btn px-6 py-2.5 rounded-lg font-semibold text-gray-600">
                            Mandiri
                        </button>
                    </div>

                    <input type="hidden" name="tipe" id="tipe" value="regular">

                    <div classs="space-y-6">
                        <div id="nis-wrapper" class="hidden">
                            <label for="nis" class="block text-gray-700 font-semibold mb-2">
                                NIS (Nomor Induk Siswa)
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                    <i class="fa-solid fa-id-card"></i>
                                </span>
                                <input type="text" id="nis" name="nis" placeholder="Masukkan NIS Anda"
                                    class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg input-focus">
                            </div>
                        </div>

                        <div id="password-wrapper">
                            <label for="password" class="block text-gray-700 font-semibold mb-2">
                                Password (Untuk Siswa Regular)
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" id="password" name="password"
                                    placeholder="Masukkan password Anda"
                                    class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg input-focus"
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <button type="submit" id="login-btn"
                            class="w-full btn-primary text-white font-bold py-3.5 px-4 rounded-lg text-lg flex items-center justify-center">
                            Login
                        </button>
                    </div>
                </form>

                <p class="text-center text-gray-500 text-sm mt-10">
                    &copy; {{ date('Y') }} {{ $pengaturan->nama_aplikasi ?? 'E-Voting Sekolah' }}. All rights
                    reserved.
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btnRegular = document.getElementById('btn-regular');
            const btnMandiri = document.getElementById('btn-mandiri');
            const tipeInput = document.getElementById('tipe');
            const nisWrapper = document.getElementById('nis-wrapper');
            const passwordWrapper = document.getElementById('password-wrapper');
            const passwordInput = document.getElementById('password');
            const nisInput = document.getElementById('nis');
            const form = document.getElementById('login-form');
            const btn = document.getElementById('login-btn');

            btnRegular.addEventListener('click', () => {
                tipeInput.value = 'regular';
                btnRegular.classList.add('active');
                btnMandiri.classList.remove('active');
                nisWrapper.classList.add('hidden');
                passwordWrapper.classList.remove('hidden');
                nisInput.required = false;
                passwordInput.required = true;
            });

            btnMandiri.addEventListener('click', () => {
                tipeInput.value = 'mandiri';
                btnMandiri.classList.add('active');
                btnRegular.classList.remove('active');
                nisWrapper.classList.remove('hidden');
                passwordWrapper.classList.add('hidden');
                passwordInput.required = false;
                nisInput.required = true;
            });

            if (form && btn) {
                form.addEventListener('submit', () => {
                    btn.disabled = true;
                    btn.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memproses...
                    `;
                });
            }
        });
    </script>
</body>

</html>
