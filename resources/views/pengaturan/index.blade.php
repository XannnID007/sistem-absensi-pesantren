@extends('layouts.app')

@section('title', 'Pengaturan Sistem')
@section('page-title', 'Pengaturan Sistem')

@section('content')

    <div class="max-w-3xl mx-auto">
        <form action="{{ route('pengaturan.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8">

                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 pb-3 border-b border-gray-100 flex items-center">
                        <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center mr-3 text-green-600">
                            <i class="fas fa-mosque"></i>
                        </div>
                        Informasi Pesantren
                    </h3>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Pesantren <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nama_pesantren"
                                value="{{ old('nama_pesantren', $pengaturan->nama_pesantren) }}"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('nama_pesantren') border-red-500 @enderror"
                                placeholder="Masukkan nama pesantren" required>
                            @error('nama_pesantren')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Lengkap</label>
                            <textarea name="alamat" rows="3"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('alamat') border-red-500 @enderror"
                                placeholder="Alamat lengkap pesantren">{{ old('alamat', $pengaturan->alamat) }}</textarea>
                            @error('alamat')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Telepon</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400 text-xs"></i>
                                    </div>
                                    <input type="text" name="telepon" value="{{ old('telepon', $pengaturan->telepon) }}"
                                        class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('telepon') border-red-500 @enderror"
                                        placeholder="021-xxxxxx">
                                </div>
                                @error('telepon')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400 text-xs"></i>
                                    </div>
                                    <input type="email" name="email" value="{{ old('email', $pengaturan->email) }}"
                                        class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('email') border-red-500 @enderror"
                                        placeholder="admin@pesantren.com">
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Logo Instansi</label>
                            <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg bg-gray-50/50">
                                @if ($pengaturan->logo)
                                    <div class="flex-shrink-0 bg-white p-2 rounded-md border border-gray-200 shadow-sm">
                                        <img src="{{ asset('storage/logo/' . $pengaturan->logo) }}"
                                            class="h-16 w-16 object-contain">
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <input type="file" name="logo" accept="image/*"
                                        class="block w-full text-sm text-gray-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-full file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-green-100 file:text-green-700
                                        hover:file:bg-green-200 transition-colors cursor-pointer">
                                    <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG. Digunakan untuk kop surat
                                        laporan.</p>
                                </div>
                            </div>
                            @error('logo')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 pb-3 border-b border-gray-100 flex items-center">
                        <div class="w-8 h-8 rounded-lg bg-yellow-100 flex items-center justify-center mr-3 text-yellow-600">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        Pengaturan Akademik
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun Ajaran <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="tahun_ajaran"
                                value="{{ old('tahun_ajaran', $pengaturan->tahun_ajaran) }}"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('tahun_ajaran') border-red-500 @enderror"
                                placeholder="Contoh: 2024/2025" required>
                            @error('tahun_ajaran')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Semester Aktif <span
                                    class="text-red-500">*</span></label>
                            <select name="semester"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all text-sm @error('semester') border-red-500 @enderror"
                                required>
                                <option value="Ganjil"
                                    {{ old('semester', $pengaturan->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil
                                </option>
                                <option value="Genap"
                                    {{ old('semester', $pengaturan->semester) == 'Genap' ? 'selected' : '' }}>Genap
                                </option>
                            </select>
                            @error('semester')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end pt-6 border-t border-gray-100">
                    <button type="submit"
                        class="px-6 py-2.5 bg-gradient-to-r from-green-600 to-yellow-500 hover:from-green-700 hover:to-yellow-600 text-white font-medium rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all flex items-center">
                        <i class="fas fa-save mr-2"></i>Simpan Pengaturan
                    </button>
                </div>

            </div>
        </form>
    </div>

@endsection
