@extends('layouts.app')

@section('title', 'Data Santri')
@section('page-title', 'Data Santri')

@section('content')

    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <p class="text-sm text-gray-600">Kelola data santri pesantren dengan mudah.</p>
        </div>
        <a href="{{ route('santri.create') }}"
            class="px-5 py-2.5 bg-gradient-to-r from-green-600 to-yellow-500 hover:from-green-700 hover:to-yellow-600 text-white text-sm font-medium rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
            <i class="fas fa-plus mr-2"></i>Tambah Santri
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-5 border-b border-gray-100 bg-gray-50/50">
            <div class="relative max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-green-500 text-sm"></i>
                </div>
                <input type="text" id="searchInput"
                    class="w-full pl-10 pr-4 py-2 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm shadow-sm"
                    placeholder="Cari santri (NIS, Nama, Kelas)...">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gradient-to-r from-green-50 to-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">NIS</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">JK</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Wali Santri</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-green-800 uppercase tracking-wider">Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($santri as $index => $item)
                        <tr class="hover:bg-green-50/50 transition-colors">
                            <td class="px-6 py-4 text-gray-600 font-medium">{{ $santri->firstItem() + $index }}</td>
                            <td class="px-6 py-4 text-gray-800 font-semibold">{{ $item->nis }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/santri/' . $item->foto) }}"
                                            class="w-8 h-8 rounded-full object-cover mr-3 border border-gray-200">
                                    @else
                                        <div
                                            class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-3 text-green-600 text-xs font-bold">
                                            {{ substr($item->nama_lengkap, 0, 1) }}
                                        </div>
                                    @endif
                                    <span class="text-gray-900 font-medium">{{ $item->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $item->jenis_kelamin }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-yellow-50 text-yellow-700 border border-yellow-100">
                                    {{ $item->kelas->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $item->nama_wali ?? '-' }}</td>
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
                                    <a href="{{ route('santri.edit', $item->santri_id) }}"
                                        class="text-yellow-600 hover:text-yellow-700 transition-colors" title="Edit">
                                        <i class="fas fa-edit text-lg"></i>
                                    </a>
                                    <form action="{{ route('santri.destroy', $item->santri_id) }}" method="POST"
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
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-inbox text-3xl text-gray-400"></i>
                                    </div>
                                    <p class="text-gray-500 font-medium">Belum ada data santri</p>
                                    <p class="text-xs text-gray-400 mt-1">Silakan tambahkan data santri baru</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($santri->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $santri->links() }}
            </div>
        @endif

    </div>

@endsection

@section('scripts')
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
@endsection
