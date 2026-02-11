@extends('layouts.app')

@section('title', 'Pengaturan Sistem')
@section('page-title', 'Pengaturan Sistem')

@section('content')

    <div class="max-w-3xl">
        <form action="{{ route('pengaturan.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">

                <h3 class="text-base font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200">
                    <i class="fas fa-building text-blue-600 mr-2"></i>Informasi Pesantren
                </h3>

                <div class="space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pesantren <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nama_pesantren"
                            value="{{ old('nama_pesantren', $pengaturan->nama_pesantren) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm @error('nama_pesantren') border-red-500 @enderror"
                            required>
                        @error('nama_pesantren')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                        <textarea name="alamat" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm @error('alamat') border-red-500 @enderror">{{ old('alamat', $pengaturan->alamat) }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                            <input type="text" name="telepon" value="{{ old('telepon', $pengaturan->telepon) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm @error('telepon') border-red-500 @enderror">
                            @error('telepon')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', $pengaturan->email) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                        @if ($pengaturan->logo)
                            <div class="mb-2">
                                <img src="{{ asset('storage/logo/' . $pengaturan->logo) }}" class="h-20 object-contain">
                            </div>
                        @endif
                        <input type="file" name="logo" accept="image/*"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm @error('logo') border-red-500 @enderror">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Untuk header laporan</p>
                        @error('logo')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <h3 class="text-base font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200 mt-6">
                    <i class="fas fa-calendar text-blue-600 mr-2"></i>Pengaturan Akademik
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Ajaran <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="tahun_ajaran"
                            value="{{ old('tahun_ajaran', $pengaturan->tahun_ajaran) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm @error('tahun_ajaran') border-red-500 @enderror"
                            placeholder="Contoh: 2024/2025" required>
                        @error('tahun_ajaran')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Semester <span
                                class="text-red-500">*</span></label>
                        <select name="semester"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm @error('semester') border-red-500 @enderror"
                            required>
                            <option value="Ganjil"
                                {{ old('semester', $pengaturan->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap"
                                {{ old('semester', $pengaturan->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                        @error('semester')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end pt-4 border-t border-gray-200">
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                        <i class="fas fa-save mr-2"></i>Simpan Pengaturan
                    </button>
                </div>

            </div>

        </form>
    </div>

@endsection
