@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan Absensi')

@section('content')

    <div class="max-w-4xl mx-auto">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-green-50 to-yellow-50">
                <h3 class="text-lg font-bold text-green-900">Filter Laporan</h3>
                <p class="text-sm text-green-600">Silakan pilih periode dan jenis laporan yang ingin dicetak.</p>
            </div>

            <form action="{{ route('absensi.generate') }}" method="POST" target="_blank" class="p-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal
                            Mulai</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200 transition shadow-sm"
                            value="{{ date('Y-m-01') }}" required>
                    </div>

                    <div>
                        <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700 mb-2">Tanggal
                            Akhir</label>
                        <input type="date" name="tanggal_akhir" id="tanggal_akhir"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200 transition shadow-sm"
                            value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="jenis_laporan" class="block text-sm font-medium text-gray-700 mb-2">Jenis Laporan</label>
                    <select name="jenis_laporan" id="jenis_laporan" onchange="toggleFilter()"
                        class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200 transition shadow-sm">
                        <option value="harian">Laporan Harian (Semua)</option>
                        <option value="per_kelas">Laporan Per Kelas</option>
                        <option value="per_santri">Laporan Per Santri</option>
                    </select>
                </div>

                <div id="filter_kelas" class="mb-6 hidden animate-fade-in">
                    <label for="kelas_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Kelas</label>
                    <select name="kelas_id" id="kelas_id"
                        class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200 transition shadow-sm">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="filter_santri" class="mb-6 hidden animate-fade-in">
                    <label for="santri_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Santri</label>
                    <select name="santri_id" id="santri_id"
                        class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200 transition shadow-sm">
                        <option value="">-- Pilih Santri --</option>
                        @foreach ($santri as $s)
                            <option value="{{ $s->id }}">{{ $s->nis }} - {{ $s->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-end pt-4 border-t border-gray-100">
                    <button type="submit"
                        class="flex items-center px-6 py-2.5 bg-gradient-to-r from-green-600 to-yellow-500 hover:from-green-700 hover:to-yellow-600 text-white font-medium rounded-lg shadow-md transition-all hover:shadow-lg transform hover:-translate-y-0.5">
                        <i class="fas fa-print mr-2"></i>
                        Cetak Laporan PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        function toggleFilter() {
            const jenis = document.getElementById('jenis_laporan').value;
            const filterKelas = document.getElementById('filter_kelas');
            const filterSantri = document.getElementById('filter_santri');

            filterKelas.classList.add('hidden');
            filterSantri.classList.add('hidden');

            if (jenis === 'per_kelas') {
                filterKelas.classList.remove('hidden');
            } else if (jenis === 'per_santri') {
                filterSantri.classList.remove('hidden');
            }
        }
    </script>
@endsection
