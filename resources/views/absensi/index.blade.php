@extends('layouts.app')

@section('title', 'Daftar Jadwal Absensi')
@section('page-title', 'Pilih Jadwal Pelajaran')

@section('content')

    {{-- Pencarian / Filter Sederhana (Opsional - Visual saja) --}}
    <div
        class="mb-6 flex flex-col md:flex-row justify-between items-center bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
        <div class="mb-4 md:mb-0">
            <h3 class="text-gray-700 font-medium">Jadwal Aktif</h3>
            <p class="text-xs text-gray-500">Silakan pilih kelas untuk melakukan input absensi.</p>
        </div>
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                <i class="fas fa-calendar-day mr-2"></i> Hari ini: {{ \Carbon\Carbon::now()->isoFormat('dddd') }}
            </span>
        </div>
    </div>

    {{-- Grid Jadwal --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($jadwal as $item)
            <div
                class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition duration-300 flex flex-col h-full overflow-hidden group">

                {{-- Header Card: Warna Indikator --}}
                <div
                    class="h-2 w-full {{ $item->hari == \Carbon\Carbon::now()->isoFormat('dddd') ? 'bg-blue-500' : 'bg-gray-300' }}">
                </div>

                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div
                            class="p-3 rounded-lg bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <i class="fas fa-book text-xl"></i>
                        </div>
                        <span
                            class="px-2 py-1 text-xs font-semibold rounded-md {{ $item->hari == \Carbon\Carbon::now()->isoFormat('dddd') ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $item->hari }}
                        </span>
                    </div>

                    {{-- Nama Pelajaran --}}
                    <h3 class="text-lg font-bold text-gray-800 mb-1 line-clamp-1"
                        title="{{ $item->mataPelajaran->nama_pelajaran ?? '-' }}">
                        {{ $item->mataPelajaran->nama_pelajaran ?? 'Mata Pelajaran Hapus' }}
                    </h3>

                    {{-- Nama Kelas --}}
                    <p class="text-sm text-gray-500 mb-4 flex items-center">
                        <i class="fas fa-door-open mr-2 text-gray-400"></i>
                        Kelas: {{ $item->kelas->nama_kelas ?? '-' }}
                    </p>

                    {{-- Divider --}}
                    <div class="border-t border-gray-100 my-3"></div>

                    {{-- Detail Waktu & Pengajar --}}
                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="flex items-center">
                            <i class="far fa-clock w-6 text-center mr-2 text-gray-400"></i>
                            <span>{{ $item->jam_mulai }} - {{ $item->jam_selesai }} WIB</span>
                        </div>

                        {{-- Tampilkan Pengajar jika user adalah Pengurus (Admin) --}}
                        @if (auth()->user()->role === 'pengurus')
                            <div class="flex items-center">
                                <i class="far fa-user w-6 text-center mr-2 text-gray-400"></i>
                                <span class="truncate">{{ $item->pengajar->nama ?? 'Belum ditentukan' }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Footer: Tombol Aksi --}}
                <div class="p-4 bg-gray-50 border-t border-gray-100 mt-auto">
                    <a href="{{ route('absensi.input', $item->jadwal_id) }}"
                        class="block w-full py-2 px-4 bg-white border border-blue-600 text-blue-600 text-center rounded-lg hover:bg-blue-600 hover:text-white transition font-medium text-sm">
                        <i class="fas fa-edit mr-2"></i> Input Absensi
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3">
                <div
                    class="flex flex-col items-center justify-center py-12 bg-white rounded-lg border border-dashed border-gray-300 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4 text-gray-400">
                        <i class="fas fa-calendar-times text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Tidak ada jadwal ditemukan</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        @if (auth()->user()->role === 'pengurus')
                            Belum ada jadwal pelajaran yang aktif di sistem.
                        @else
                            Anda tidak memiliki jadwal mengajar yang aktif saat ini.
                        @endif
                    </p>
                </div>
            </div>
        @endforelse
    </div>

@endsection
