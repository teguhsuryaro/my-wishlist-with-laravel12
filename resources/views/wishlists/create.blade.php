@extends('layouts.app')

@section('title', 'Tambah Keinginan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('wishlists.index') }}" class="text-purple-600 hover:text-purple-800 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            <i class="fas fa-plus-circle mr-2 text-purple-600"></i>Tambah Keinginan Baru
        </h1>

        <form action="{{ route('wishlists.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Keinginan <span class="text-red-500">*</span></label>
                <input type="text" name="keinginan" value="{{ old('keinginan') }}" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('keinginan') border-red-500 @enderror"
                    placeholder="Contoh: iPhone 15 Pro Max" required>
                @error('keinginan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Gambar</label>
                <input type="file" name="gambar" accept="image/*"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('gambar') border-red-500 @enderror">
                <p class="text-gray-500 text-sm mt-1">Format: JPG, PNG, GIF. Max 2MB</p>
                @error('gambar')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Deskripsi Fungsi <span class="text-red-500">*</span></label>
                <textarea name="deskripsi_fungsi" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('deskripsi_fungsi') border-red-500 @enderror"
                    placeholder="Jelaskan kenapa kamu menginginkan ini..." required>{{ old('deskripsi_fungsi') }}</textarea>
                @error('deskripsi_fungsi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Harga (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="harga" value="{{ old('harga') }}" step="0.01" min="0"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('harga') border-red-500 @enderror"
                    placeholder="Contoh: 15000000" required>
                @error('harga')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Tingkat Urgensi <span class="text-red-500">*</span></label>
                <select name="urgensi" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('urgensi') border-red-500 @enderror" required>
                    <option value="">Pilih urgensi</option>
                    <option value="rendah" {{ old('urgensi') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="sedang" {{ old('urgensi') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="tinggi" {{ old('urgensi') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                </select>
                @error('urgensi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-gradient-to-r from-purple-600 to-blue-600 text-white px-6 py-3 rounded-lg hover:shadow-lg transition-all font-semibold">
                    <i class="fas fa-save mr-2"></i>Simpan Keinginan
                </button>
                <a href="{{ route('wishlists.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors font-semibold text-gray-700">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection