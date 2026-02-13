@extends('layouts.app')

@section('title', 'Data Kelas')
@section('page-title', 'Data Kelas')

@section('content')

    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <p class="text-sm text-gray-600">Kelola data kelas dan tingkat pendidikan.</p>
        </div>
        <a href="{{ route('kelas.create') }}"
            class="px-5 py-2.5 bg-gradient-to-r from-green-600 to-yellow-500 hover:from-green-700 hover:to-yellow-600 text-white text-sm font-medium rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
            <i class="fas fa-plus mr-2"></i>Tambah Kelas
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
                    placeholder="Cari kelas...">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gradient-to-r from-green-50 to-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Nama Kelas</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Tingkat</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Jumlah Santri</th>
                        <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-green-800 uppercase tracking-wider">Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kelas as $index => $item)
                        <tr class="hover:bg-green-50/50 transition-colors">
                            <td class="px-6 py-4 text-gray-600 font-medium">{{ $kelas->firstItem() + $index }}</td>
                            <td class="px-6 py-4 text-gray-900 font-semibold">{{ $item->nama_kelas }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-yellow-50 text-yellow-700 border border-yellow-100">
                                    {{ $item->tingkat }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <i class="fas fa-user-graduate text-green-400 mr-1"></i>
                                {{ $item->santri_count }} Santri
                            </td>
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
                                    <a href="{{ route('kelas.edit', $item->kelas_id) }}"
                                        class="text-yellow-600 hover:text-yellow-700 transition-colors" title="Edit">
                                        <i class="fas fa-edit text-lg"></i>
                                    </a>
                                    <form action="{{ route('kelas.destroy', $item->kelas_id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus?')">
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
                                        <i class="fas fa-door-open text-3xl text-gray-400"></i>
                                    </div>
                                    <p class="text-gray-500 font-medium">Belum ada data kelas</p>
                                    <p class="text-xs text-gray-400 mt-1">Silakan tambahkan data baru</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kelas->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $kelas->links() }}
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
