@extends('layouts.app')

@section('title', 'Laporan Absensi')
@section('page-title', 'Laporan Absensi')

@section('content')

    <div class="max-w-3xl">
        <form action="{{ route('absensi.generate') }}" method="POST" target="_blank">
            @csrf

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">

                <h3 class="text-base font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200">
                    <i class="fas fa-filter text-blue-600 mr-2"></i>Filter Laporan
                </h3>

                <div class="space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Laporan <span
                                class="text-red-500">*</span></label>
                        <select name="jenis_laporan" id="jenisLaporan"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm"
                            required>
                            <option value="">Pilih Jenis Laporan</option>
                            <option value="harian">Laporan Harian</option>
                            <option value="mingguan">Laporan Mingguan</option>
                            <option value="bulanan">Laporan Bulanan</option>
                            <option value="per_santri">Laporan Per Santri</option>
                            <option value="per_kelas">Laporan Per Kelas</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai <span
                                    class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_mulai"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir <span
                                    class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_akhir"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm"
                                required>
                        </div>
                    </div>

                    <div id="filterSantri" style="display:none;">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Santri</label>
                        <select name="santri_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                            <option value="">Semua Santri</option>
                        </select>
                    </div>

                    <div id="filterKelas" style="display:none;">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Kelas</label>
                        <select name="kelas_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                            <option value="">Semua Kelas</option>
                        </select>
                    </div>

                </div>

                <div class="mt-6 flex justify-between items-center pt-4 border-t border-gray-200">
                    <a href="{{ route('dashboard') }}"
                        class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                    <button type="submit"
                        class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition">
                        <i class="fas fa-file-pdf mr-2"></i>Generate PDF
                    </button>
                </div>

            </div>

        </form>
    </div>

@endsection

@section('scripts')
    <script>
        document.getElementById('jenisLaporan').addEventListener('change', function() {
            const filterSantri = document.getElementById('filterSantri');
            const filterKelas = document.getElementById('filterKelas');

            filterSantri.style.display = this.value === 'per_santri' ? 'block' : 'none';
            filterKelas.style.display = this.value === 'per_kelas' ? 'block' : 'none';
        });
    </script>
@endsection
