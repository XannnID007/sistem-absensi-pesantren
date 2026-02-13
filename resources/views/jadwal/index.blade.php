@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')
@section('page-title', 'Jadwal Pelajaran')

@section('content')

    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <p class="text-sm text-gray-600">Kelola jadwal pelajaran mingguan.</p>
        </div>
        @if (auth()->user()->role === 'pengurus')
            <a href="{{ route('jadwal.create') }}"
                class="px-5 py-2.5 bg-gradient-to-r from-green-600 to-yellow-500 hover:from-green-700 hover:to-yellow-600 text-white text-sm font-medium rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                <i class="fas fa-plus mr-2"></i>Tambah Jadwal
            </a>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gradient-to-r from-green-50 to-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Hari</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Jam</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Pengajar</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Ruangan</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-green-800 uppercase tracking-wider">Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($jadwal as $index => $item)
                        <tr class="hover:bg-green-50/50 transition-colors">
                            <td class="px-6 py-4 text-gray-600 font-medium">{{ $jadwal->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-lg bg-green-100 text-green-700">
                                    {{ $item->hari }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600 font-mono text-xs">
                                {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}
                            </td>
                            <td class="px-6 py-4 text-gray-900 font-semibold">{{ $item->kelas->nama_kelas }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $item->mataPelajaran->nama_mapel }}</td>
                            <td class="px-6 py-4 text-gray-600">
                                <div class="flex items-center">
                                    <i class="fas fa-user-tie text-gray-400 mr-2"></i>
                                    {{ $item->pengajar->nama }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $item->ruangan ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-3">
                                    @if (auth()->user()->role === 'pengurus')
                                        <a href="{{ route('jadwal.edit', $item->jadwal_id) }}"
                                            class="text-yellow-600 hover:text-yellow-700 transition-colors" title="Edit">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <form action="{{ route('jadwal.destroy', $item->jadwal_id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-600 transition-colors"
                                                title="Hapus">
                                                <i class="fas fa-trash text-lg"></i>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('absensi.input', $item->jadwal_id) }}"
                                            class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-xs rounded-lg transition-colors flex items-center"
                                            title="Input Absensi">
                                            <i class="fas fa-clipboard-check mr-1"></i> Absen
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-calendar-times text-3xl text-gray-400"></i>
                                    </div>
                                    <p class="text-gray-500 font-medium">Belum ada jadwal pelajaran</p>
                                    @if (auth()->user()->role === 'pengurus')
                                        <p class="text-xs text-gray-400 mt-1">Silakan tambahkan jadwal baru</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($jadwal->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $jadwal->links() }}
            </div>
        @endif

    </div>

@endsection
