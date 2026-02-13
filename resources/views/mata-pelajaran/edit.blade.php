@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')
@section('page-title', 'Edit Mata Pelajaran')

@section('content')

    <div class="max-w-2xl mx-auto">
        <form action="{{ route('mata-pelajaran.update', $mataPelajaran->mapel_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8">

                <div class="mb-6 pb-6 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Edit Mata Pelajaran</h3>
                        <p class="text-sm text-gray-500">Perbarui informasi mata pelajaran.</p>
                    </div>
                    <span
                        class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $mataPelajaran->status == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $mataPelajaran->status }}
                    </span>
                </div>

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Mapel <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="kode_mapel" value="{{ old('kode_mapel', $mataPelajaran->kode_mapel) }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('kode_mapel') border-red-500 @enderror"
                            required>
                        @error('kode_mapel')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Mata Pelajaran <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nama_mapel" value="{{ old('nama_mapel', $mataPelajaran->nama_mapel) }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('nama_mapel') border-red-500 @enderror"
                            required>
                        @error('nama_mapel')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="3"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $mataPelajaran->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select name="status"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm">
                            <option value="aktif"
                                {{ old('status', $mataPelajaran->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif"
                                {{ old('status', $mataPelajaran->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif
                            </option>
                        </select>
                    </div>

                </div>

                <div class="mt-8 flex justify-end items-center space-x-3 pt-6 border-t border-gray-100">
                    <a href="{{ route('mata-pelajaran.index') }}"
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
