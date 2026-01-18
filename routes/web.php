<?php

use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('wishlists.index');
});

Route::resource('wishlists', WishlistController::class);
Route::patch('wishlists/{wishlist}/toggle', [WishlistController::class, 'toggleTercapai'])->name('wishlists.toggle');