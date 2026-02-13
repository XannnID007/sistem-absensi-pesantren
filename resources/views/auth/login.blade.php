<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Absensi
        {{ isset($pengaturan) ? $pengaturan->nama_pesantren : 'Pesantren Ruuhul Qur\'an Mumtaz' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }

        /* Konfigurasi Background Gambar */
        .bg-image {
            /* Ganti URL di bawah ini dengan {{ asset('path/to/image.jpg') }} jika menggunakan file lokal */
            background-image: url('{{ asset('img/bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-effect {
            /* Efek kaca yang lebih solid agar kontras dengan gambar background */
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>

<body class="bg-image min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <div class="absolute inset-0 bg-green-900/60 z-0"></div>

    <div class="w-full max-w-md relative z-10 animate-fadeIn">

        <div class="glass-effect rounded-3xl shadow-2xl p-8 border border-white/30">

            <div class="text-center mb-8">
                @if (isset($pengaturan) && $pengaturan->logo)
                    <img src="{{ asset('storage/logo/' . $pengaturan->logo) }}" alt="Logo"
                        class="w-24 h-24 object-contain mx-auto mb-4 drop-shadow-md">
                @else
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-green-600 to-yellow-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg transform rotate-3 hover:rotate-0 transition-all duration-300">
                        <i class="fas fa-mosque text-white text-3xl"></i>
                    </div>
                @endif

                <h1 class="text-2xl font-bold text-gray-900 mb-1">Sistem Absensi</h1>
                <p class="text-sm text-green-700 font-semibold uppercase tracking-wide">
                    {{ isset($pengaturan) ? $pengaturan->nama_pesantren : 'Pesantren Ruuhul Qur\'an Mumtaz' }}
                </p>

                @if (isset($pengaturan))
                    <div class="mt-3 inline-block px-3 py-1 bg-green-100 rounded-full border border-green-200">
                        <p class="text-xs text-green-800 font-medium">
                            T.A {{ $pengaturan->tahun_ajaran }} • Semester {{ $pengaturan->semester }}
                        </p>
                    </div>
                @endif
            </div>

            @if ($errors->any())
                <div
                    class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg shadow-sm animate-fadeIn">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle text-lg mr-3 mt-0.5"></i>
                        <div>
                            <p class="font-semibold text-sm">Login Gagal</p>
                            <p class="text-sm mt-1">{{ $errors->first() }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 ml-1">Username</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i
                                class="fas fa-user text-gray-400 group-focus-within:text-green-600 transition-colors"></i>
                        </div>
                        <input type="text" name="username" value="{{ old('username') }}"
                            class="w-full pl-12 pr-4 py-3 bg-white border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all shadow-sm"
                            placeholder="Masukkan username" required autofocus>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 ml-1">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i
                                class="fas fa-lock text-gray-400 group-focus-within:text-green-600 transition-colors"></i>
                        </div>
                        <input type="password" name="password" id="password"
                            class="w-full pl-12 pr-12 py-3 bg-white border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all shadow-sm"
                            placeholder="Masukkan password" required>
                        <button type="button" onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-green-600 cursor-pointer transition-colors">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-green-600 to-yellow-600 hover:from-green-700 hover:to-yellow-700 text-white font-bold py-3.5 rounded-xl transition-all transform hover:scale-[1.02] shadow-lg hover:shadow-green-500/30 mt-2">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Masuk ke Sistem
                </button>

            </form>

            <div class="mt-8 pt-6 border-t border-gray-200/60 text-center">
                <p class="text-xs text-gray-500 font-medium">
                    &copy; 2025 {{ isset($pengaturan) ? $pengaturan->nama_pesantren : 'Pesantren RQM' }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Sistem Informasi Manajemen Absensi
                </p>
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>

</body>

</html>
