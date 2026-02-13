@extends('layouts.app')

@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Jadwal Pelajaran')

@section('content')

    <div class="max-w-3xl mx-auto">
        <form action="{{ route('jadwal.update', $jadwal->jadwal_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8">

                <div class="mb-6 pb-6 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Edit Jadwal</h3>
                        <p class="text-sm text-gray-500">Perbarui informasi jadwal pelajaran.</p>
                    </div>
                    <span
                        class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $jadwal->status == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $jadwal->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kelas <span
                                class="text-red-500">*</span></label>
                        <select name="kelas_id"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm"
                            required>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->kelas_id }}"
                                    {{ old('kelas_id', $jadwal->kelas_id) == $k->kelas_id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Mata Pelajaran <span
                                class="text-red-500">*</span></label>
                        <select name="mapel_id"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm"
                            required>
                            @foreach ($mataPelajaran as $m)
                                <option value="{{ $m->mapel_id }}"
                                    {{ old('mapel_id', $jadwal->mapel_id) == $m->mapel_id ? 'selected' : '' }}>
                                    {{ $m->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pengajar <span
                                class="text-red-500">*</span></label>
                        <select name="user_id"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm"
                            required>
                            @foreach ($pengajar as $p)
                                <option value="{{ $p->user_id }}"
                                    {{ old('user_id', $jadwal->user_id) == $p->user_id ? 'selected' : '' }}>
                                    {{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Hari <span
                                class="text-red-500">*</span></label>
                        <select name="hari"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm"
                            required>
                            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $h)
                                <option value="{{ $h }}"
                                    {{ old('hari', $jadwal->hari) == $h ? 'selected' : '' }}>{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Mulai <span
                                class="text-red-500">*</span></label>
                        <input type="time" name="jam_mulai"
                            value="{{ old('jam_mulai', substr($jadwal->jam_mulai, 0, 5)) }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Selesai <span
                                class="text-red-500">*</span></label>
                        <input type="time" name="jam_selesai"
                            value="{{ old('jam_selesai', substr($jadwal->jam_selesai, 0, 5)) }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ruangan</label>
                        <input type="text" name="ruangan" value="{{ old('ruangan', $jadwal->ruangan) }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select name="status"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm">
                            <option value="aktif" {{ old('status', $jadwal->status) == 'aktif' ? 'selected' : '' }}>Aktif
                            </option>
                            <option value="nonaktif" {{ old('status', $jadwal->status) == 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif</option>
                        </select>
                    </div>

                </div>

                <div class="mt-8 flex justify-end items-center space-x-3 pt-6 border-t border-gray-100">
                    <a href="{{ route('jadwal.index') }}"
                        class="px-5 py-2.5 border border-gray-300 text-gray-700 text-sm font-medium rounded-xl hover:bg-green-50 hover:text-green-700 hover:border-green-200 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 bg-gradient-to-r from-green-600 to-yellow-500 hover:from-green-700 hover:to-yellow-600 text-white text-sm font-medium rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </div>

            </div>
        </form>
    </div>

@endsection
