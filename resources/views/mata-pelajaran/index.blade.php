@extends('layouts.app')

@section('title', 'Data Mata Pelajaran')
@section('page-title', 'Data Mata Pelajaran')

@section('content')

    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <p class="text-sm text-gray-600">Kelola daftar mata pelajaran dan kegiatan.</p>
        </div>
        <a href="{{ route('mata-pelajaran.create') }}"
            class="px-5 py-2.5 bg-gradient-to-r from-green-600 to-yellow-500 hover:from-green-700 hover:to-yellow-600 text-white text-sm font-medium rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
            <i class="fas fa-plus mr-2"></i>Tambah Mata Pelajaran
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gradient-to-r from-green-50 to-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Nama Mata Pelajaran
                        </th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-green-800 uppercase tracking-wider">Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($mataPelajaran as $index => $item)
                        <tr class="hover:bg-green-50/50 transition-colors">
                            <td class="px-6 py-4 text-gray-600 font-medium">{{ $mataPelajaran->firstItem() + $index }}</td>
                            <td
                                class="px-6 py-4 text-green-700 font-bold font-mono text-xs bg-green-50 rounded-lg inline-block my-2 mx-6">
                                {{ $item->kode_mapel }}</td>
                            <td class="px-6 py-4 text-gray-800 font-semibold">{{ $item->nama_mapel }}</td>
                            <td class="px-6 py-4 text-gray-600 italic">{{ Str::limit($item->deskripsi, 50) ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @if ($item->status === 'aktif')
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                        <span class="w-1.5 h-1.5 bg-green-600 rounded-full mr-1.5"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                        <span class="w-1.5 h-1.5 bg-red-600 rounded-full mr-1.5"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-3">
                                    <a href="{{ route('mata-pelajaran.edit', $item->mapel_id) }}"
                                        class="text-yellow-600 hover:text-yellow-700 transition-colors" title="Edit">
                                        <i class="fas fa-edit text-lg"></i>
                                    </a>
                                    <form action="{{ route('mata-pelajaran.destroy', $item->mapel_id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600 transition-colors"
                                            title="Hapus">
                                            <i class="fas fa-trash text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-book-open text-3xl text-gray-400"></i>
                                    </div>
                                    <p class="text-gray-500 font-medium">Belum ada data mata pelajaran</p>
                                    <p class="text-xs text-gray-400 mt-1">Silakan tambahkan data baru</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($mataPelajaran->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $mataPelajaran->links() }}
            </div>
        @endif

    </div>

@endsection
