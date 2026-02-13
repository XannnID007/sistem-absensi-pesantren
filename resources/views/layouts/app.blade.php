<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Absensi') - {{ $pengaturan->nama_pesantren ?? 'Pesantren Ruuhul Qur\'an Mumtaz' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }

        .sidebar {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                height: 100%;
                z-index: 50;
            }

            .sidebar.open {
                transform: translateX(0);
            }
        }

        /* Dropdown Animation */
        .dropdown-menu {
            opacity: 0;
            transform: translateY(-10px);
            pointer-events: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .dropdown-menu.show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        /* Modal Animation */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(2px);
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.2s ease;
        }

        .modal-content {
            animation: slideUp 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px) scale(0.95);
                opacity: 0;
            }

            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        /* Hover effects */
        .nav-item {
            transition: all 0.2s ease;
        }

        .nav-item:hover {
            transform: translateX(4px);
        }

        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 via-gray-50 to-green-50/30">

    <div class="flex h-screen overflow-hidden">

        <div id="sidebarBackdrop" onclick="toggleSidebar()"
            class="fixed inset-0 bg-black/50 z-40 hidden md:hidden glass-effect"></div>

        <aside id="sidebar" class="sidebar w-64 bg-white shadow-xl flex flex-col md:relative fixed h-full z-50">

            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    @if (isset($pengaturan) && $pengaturan->logo)
                        <img src="{{ asset('storage/logo/' . $pengaturan->logo) }}" alt="Logo"
                            class="w-10 h-10 object-contain">
                    @else
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-green-600 to-yellow-500 rounded-lg flex items-center justify-center shadow-sm">
                            <i class="fas fa-mosque text-white text-lg"></i>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <h1 class="text-base font-bold text-gray-900 truncate">
                            {{ isset($pengaturan) ? Str::limit($pengaturan->nama_pesantren, 15) : 'Pesantren RQM' }}
                        </h1>
                        <p class="text-xs text-green-600 font-medium">Sistem Absensi</p>
                    </div>
                </div>
                <button onclick="toggleSidebar()" class="md:hidden text-gray-500 hover:text-red-500">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <nav class="flex-1 p-3 overflow-y-auto custom-scrollbar">
                <ul class="space-y-1">

                    <li>
                        <a href="{{ route('dashboard') }}"
                            class="nav-item flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-sm' : 'text-gray-700 hover:bg-green-50' }}">
                            <i
                                class="fas fa-home w-5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-green-500' }}"></i>
                            <span class="ml-3 font-medium">Dashboard</span>
                        </a>
                    </li>

                    @if (auth()->user()->role === 'pengurus')
                        <li class="mt-6">
                            <p class="px-3 pb-2 text-xs font-semibold text-green-600 uppercase tracking-wider">Master
                                Data</p>
                        </li>

                        <li>
                            <a href="{{ route('santri.index') }}"
                                class="nav-item flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('santri.*') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-sm' : 'text-gray-700 hover:bg-green-50' }}">
                                <i
                                    class="fas fa-users w-5 {{ request()->routeIs('santri.*') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 font-medium">Data Santri</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('users.index') }}"
                                class="nav-item flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('users.*') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-sm' : 'text-gray-700 hover:bg-green-50' }}">
                                <i
                                    class="fas fa-user-tie w-5 {{ request()->routeIs('users.*') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 font-medium">Ustadz/Ustadzah</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('kelas.index') }}"
                                class="nav-item flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('kelas.*') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-sm' : 'text-gray-700 hover:bg-green-50' }}">
                                <i
                                    class="fas fa-door-open w-5 {{ request()->routeIs('kelas.*') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 font-medium">Data Kelas</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('mata-pelajaran.index') }}"
                                class="nav-item flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('mata-pelajaran.*') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-sm' : 'text-gray-700 hover:bg-green-50' }}">
                                <i
                                    class="fas fa-book w-5 {{ request()->routeIs('mata-pelajaran.*') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 font-medium">Mata Pelajaran</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('jadwal.index') }}"
                                class="nav-item flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('jadwal.*') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-sm' : 'text-gray-700 hover:bg-green-50' }}">
                                <i
                                    class="fas fa-calendar-alt w-5 {{ request()->routeIs('jadwal.*') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 font-medium">Jadwal Pelajaran</span>
                            </a>
                        </li>
                    @endif

                    <li class="mt-6">
                        <p class="px-3 pb-2 text-xs font-semibold text-green-600 uppercase tracking-wider">Absensi</p>
                    </li>

                    @if (auth()->user()->role === 'pengajar')
                        <li>
                            <a href="{{ route('absensi.index') }}"
                                class="nav-item flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('absensi.index') || request()->routeIs('absensi.input') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-sm' : 'text-gray-700 hover:bg-green-50' }}">
                                <i
                                    class="fas fa-clipboard-check w-5 {{ request()->routeIs('absensi.index') || request()->routeIs('absensi.input') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 font-medium">Input Absensi</span>
                            </a>
                        </li>
                    @endif

                    <li>
                        <a href="{{ route('absensi.laporan') }}"
                            class="nav-item flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('absensi.laporan') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-sm' : 'text-gray-700 hover:bg-green-50' }}">
                            <i
                                class="fas fa-file-alt w-5 {{ request()->routeIs('absensi.laporan') ? 'text-white' : 'text-gray-400' }}"></i>
                            <span class="ml-3 font-medium">Laporan Absensi</span>
                        </a>
                    </li>

                    @if (auth()->user()->role === 'pengajar')
                        <li>
                            <a href="{{ route('jadwal.index') }}"
                                class="nav-item flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('jadwal.*') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-sm' : 'text-gray-700 hover:bg-green-50' }}">
                                <i
                                    class="fas fa-calendar-check w-5 {{ request()->routeIs('jadwal.*') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 font-medium">Jadwal Saya</span>
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()->role === 'pengurus')
                        <li class="mt-6">
                            <p class="px-3 pb-2 text-xs font-semibold text-green-600 uppercase tracking-wider">Sistem
                            </p>
                        </li>

                        <li>
                            <a href="{{ route('pengaturan.index') }}"
                                class="nav-item flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('pengaturan.*') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-sm' : 'text-gray-700 hover:bg-green-50' }}">
                                <i
                                    class="fas fa-cog w-5 {{ request()->routeIs('pengaturan.*') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 font-medium">Pengaturan</span>
                            </a>
                        </li>
                    @endif

                </ul>
            </nav>

            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                <div class="text-center">
                    <p class="text-xs text-gray-500">&copy; 2025
                        {{ isset($pengaturan) ? $pengaturan->nama_pesantren : 'Pesantren RQM' }}</p>
                </div>
            </div>

        </aside>

        <main class="flex-1 overflow-y-auto flex flex-col relative w-full">

            <header class="bg-white shadow-sm sticky top-0 z-40">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">

                        <div class="flex items-center">
                            <button onclick="toggleSidebar()"
                                class="mr-4 md:hidden text-gray-500 hover:text-green-600 focus:outline-none">
                                <i class="fas fa-bars text-xl"></i>
                            </button>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h2>
                                <p class="text-sm text-gray-500 mt-0.5 hidden sm:block">
                                    <i class="far fa-calendar mr-1.5 text-green-500"></i>
                                    {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="relative">
                            <button onclick="toggleDropdown()"
                                class="flex items-center space-x-3 px-2 py-1.5 sm:px-4 sm:py-2 rounded-lg hover:bg-green-50 transition-colors group">
                                <div class="text-right hidden sm:block">
                                    <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->nama }}</p>
                                    <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
                                </div>
                                <div class="relative">
                                    @if (auth()->user()->foto)
                                        <img src="{{ asset('storage/users/' . auth()->user()->foto) }}"
                                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-full object-cover border-2 border-green-100">
                                    @else
                                        <div
                                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-gradient-to-br from-green-500 to-yellow-400 flex items-center justify-center border-2 border-green-100">
                                            <span
                                                class="text-white font-semibold text-sm">{{ substr(auth()->user()->nama, 0, 1) }}</span>
                                        </div>
                                    @endif
                                </div>
                                <i
                                    class="fas fa-chevron-down text-gray-400 text-xs group-hover:text-green-600 transition-colors"></i>
                            </button>

                            <div id="userDropdown"
                                class="dropdown-menu absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                                <div class="p-4 border-b border-gray-100 bg-gradient-to-br from-green-50 to-yellow-50">
                                    <p class="font-semibold text-gray-900 text-sm truncate">{{ auth()->user()->nama }}
                                    </p>
                                    <p class="text-xs text-gray-600 mt-0.5 truncate">{{ auth()->user()->email }}</p>
                                    <span
                                        class="inline-block mt-2 px-2 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-md capitalize">
                                        {{ auth()->user()->role }}
                                    </span>
                                </div>
                                <div class="py-2">
                                    <button onclick="showLogoutModal()"
                                        class="w-full flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                        <i class="fas fa-sign-out-alt w-5"></i>
                                        <span class="ml-3 font-medium">Logout</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </header>

            <div class="p-4 sm:p-6 flex-1">
                @if (session('success'))
                    <div
                        class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded-r-lg shadow-sm flex items-start animate-slideIn">
                        <i class="fas fa-check-circle text-lg mr-3 mt-0.5"></i>
                        <div>
                            <p class="font-medium">Berhasil!</p>
                            <p class="text-sm mt-1">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-r-lg shadow-sm flex items-start animate-slideIn">
                        <i class="fas fa-exclamation-circle text-lg mr-3 mt-0.5"></i>
                        <div>
                            <p class="font-medium">Error!</p>
                            <p class="text-sm mt-1">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-r-lg shadow-sm animate-slideIn">
                        <p class="font-medium flex items-center mb-2"><i class="fas fa-exclamation-circle mr-2"></i>
                            Terdapat kesalahan:</p>
                        <ul class="list-disc list-inside text-sm space-y-1 ml-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>

        </main>
    </div>

    <div id="logoutModal" class="modal">
        <div class="modal-content bg-white rounded-2xl shadow-2xl p-6 max-w-sm mx-4 w-full">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-sign-out-alt text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Logout</h3>
                <p class="text-gray-600 mb-6">Apakah Anda yakin ingin keluar dari sistem?</p>
                <div class="flex space-x-3">
                    <button onclick="closeLogoutModal()"
                        class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">Batal</button>
                    <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit"
                            class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">Ya,
                            Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle Sidebar Mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('open');
            if (sidebar.classList.contains('open')) {
                backdrop.classList.remove('hidden');
            } else {
                backdrop.classList.add('hidden');
            }
        }

        // Dropdown Logic
        function toggleDropdown() {
            document.getElementById('userDropdown').classList.toggle('show');
        }

        // Close Dropdown on Outside Click
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const button = event.target.closest('button');
            if (!button || !button.onclick || button.onclick.toString().indexOf('toggleDropdown') === -1) {
                if (dropdown && dropdown.classList.contains('show')) {
                    dropdown.classList.remove('show');
                }
            }
        });

        // Modal Logic
        function showLogoutModal() {
            document.getElementById('logoutModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.remove('show');
            document.body.style.overflow = 'auto';
        }

        // Close Modal on Outside Click
        document.getElementById('logoutModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLogoutModal();
            }
        });

        // Close Modal on Escape Key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLogoutModal();
            }
        });

        // Auto Hide Alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.animate-slideIn');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
    @yield('scripts')
</body>

</html>
