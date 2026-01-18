@extends('layouts.app')

@section('title', 'Daftar Keinginan')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">
        <i class="fas fa-list-ul mr-2"></i>Daftar Keinginanku
    </h1>
    
    <form method="GET" action="{{ route('wishlists.index') }}" class="bg-white p-4 rounded-lg shadow-md">
        <div class="flex items-center gap-4">
            <label class="text-gray-700 font-medium">Filter Urgensi:</label>
            <select name="urgensi" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                <option value="">Semua</option>
                <option value="tinggi" {{ request('urgensi') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                <option value="sedang" {{ request('urgensi') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                <option value="rendah" {{ request('urgensi') == 'rendah' ? 'selected' : '' }}>Rendah</option>
            </select>
            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </div>
    </form>
</div>

@if($wishlists->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($wishlists as $wishlist)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300 {{ $wishlist->tercapai ? 'opacity-75' : '' }}">
                @if($wishlist->gambar)
                    <div class="h-48 overflow-hidden bg-gray-200">
                        <img src="{{ asset('storage/' . $wishlist->gambar) }}" alt="{{ $wishlist->keinginan }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="h-48 bg-gradient-to-br from-purple-400 to-blue-400 flex items-center justify-center">
                        <i class="fas fa-image text-white text-6xl opacity-50"></i>
                    </div>
                @endif
                
                <div class="p-5">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="text-xl font-bold text-gray-800 {{ $wishlist->tercapai ? 'line-through' : '' }}">
                            {{ $wishlist->keinginan }}
                        </h3>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($wishlist->urgensi == 'tinggi') bg-red-100 text-red-800
                            @elseif($wishlist->urgensi == 'sedang') bg-yellow-100 text-yellow-800
                            @else bg-green-100 text-green-800
                            @endif">
                            {{ ucfirst($wishlist->urgensi) }}
                        </span>
                    </div>
                    
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $wishlist->deskripsi_fungsi }}</p>
                    
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-2xl font-bold text-purple-600">
                            Rp {{ number_format($wishlist->harga, 0, ',', '.') }}
                        </span>
                        @if($wishlist->tercapai)
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                <i class="fas fa-check-circle mr-1"></i>Tercapai
                            </span>
                        @endif
                    </div>
                    
                    <div class="flex gap-2">
                        <form action="{{ route('wishlists.toggle', $wishlist) }}" method="POST" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full {{ $wishlist->tercapai ? 'bg-gray-500 hover:bg-gray-600' : 'bg-green-500 hover:bg-green-600' }} text-white px-4 py-2 rounded-lg transition-colors">
                                <i class="fas {{ $wishlist->tercapai ? 'fa-undo' : 'fa-check' }} mr-1"></i>
                                {{ $wishlist->tercapai ? 'Batal' : 'Tercapai' }}
                            </button>
                        </form>
                        
                        <a href="{{ route('wishlists.edit', $wishlist) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-edit"></i>
                        </a>
                        
                        <form action="{{ route('wishlists.destroy', $wishlist) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
        <h3 class="text-2xl font-bold text-gray-700 mb-2">Belum ada keinginan</h3>
        <p class="text-gray-500 mb-6">Mulai tambahkan keinginanmu sekarang!</p>
        <a href="{{ route('wishlists.create') }}" class="inline-block bg-gradient-to-r from-purple-600 to-blue-600 text-white px-6 py-3 rounded-lg hover:shadow-lg transition-all">
            <i class="fas fa-plus mr-2"></i>Tambah Keinginan Pertama
        </a>
    </div>
@endif
@endsection