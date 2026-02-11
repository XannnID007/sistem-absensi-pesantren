@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')
@section('page-title', 'Jadwal Pelajaran')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <div>
            <p class="text-sm text-gray-600">Kelola jadwal pelajaran</p>
        </div>
        @if (auth()->user()->role === 'pengurus')
            <a href="{{ route('jadwal.create') }}"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                <i class="fas fa-plus mr-2"></i>Tambah Jadwal
            </a>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Hari</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jam</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kelas</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Mata Pelajaran</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Pengajar</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Ruangan</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($jadwal as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-700">{{ $jadwal->firstItem() + $index }}</td>
                            <td class="px-4 py-3 text-gray-800 font-medium">{{ $item->hari }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ substr($item->jam_mulai, 0, 5) }} -
                                {{ substr($item->jam_selesai, 0, 5) }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $item->kelas->nama_kelas }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $item->mataPelajaran->nama_mapel }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $item->pengajar->nama }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $item->ruangan ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center space-x-2">
                                    @if (auth()->user()->role === 'pengurus')
                                        <a href="{{ route('jadwal.edit', $item->jadwal_id) }}"
                                            class="text-blue-600 hover:text-blue-800" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('jadwal.destroy', $item->jadwal_id) }}" method="POST"
                                            onsubmit="return confirm('Yakin?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('absensi.input', $item->jadwal_id) }}"
                                            class="text-green-600 hover:text-green-800" title="Input Absensi">
                                            <i class="fas fa-clipboard-check"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl text-gray-300 mb-2"></i>
                                <p>Belum ada jadwal</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($jadwal->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $jadwal->links() }}
            </div>
        @endif

    </div>

@endsection
