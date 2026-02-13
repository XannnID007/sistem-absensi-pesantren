@extends('layouts.app')

@section('title', 'Edit Kelas')
@section('page-title', 'Edit Data Kelas')

@section('content')

    <div class="max-w-2xl mx-auto">
        <form action="{{ route('kelas.update', $kelas->kelas_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8">

                <div class="mb-6 pb-6 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Edit Kelas</h3>
                        <p class="text-sm text-gray-500">Perbarui informasi kelas.</p>
                    </div>
                    <span
                        class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $kelas->status == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $kelas->status }}
                    </span>
                </div>

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kelas <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('nama_kelas') border-red-500 @enderror"
                            required>
                        @error('nama_kelas')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tingkat <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="tingkat" value="{{ old('tingkat', $kelas->tingkat) }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('tingkat') border-red-500 @enderror"
                            required>
                        @error('tingkat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan</label>
                        <textarea name="keterangan" rows="3"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('keterangan') border-red-500 @enderror">{{ old('keterangan', $kelas->keterangan) }}</textarea>
                        @error('keterangan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select name="status"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm">
                            <option value="aktif" {{ old('status', $kelas->status) === 'aktif' ? 'selected' : '' }}>Aktif
                            </option>
                            <option value="nonaktif" {{ old('status', $kelas->status) === 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif</option>
                        </select>
                    </div>

                </div>

                <div class="mt-8 flex justify-end items-center space-x-3 pt-6 border-t border-gray-100">
                    <a href="{{ route('kelas.index') }}"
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
