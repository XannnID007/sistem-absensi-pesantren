@extends('layouts.app')

@section('title', 'Input Absensi')
@section('page-title', 'Input Absensi')

@section('content')

    <!-- Info Jadwal -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-xs text-gray-500 mb-1">Kelas</p>
                <p class="text-sm font-semibold text-gray-800">{{ $jadwal->kelas->nama_kelas }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Mata Pelajaran</p>
                <p class="text-sm font-semibold text-gray-800">{{ $jadwal->mataPelajaran->nama_mapel }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Pengajar</p>
                <p class="text-sm font-semibold text-gray-800">{{ $jadwal->pengajar->nama }}</p>
            </div>
        </div>
    </div>

    <!-- Form Absensi -->
    <form action="{{ route('absensi.store', $jadwal->jadwal_id) }}" method="POST">
        @csrf

        <div class="bg-white rounded-lg shadow-sm border border-gray-200">

            <!-- Header -->
            <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">Daftar Santri</h3>
                    <p class="text-xs text-gray-500 mt-1">Total: {{ $jadwal->kelas->santri->count() }} santri</p>
                </div>
                <div class="flex items-center space-x-2">
                    <label class="text-sm text-gray-600">Tanggal:</label>
                    <input type="date" name="tanggal" value="{{ $today }}"
                        class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500"
                        required>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase w-12">No</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">NIS</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama Santri</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Status Kehadiran
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($jadwal->kelas->santri as $index => $santri)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-700">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 text-gray-700 font-medium">{{ $santri->nis }}</td>
                                <td class="px-4 py-3 text-gray-800 font-medium">{{ $santri->nama_lengkap }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-center space-x-2">
                                        @php
                                            $currentStatus =
                                                $absensi->get($santri->santri_id)->status_kehadiran ?? 'Hadir';
                                        @endphp

                                        <label class="inline-flex items-center cursor-pointer">
                                            <input type="radio" name="status_kehadiran[{{ $santri->santri_id }}]"
                                                value="Hadir" {{ $currentStatus === 'Hadir' ? 'checked' : '' }}
                                                class="text-green-600 focus:ring-green-500">
                                            <span class="ml-1 text-xs text-gray-700">Hadir</span>
                                        </label>

                                        <label class="inline-flex items-center cursor-pointer">
                                            <input type="radio" name="status_kehadiran[{{ $santri->santri_id }}]"
                                                value="Izin" {{ $currentStatus === 'Izin' ? 'checked' : '' }}
                                                class="text-yellow-600 focus:ring-yellow-500">
                                            <span class="ml-1 text-xs text-gray-700">Izin</span>
                                        </label>

                                        <label class="inline-flex items-center cursor-pointer">
                                            <input type="radio" name="status_kehadiran[{{ $santri->santri_id }}]"
                                                value="Sakit" {{ $currentStatus === 'Sakit' ? 'checked' : '' }}
                                                class="text-blue-600 focus:ring-blue-500">
                                            <span class="ml-1 text-xs text-gray-700">Sakit</span>
                                        </label>

                                        <label class="inline-flex items-center cursor-pointer">
                                            <input type="radio" name="status_kehadiran[{{ $santri->santri_id }}]"
                                                value="Alpha" {{ $currentStatus === 'Alpha' ? 'checked' : '' }}
                                                class="text-red-600 focus:ring-red-500">
                                            <span class="ml-1 text-xs text-gray-700">Alpha</span>
                                        </label>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" name="keterangan[{{ $santri->santri_id }}]"
                                        value="{{ $absensi->get($santri->santri_id)->keterangan ?? '' }}"
                                        placeholder="Keterangan (opsional)"
                                        class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Footer Actions -->
            <div class="p-4 border-t border-gray-200 flex justify-between items-center">
                <a href="{{ route('absensi.index') }}"
                    class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button type="submit"
                    class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-save mr-2"></i>Simpan Absensi
                </button>
            </div>

        </div>

    </form>

@endsection
