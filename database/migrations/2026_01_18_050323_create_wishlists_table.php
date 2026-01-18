<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->string('keinginan');
            $table->string('gambar')->nullable();
            $table->text('deskripsi_fungsi');
            $table->decimal('harga', 12, 2);
            $table->enum('urgensi', ['rendah', 'sedang', 'tinggi']);
            $table->boolean('tercapai')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
