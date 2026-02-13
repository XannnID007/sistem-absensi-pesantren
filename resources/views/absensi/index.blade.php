@extends('layouts.app')

@section('title', 'Daftar Jadwal Absensi')
@section('page-title', 'Pilih Jadwal Pelajaran')

@section('content')

    {{-- Header Info --}}
    <div
        class="mb-6 flex flex-col md:flex-row justify-between items-center bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
        <div class="flex items-center mb-4 md:mb-0">
            <div class="p-3 bg-green-100 text-green-600 rounded-lg mr-4">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <div>
                <h3 class="text-gray-800 font-bold text-lg">Jadwal Aktif</h3>
                <p class="text-sm text-gray-500">Pilih kelas untuk mulai mencatat kehadiran santri.</p>
            </div>
        </div>
        <div>
            <span
                class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-gradient-to-r from-green-100 to-green-50 text-green-800 border border-green-100">
                <i class="fas fa-calendar-day mr-2"></i> Hari ini: {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
            </span>
        </div>
    </div>

    {{-- Grid Jadwal --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($jadwal as $item)
            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col h-full overflow-hidden group">

                {{-- Indikator Hari Ini --}}
                <div
                    class="h-1.5 w-full {{ $item->hari == \Carbon\Carbon::now()->isoFormat('dddd') ? 'bg-gradient-to-r from-green-500 to-yellow-400' : 'bg-gray-200' }}">
                </div>

                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div
                            class="p-3 rounded-xl bg-green-50 text-green-600 group-hover:bg-green-600 group-hover:text-white transition-colors duration-300 shadow-sm">
                            <i class="fas fa-book-open text-xl"></i>
                        </div>
                        <span
                            class="px-3 py-1 text-xs font-bold rounded-full {{ $item->hari == \Carbon\Carbon::now()->isoFormat('dddd') ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $item->hari }}
                        </span>
                    </div>

                    {{-- Nama Pelajaran --}}
                    <h3 class="text-lg font-bold text-gray-800 mb-1 line-clamp-2 leading-tight"
                        title="{{ $item->mataPelajaran->nama_mapel ?? '-' }}">
                        {{ $item->mataPelajaran->nama_mapel ?? 'Mata Pelajaran Hapus' }}
                    </h3>

                    {{-- Nama Kelas --}}
                    <p class="text-sm text-gray-500 mb-4 flex items-center">
                        <i class="fas fa-layer-group mr-2 text-green-400"></i>
                        Kelas {{ $item->kelas->nama_kelas ?? '-' }}
                    </p>

                    {{-- Divider --}}
                    <div class="border-t border-gray-100 my-4"></div>

                    {{-- Detail Waktu & Pengajar --}}
                    <div class="space-y-3 text-sm text-gray-600 mb-4">
                        <div class="flex items-center">
                            <div class="w-6 flex justify-center mr-2 text-yellow-500">
                                <i class="far fa-clock"></i>
                            </div>
                            <span class="font-medium">{{ substr($item->jam_mulai, 0, 5) }} -
                                {{ substr($item->jam_selesai, 0, 5) }} WIB</span>
                        </div>

                        @if (auth()->user()->role === 'pengurus')
                            <div class="flex items-center">
                                <div class="w-6 flex justify-center mr-2 text-green-500">
                                    <i class="far fa-user"></i>
                                </div>
                                <span class="truncate">{{ $item->pengajar->nama ?? 'Belum ditentukan' }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Footer: Tombol Aksi --}}
                <div class="p-4 bg-gray-50/50 border-t border-gray-100 mt-auto">
                    <a href="{{ route('absensi.input', $item->jadwal_id) }}"
                        class="block w-full py-2.5 px-4 bg-white border border-green-500 text-green-600 text-center rounded-xl hover:bg-gradient-to-r hover:from-green-600 hover:to-green-500 hover:text-white transition-all font-semibold text-sm shadow-sm hover:shadow-md">
                        <i class="fas fa-edit mr-2"></i> Input Absensi
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3">
                <div
                    class="flex flex-col items-center justify-center py-16 bg-white rounded-xl border-2 border-dashed border-gray-200 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4 text-gray-400">
                        <i class="fas fa-calendar-times text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Tidak ada jadwal ditemukan</h3>
                    <p class="text-sm text-gray-500 mt-1 max-w-sm">
                        @if (auth()->user()->role === 'pengurus')
                            Belum ada jadwal pelajaran yang aktif. Silakan tambahkan jadwal di menu Jadwal.
                        @else
                            Anda tidak memiliki jadwal mengajar aktif saat ini. Hubungi pengurus jika ini kesalahan.
                        @endif
                    </p>
                </div>
            </div>
        @endforelse
    </div>

@endsection
