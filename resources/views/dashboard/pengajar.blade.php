@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Pengajar')

@section('content')

    <div
        class="bg-gradient-to-r from-green-700 to-yellow-500 rounded-2xl shadow-lg p-6 mb-6 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-10 -mt-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>

        <div class="flex items-center justify-between relative z-10">
            <div>
                <h3 class="text-2xl font-bold mb-2">Selamat Datang, {{ auth()->user()->nama }}! 👋</h3>
                <p class="text-green-50">Semoga hari ini penuh keberkahan dalam mengajar.</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-mosque text-6xl text-white/20"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">

        <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-6 border border-gray-100 group">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-sm">
                    <i class="fas fa-calendar-alt text-white text-2xl"></i>
                </div>
                <span class="text-xs font-semibold px-2 py-1 bg-yellow-50 text-yellow-700 rounded-lg">Minggu Ini</span>
            </div>
            <div>
                <p class="text-3xl font-bold text-gray-900 mb-1">{{ $totalJadwal }}</p>
                <p class="text-sm text-gray-500 font-medium">Jadwal Mengajar</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-6 border border-gray-100 group">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-sm">
                    <i class="fas fa-door-open text-white text-2xl"></i>
                </div>
                <span class="text-xs font-semibold px-2 py-1 bg-green-50 text-green-700 rounded-lg">Total</span>
            </div>
            <div>
                <p class="text-3xl font-bold text-gray-900 mb-1">{{ $kelasYangDiampu }}</p>
                <p class="text-sm text-gray-500 font-medium">Kelas Diampu</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-6 border border-gray-100 group">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-sm">
                    <i class="fas fa-clipboard-check text-white text-2xl"></i>
                </div>
                <span class="text-xs font-semibold px-2 py-1 bg-teal-50 text-teal-700 rounded-lg">Hari Ini</span>
            </div>
            <div>
                <p class="text-3xl font-bold text-gray-900 mb-1">{{ $totalAbsensiHariIni }}</p>
                <p class="text-sm text-gray-500 font-medium">Santri Diabsen</p>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Statistik Kehadiran</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
            </div>

            @if ($totalAbsensiHariIni > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 border border-green-200">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            <span class="text-2xl font-bold text-green-700">{{ $absensiHariIni['Hadir'] ?? 0 }}</span>
                        </div>
                        <p class="text-sm font-semibold text-green-700">Hadir</p>
                    </div>

                    <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl p-4 border border-yellow-200">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-file-alt text-yellow-600 text-xl"></i>
                            <span class="text-2xl font-bold text-yellow-700">{{ $absensiHariIni['Izin'] ?? 0 }}</span>
                        </div>
                        <p class="text-sm font-semibold text-yellow-700">Izin</p>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-medkit text-blue-600 text-xl"></i>
                            <span class="text-2xl font-bold text-blue-700">{{ $absensiHariIni['Sakit'] ?? 0 }}</span>
                        </div>
                        <p class="text-sm font-semibold text-blue-700">Sakit</p>
                    </div>

                    <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-4 border border-red-200">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-times-circle text-red-600 text-xl"></i>
                            <span class="text-2xl font-bold text-red-700">{{ $absensiHariIni['Alpha'] ?? 0 }}</span>
                        </div>
                        <p class="text-sm font-semibold text-red-700">Alpha</p>
                    </div>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-leaf text-green-400 text-3xl"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Absensi</h4>
                    <p class="text-sm text-gray-500 mb-4">Mari mulai hari dengan mencatat kehadiran santri.</p>
                    <a href="{{ route('absensi.index') }}"
                        class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-green-600 to-yellow-500 hover:from-green-700 hover:to-yellow-600 text-white text-sm font-medium rounded-lg transition-all shadow-md">
                        <i class="fas fa-plus-circle mr-2"></i> Input Absensi
                    </a>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-5">Menu Cepat</h3>

            <div class="space-y-4">
                <a href="{{ route('absensi.index') }}"
                    class="flex items-center p-4 bg-gradient-to-r from-green-50 to-green-100 hover:from-green-100 hover:to-green-200 rounded-xl border border-green-200 transition-all group shadow-sm">
                    <div
                        class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform shadow-md">
                        <i class="fas fa-clipboard-check text-white text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-900">Input Absensi</p>
                        <p class="text-xs text-gray-600">Catat kehadiran</p>
                    </div>
                    <i class="fas fa-chevron-right text-green-600"></i>
                </a>

                <a href="{{ route('absensi.laporan') }}"
                    class="flex items-center p-4 bg-gradient-to-r from-yellow-50 to-yellow-100 hover:from-yellow-100 hover:to-yellow-200 rounded-xl border border-yellow-200 transition-all group shadow-sm">
                    <div
                        class="w-12 h-12 bg-yellow-500 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform shadow-md">
                        <i class="fas fa-file-alt text-white text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-900">Laporan</p>
                        <p class="text-xs text-gray-600">Cetak data</p>
                    </div>
                    <i class="fas fa-chevron-right text-yellow-600"></i>
                </a>

                <a href="{{ route('jadwal.index') }}"
                    class="flex items-center p-4 bg-gradient-to-r from-teal-50 to-teal-100 hover:from-teal-100 hover:to-teal-200 rounded-xl border border-teal-200 transition-all group shadow-sm">
                    <div
                        class="w-12 h-12 bg-teal-600 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform shadow-md">
                        <i class="fas fa-calendar-alt text-white text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-900">Jadwal Saya</p>
                        <p class="text-xs text-gray-600">Cek waktu mengajar</p>
                    </div>
                    <i class="fas fa-chevron-right text-teal-600"></i>
                </a>
            </div>
        </div>

    </div>
@endsection
