<?php

namespace Database\Seeders;

use App\Models\Skincare;
use Illuminate\Database\Seeder;

class SkincareSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_produk' => 'Triple Care 10% Phantenol Barrier Cream',
                'merek'       => 'Facetology',
                'kategori'    => 'Moisturizer',
                'harga'       => 55000,
                'deskripsi'   => 'Krim pelembap yang mengandung 10% Panthenol untuk memperkuat lapisan pelindung kulit, menjaga kelembapan, dan menenangkan kulit sensitif.',
                'gambar'      => 'images/gambar1.jpg',
            ],
            [
                'nama_produk' => 'Triple Care Acne Calm Micellar Water',
                'merek'       => 'Facetology',
                'kategori'    => 'Cleansing Water',
                'harga'       => 148000,
                'deskripsi'   => 'Toner hidrasi intensif dengan Hyaluronic Acid untuk mengunci kelembapan alami kulit.',
                'gambar'      => 'images/gambar2.jpg',
            ],
            [
                'nama_produk' => 'My Ella Dreamy Glow Hyalumoist',
                'merek'       => 'Ella Skincare',
                'kategori'    => 'Moisturizer',
                'harga'       => 77000,
                'deskripsi'   => 'Moisturizer berbasis Hyaluronic Acid yang memberikan hidrasi intensif, membuat kulit terasa lembut dan kenyal.',
                'gambar'      => 'images/gambar3.jpg',
            ],
            [
                'nama_produk' => 'Scora Bright Me Up Sunscreen SPF 40 PA++++',
                'merek'       => 'Scora',
                'kategori'    => 'Sunscreen',
                'harga'       => 110000,
                'deskripsi'   => 'Tabir surya tekstur ringan tanpa whitecast, memberikan perlindungan maksimal dari sinar UVA/UVB.',
                'gambar'      => 'images/gambar4.jpg',
            ],
            [
                'nama_produk' => 'Triple Care Sunscreen SPF 50 PA++++',
                'merek'       => 'Facetology',
                'kategori'    => 'Sunscreen',
                'harga'       => 95000,
                'deskripsi'   => 'Tabir surya tekstur ringan tanpa whitecast, memberikan perlindungan maksimal dari sinar UVA/UVB.',
                'gambar'      => 'images/gambar5.jpg',
            ],
            [
                'nama_produk' => 'Dorskin Matcha Glow Dream Mask',
                'merek'       => 'Dorskin',
                'kategori'    => 'Moisturizer',
                'harga'       => 135000,
                'deskripsi'   => 'Moisturizer berbasis matcha yang menutrisi kulit, memberikan kelembapan dan kilau alami.',
                'gambar'      => 'images/gambar6.jpg',
            ],
            [
                'nama_produk' => 'Dorskin Pink Bliss Moisturizer',
                'merek'       => 'Dorskin',
                'kategori'    => 'Moisturizer',
                'harga'       => 175000,
                'deskripsi'   => 'Perawatan malam hari untuk menyamarkan garis halus dan menstimulasi regenerasi sel kulit.',
                'gambar'      => 'images/gambar7.jpg',
            ],
            [
                'nama_produk' => 'Scora Sheer Glow Tone Up Cream',
                'merek'       => 'Scora',
                'kategori'    => 'Tone Up Cream',
                'harga'       => 33200,
                'deskripsi'   => 'Krim pencerah ringan yang memberikan efek tone up instan, menyamarkan noda hitam dan meratakan warna kulit.',
                'gambar'      => 'images/gambar8.jpg',
            ],
            [
                'nama_produk' => 'Scora Hydra Calm Cica Soothing Gel',
                'merek'       => 'Scora',
                'kategori'    => 'Moisturizer',
                'harga'       => 36700,
                'deskripsi'   => 'Gel soothing berbasis Centella Asiatica yang menenangkan kulit sensitif, mengurangi kemerahan dan iritasi.',
                'gambar'      => 'images/gambar9.jpg',
            ],
            [
                'nama_produk' => 'Glow&bee Glass Skin Sunscreen SPF 40 PA+++',
                'merek'       => 'Glow&bee',
                'kategori'    => 'Sunscreen',
                'harga'       => 45000,
                'deskripsi'   => 'Tabir surya dengan SPF 40 dan PA+++ untuk melindungi kulit dari dampak negatif sinar UV.',
                'gambar'      => 'images/gambar10.jpg',
            ],
        ];

        foreach ($data as $item) {
            Skincare::create($item);
        }
    }
}