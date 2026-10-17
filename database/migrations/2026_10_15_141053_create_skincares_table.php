<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skincares', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk'); // Field 1
            $table->string('merek');       // Field 2
            $table->string('kategori');    // Field 3
            $table->integer('harga');      // Field 4
            $table->text('deskripsi');     // Field 5
            $table->string('gambar');      // Field 6 (URL/Path gambar)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skincares');
    }
};