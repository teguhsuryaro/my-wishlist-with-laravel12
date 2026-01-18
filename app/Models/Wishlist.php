<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    /** @use HasFactory<\Database\Factories\WishlistFactory> */
    use HasFactory;

    protected $fillable = [
        'keinginan',
        'gambar',
        'deskripsi_fungsi',
        'harga',
        'urgensi',
        'tercapai'
    ];

    protected $casts = [
        'tercapai' => 'boolean',
        'harga' => 'decimal:2'
    ];
}
