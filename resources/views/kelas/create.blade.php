@extends('layouts.app')

@section('title', 'Tambah Kelas')
@section('page-title', 'Tambah Data Kelas')

@section('content')

    <div class="max-w-2xl">
        <form action="{{ route('kelas.store') }}" method="POST">
            @csrf

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">

                <div class="space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kelas <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nama_kelas" value="{{ old('nama_kelas') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm @error('nama_kelas') border-red-500 @enderror"
                            placeholder="Contoh: Ibtidaiyah 1A" required>
                        @error('nama_kelas')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tingkat <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="tingkat" value="{{ old('tingkat') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm @error('tingkat') border-red-500 @enderror"
                            placeholder="Contoh: Ibtidaiyah, Tsanawiyah, Aliyah" required>
                        @error('tingkat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                        <textarea name="keterangan" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm @error('keterangan') border-red-500 @enderror"
                            placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                            <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                </div>

                <div class="mt-6 flex justify-between items-center pt-4 border-t border-gray-200">
                    <a href="{{ route('kelas.index') }}"
                        class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                        <i class="fas fa-save mr-2"></i>Simpan Data
                    </button>
                </div>

            </div>

        </form>
    </div>

@endsection
