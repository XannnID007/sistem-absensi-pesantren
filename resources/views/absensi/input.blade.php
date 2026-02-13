@extends('layouts.app')

@section('title', 'Input Absensi')
@section('page-title', 'Input Absensi')

@section('content')

    <div class="bg-white rounded-xl shadow-sm border border-green-100 p-6 mb-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-green-50 rounded-full opacity-50 blur-xl"></div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative z-10">
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-green-100 rounded-lg text-green-600">
                    <i class="fas fa-door-open"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-0.5 uppercase tracking-wide font-semibold">Kelas</p>
                    <p class="text-base font-bold text-gray-900">{{ $jadwal->kelas->nama_kelas }}</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-yellow-100 rounded-lg text-yellow-600">
                    <i class="fas fa-book"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-0.5 uppercase tracking-wide font-semibold">Mata Pelajaran</p>
                    <p class="text-base font-bold text-gray-900">{{ $jadwal->mataPelajaran->nama_mapel }}</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-blue-100 rounded-lg text-blue-600">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-0.5 uppercase tracking-wide font-semibold">Pengajar</p>
                    <p class="text-base font-bold text-gray-900">{{ $jadwal->pengajar->nama }}</p>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('absensi.store', $jadwal->jadwal_id) }}" method="POST">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

            <div
                class="p-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center bg-gray-50/30 gap-4">
                <div class="flex items-center">
                    <div class="bg-green-100 text-green-700 px-3 py-1 rounded-lg text-xs font-bold mr-3">
                        Total: {{ $jadwal->kelas->santri->count() }}
                    </div>
                    <h3 class="text-base font-bold text-gray-800">Daftar Santri</h3>
                </div>

                <div class="flex items-center space-x-3 bg-white px-3 py-1.5 rounded-lg border border-gray-200 shadow-sm">
                    <label class="text-sm font-medium text-gray-600"><i class="far fa-calendar-alt mr-1 text-green-500"></i>
                        Tanggal:</label>
                    <input type="date" name="tanggal" value="{{ $today }}"
                        class="border-none text-sm text-gray-800 focus:ring-0 p-0 font-semibold cursor-pointer" required>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gradient-to-r from-green-50 to-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase w-12 text-center">No</th>
                            <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase">NIS</th>
                            <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase">Nama Santri</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-green-800 uppercase w-1/3">Status
                                Kehadiran</th>
                            <th class="px-6 py-4 text-xs font-bold text-green-800 uppercase">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($jadwal->kelas->santri as $index => $santri)
                            <tr class="hover:bg-green-50/30 transition-colors">
                                <td class="px-6 py-4 text-center text-gray-500 font-medium">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-gray-600 font-mono text-xs">{{ $santri->nis }}</td>
                                <td class="px-6 py-4 text-gray-900 font-semibold">{{ $santri->nama_lengkap }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center space-x-4">
                                        @php
                                            $currentStatus =
                                                $absensi->get($santri->santri_id)->status_kehadiran ?? 'Hadir';
                                        @endphp

                                        <label class="inline-flex items-center cursor-pointer group">
                                            <input type="radio" name="status_kehadiran[{{ $santri->santri_id }}]"
                                                value="Hadir" {{ $currentStatus === 'Hadir' ? 'checked' : '' }}
                                                class="w-4 h-4 text-green-600 focus:ring-green-500 border-gray-300 cursor-pointer">
                                            <span
                                                class="ml-2 text-sm text-gray-600 group-hover:text-green-600 font-medium transition-colors">Hadir</span>
                                        </label>

                                        <label class="inline-flex items-center cursor-pointer group">
                                            <input type="radio" name="status_kehadiran[{{ $santri->santri_id }}]"
                                                value="Izin" {{ $currentStatus === 'Izin' ? 'checked' : '' }}
                                                class="w-4 h-4 text-yellow-500 focus:ring-yellow-500 border-gray-300 cursor-pointer">
                                            <span
                                                class="ml-2 text-sm text-gray-600 group-hover:text-yellow-600 font-medium transition-colors">Izin</span>
                                        </label>

                                        <label class="inline-flex items-center cursor-pointer group">
                                            <input type="radio" name="status_kehadiran[{{ $santri->santri_id }}]"
                                                value="Sakit" {{ $currentStatus === 'Sakit' ? 'checked' : '' }}
                                                class="w-4 h-4 text-blue-500 focus:ring-blue-500 border-gray-300 cursor-pointer">
                                            <span
                                                class="ml-2 text-sm text-gray-600 group-hover:text-blue-600 font-medium transition-colors">Sakit</span>
                                        </label>

                                        <label class="inline-flex items-center cursor-pointer group">
                                            <input type="radio" name="status_kehadiran[{{ $santri->santri_id }}]"
                                                value="Alpha" {{ $currentStatus === 'Alpha' ? 'checked' : '' }}
                                                class="w-4 h-4 text-red-500 focus:ring-red-500 border-gray-300 cursor-pointer">
                                            <span
                                                class="ml-2 text-sm text-gray-600 group-hover:text-red-600 font-medium transition-colors">Alpha</span>
                                        </label>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <input type="text" name="keterangan[{{ $santri->santri_id }}]"
                                        value="{{ $absensi->get($santri->santri_id)->keterangan ?? '' }}"
                                        placeholder="Catatan..."
                                        class="w-full px-3 py-1.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-gray-100 flex justify-between items-center bg-gray-50/50">
                <a href="{{ route('absensi.index') }}"
                    class="px-5 py-2.5 border border-gray-300 text-gray-600 text-sm font-medium rounded-xl hover:bg-white hover:text-gray-800 hover:shadow-sm transition-all">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-gradient-to-r from-green-600 to-yellow-500 hover:from-green-700 hover:to-yellow-600 text-white text-sm font-bold rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                    <i class="fas fa-save mr-2"></i>Simpan Absensi
                </button>
            </div>

        </div>

    </form>

@endsection
