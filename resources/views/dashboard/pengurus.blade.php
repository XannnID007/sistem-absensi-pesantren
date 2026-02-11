@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Pengurus')

@section('content')

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <!-- Total Santri -->
        <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase mb-1">Total Santri</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalSantri }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Pengajar -->
        <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase mb-1">Total Pengajar</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalPengajar }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Kelas -->
        <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase mb-1">Total Kelas</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalKelas }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-door-open text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Mata Pelajaran -->
        <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase mb-1">Mata Pelajaran</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalMapel }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-book text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Absensi Hari Ini -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Statistik Kehadiran Hari Ini -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
            <h3 class="text-base font-semibold text-gray-800 mb-4">
                <i class="fas fa-chart-pie text-blue-600 mr-2"></i>
                Statistik Kehadiran Hari Ini
            </h3>

            @if ($totalAbsensiHariIni > 0)
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Hadir</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">{{ $absensiHariIni['Hadir'] ?? 0 }}</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-file-alt text-yellow-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Izin</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">{{ $absensiHariIni['Izin'] ?? 0 }}</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-medkit text-blue-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Sakit</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">{{ $absensiHariIni['Sakit'] ?? 0 }}</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-times-circle text-red-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Alpha</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">{{ $absensiHariIni['Alpha'] ?? 0 }}</span>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-600">Total Absensi</span>
                        <span class="text-lg font-bold text-blue-600">{{ $totalAbsensiHariIni }}</span>
                    </div>
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-calendar-times text-gray-300 text-4xl mb-3"></i>
                    <p class="text-sm text-gray-500">Belum ada data absensi hari ini</p>
                </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
            <h3 class="text-base font-semibold text-gray-800 mb-4">
                <i class="fas fa-bolt text-orange-600 mr-2"></i>
                Quick Actions
            </h3>

            <div class="space-y-3">
                <a href="{{ route('absensi.index') }}"
                    class="block p-4 border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-300 transition">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-clipboard-check text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Input Absensi</p>
                            <p class="text-xs text-gray-500">Catat kehadiran santri</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('absensi.laporan') }}"
                    class="block p-4 border border-gray-200 rounded-lg hover:bg-green-50 hover:border-green-300 transition">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-file-alt text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Laporan Absensi</p>
                            <p class="text-xs text-gray-500">Lihat dan cetak laporan</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('santri.index') }}"
                    class="block p-4 border border-gray-200 rounded-lg hover:bg-purple-50 hover:border-purple-300 transition">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-users text-purple-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Kelola Santri</p>
                            <p class="text-xs text-gray-500">Tambah/edit data santri</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

    </div>

@endsection
