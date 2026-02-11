<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Absensi') - Pesantren Ruuhul Qur\'an Mumtaz</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }
        .sidebar {
            transition: transform 0.3s ease;
        }
        @media (max-width: 768px) {
            .sidebar.hidden {
                transform: translateX(-100%);
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="sidebar w-64 bg-white border-r border-gray-200 flex flex-col">
            
            <!-- Logo -->
            <div class="p-4 border-b border-gray-200">
                <h1 class="text-lg font-bold text-gray-800">Pesantren RQM</h1>
                <p class="text-xs text-gray-500">Sistem Absensi</p>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 p-4 overflow-y-auto">
                <ul class="space-y-1">
                    
                    <!-- Dashboard -->
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-home w-5"></i>
                            <span class="ml-3">Dashboard</span>
                        </a>
                    </li>
                    
                    @if(auth()->user()->role === 'pengurus')
                    <!-- Master Data -->
                    <li class="mt-4">
                        <p class="px-3 text-xs font-semibold text-gray-400 uppercase">Master Data</p>
                    </li>
                    
                    <li>
                        <a href="{{ route('santri.index') }}" class="flex items-center px-3 py-2 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('santri.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-users w-5"></i>
                            <span class="ml-3">Data Santri</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('users.index') }}" class="flex items-center px-3 py-2 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('users.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-user-tie w-5"></i>
                            <span class="ml-3">Data Ustadz/Ustadzah</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('kelas.index') }}" class="flex items-center px-3 py-2 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('kelas.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-door-open w-5"></i>
                            <span class="ml-3">Data Kelas</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('mata-pelajaran.index') }}" class="flex items-center px-3 py-2 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('mata-pelajaran.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-book w-5"></i>
                            <span class="ml-3">Mata Pelajaran</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('jadwal.index') }}" class="flex items-center px-3 py-2 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('jadwal.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-calendar-alt w-5"></i>
                            <span class="ml-3">Jadwal</span>
                        </a>
                    </li>
                    @endif
                    
                    <!-- Absensi -->
                    <li class="mt-4">
                        <p class="px-3 text-xs font-semibold text-gray-400 uppercase">Absensi</p>
                    </li>
                    
                    <li>
                        <a href="{{ route('absensi.index') }}" class="flex items-center px-3 py-2 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('absensi.index') || request()->routeIs('absensi.input') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-clipboard-check w-5"></i>
                            <span class="ml-3">Input Absensi</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('absensi.laporan') }}" class="flex items-center px-3 py-2 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('absensi.laporan') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-file-alt w-5"></i>
                            <span class="ml-3">Laporan Absensi</span>
                        </a>
                    </li>
                    
                    @if(auth()->user()->role === 'pengurus')
                    <!-- Pengaturan -->
                    <li class="mt-4">
                        <p class="px-3 text-xs font-semibold text-gray-400 uppercase">Sistem</p>
                    </li>
                    
                    <li>
                        <a href="{{ route('pengaturan.index') }}" class="flex items-center px-3 py-2 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('pengaturan.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-cog w-5"></i>
                            <span class="ml-3">Pengaturan</span>
                        </a>
                    </li>
                    @endif
                    
                </ul>
            </nav>
            
            <!-- User Info -->
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center">
                    <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-user text-blue-600 text-sm"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-gray-800">{{ auth()->user()->nama }}</p>
                        <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-gray-400 hover:text-red-600">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
            
        </aside>
        
        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            
            <!-- Header -->
            <header class="bg-white border-b border-gray-200 p-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    <div class="text-sm text-gray-500">
                        <i class="fas fa-calendar mr-1"></i>
                        {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
                    </div>
                </div>
            </header>
            
            <!-- Content -->
            <div class="p-6">
                
                <!-- Alert Messages -->
                @if(session('success'))
                <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
                @endif
                
                @if(session('error'))
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
                @endif
                
                @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                @yield('content')
            </div>
            
        </main>
        
    </div>
    
    @yield('scripts')
</body>
</html>