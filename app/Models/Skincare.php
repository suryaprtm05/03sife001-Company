<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skincare extends Model
{
    protected $fillable = ['nama_produk', 'kategori', 'harga', 'deskripsi', 'gambar'];
}