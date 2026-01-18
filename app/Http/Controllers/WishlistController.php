<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $query = Wishlist::query();
        
        if ($request->has('urgensi') && $request->urgensi != '') {
            $query->where('urgensi', $request->urgensi);
        }
        
        $wishlists = $query->orderBy('tercapai', 'asc')
                          ->orderByRaw("FIELD(urgensi, 'tinggi', 'sedang', 'rendah')")
                          ->orderBy('created_at', 'desc')
                          ->get();
        
        return view('wishlists.index', compact('wishlists'));
    }

    public function create()
    {
        return view('wishlists.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'keinginan' => 'required|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi_fungsi' => 'required',
            'harga' => 'required|numeric|min:0',
            'urgensi' => 'required|in:rendah,sedang,tinggi'
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('wishlists', 'public');
        }

        Wishlist::create($validated);

        return redirect()->route('wishlists.index')->with('success', 'Keinginan berhasil ditambahkan!');
    }

    public function edit(Wishlist $wishlist)
    {
        return view('wishlists.edit', compact('wishlist'));
    }

    public function update(Request $request, Wishlist $wishlist)
    {
        $validated = $request->validate([
            'keinginan' => 'required|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi_fungsi' => 'required',
            'harga' => 'required|numeric|min:0',
            'urgensi' => 'required|in:rendah,sedang,tinggi'
        ]);

        if ($request->hasFile('gambar')) {
            if ($wishlist->gambar) {
                Storage::disk('public')->delete($wishlist->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('wishlists', 'public');
        }

        $wishlist->update($validated);

        return redirect()->route('wishlists.index')->with('success', 'Keinginan berhasil diupdate!');
    }

    public function destroy(Wishlist $wishlist)
    {
        if ($wishlist->gambar) {
            Storage::disk('public')->delete($wishlist->gambar);
        }
        
        $wishlist->delete();

        return redirect()->route('wishlists.index')->with('success', 'Keinginan berhasil dihapus!');
    }

    public function toggleTercapai(Wishlist $wishlist)
    {
        $wishlist->update(['tercapai' => !$wishlist->tercapai]);
        
        return redirect()->route('wishlists.index')->with('success', 'Status berhasil diupdate!');
    }
}