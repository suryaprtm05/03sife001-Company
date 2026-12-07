@extends('layouts.app')

@section('content')
@php
    $resolveProductImage = function (?string $path): string {
        $fallbackSvg = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='220' fill='%23fce4ec'%3E%3Crect width='300' height='220'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23eb3b8c' font-family='sans-serif' font-size='16'%3ENo Image%3C/text%3E%3C/svg%3E";

        if (!$path) {
            return $fallbackSvg;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $cleanPath = ltrim($path, '/');

        if (
            str_starts_with($cleanPath, 'images/') ||
            str_starts_with($cleanPath, 'skincares/') ||
            str_starts_with($cleanPath, 'storage/')
        ) {
            return asset($cleanPath);
        }

        return asset('images/' . $cleanPath);
    };

    // Membagi koleksi produk menjadi kelompok berisi maksimal 6 produk per slide
    $slides = $skincares->chunk(6);
    $totalSlides = $slides->count();
@endphp

<style>
    .catalog-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 16px;
        margin-top: 36px;
        margin-bottom: 28px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e0f2fe;
    }

    .catalog-tag {
        color: #0284c7;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .catalog-title {
        font-size: 2rem;
        font-weight: 800;
        color: #222222;
        margin: 0;
    }

    .slide-indicator-badge {
        background-color: #f0f9ff;
        color: #0284c7;
        border: 1px solid #bae6fd;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 700;
    }

    /* Container Slide */
    .product-slide {
        display: none;
        animation: fadeSlide 0.35s ease;
    }

    .product-slide.active {
        display: block;
    }

    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Grid 3 Kolom x 2 Baris = Maksimal 6 Produk per Slide */
    .products-grid-6 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .product-card-beauty {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 22px rgba(2, 132, 199, 0.06);
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .product-card-beauty:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 28px rgba(2, 132, 199, 0.14);
    }

    .product-img-wrapper {
        position: relative;
        width: 100%;
        height: 220px;
        background-color: #f8fafc;
        overflow: hidden;
    }

    .product-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .category-pill {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(255, 255, 255, 0.92);
        color: #0284c7;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .product-card-body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #222222;
        margin-bottom: 6px;
    }

    .product-card-price {
        font-size: 1.05rem;
        font-weight: 800;
        color: #0284c7;
        margin-bottom: 10px;
    }

    .product-card-desc {
        font-size: 0.88rem;
        color: #666666;
        line-height: 1.55;
        margin-bottom: 18px;
        flex: 1;
    }

    .btn-detail-product {
        display: block;
        text-align: center;
        background-color: #f0f9ff;
        color: #0284c7;
        border: 1px solid #bae6fd;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .btn-detail-product:hover {
        background-color: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    /* Navigasi Slide (Pagination) */
    .slide-controls {
        margin-top: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .slide-btn {
        background-color: #ffffff;
        color: #444444;
        border: 1px solid #bae6fd;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .slide-btn:hover:not(:disabled) {
        background-color: #f0f9ff;
        color: #0284c7;
    }

    .slide-btn.active {
        background-color: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
    }

    .slide-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    @media (max-width: 900px) {
        .products-grid-6 {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .products-grid-6 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="catalog-header">
    <div>
        <div class="catalog-tag">GLOWSKIN COLLECTION</div>
        <h1 class="catalog-title">Katalog Produk Skincare</h1>
    </div>
    <div class="slide-indicator-badge" id="slideInfoText">
        @if($totalSlides > 0)
            Slide 1 dari {{ $totalSlides }} (Maks. 6 produk per slide)
        @else
            Belum ada produk
        @endif
    </div>
</div>

@if($totalSlides > 0)
    @foreach($slides as $slideIndex => $chunk)
        <div class="product-slide {{ $slideIndex === 0 ? 'active' : '' }}" data-slide="{{ $slideIndex + 1 }}">
            <div class="products-grid-6">
                @foreach($chunk as $item)
                @php
                    $productImageUrl = $resolveProductImage($item->gambar);
                @endphp
                <div class="product-card-beauty">
                    <div class="product-img-wrapper">
                        <span class="category-pill">{{ $item->kategori }}</span>
                        <img src="{{ $productImageUrl }}" alt="{{ $item->nama_produk }}">
                    </div>

                    <div class="product-card-body">
                        <h3 class="product-card-title">{{ $item->nama_produk }}</h3>
                        <div class="product-card-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                        <p class="product-card-desc">{{ Str::limit($item->deskripsi, 85) }}</p>
                        <a href="{{ route('products.show', $item->id) }}" class="btn-detail-product">Lihat Detail Produk</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <!-- Tombol Navigasi Slide (Muncul otomatis jika produk > 6 / lebih dari 1 slide) -->
    @if($totalSlides > 1)
    <div class="slide-controls">
        <button type="button" class="slide-btn" id="prevSlideBtn" onclick="changeSlide(currentSlide - 1)">← Sebelumnya</button>

        @for($i = 1; $i <= $totalSlides; $i++)
            <button type="button" class="slide-btn page-num-btn {{ $i === 1 ? 'active' : '' }}" data-target="{{ $i }}" onclick="changeSlide({{ $i }})">
                Slide {{ $i }}
            </button>
        @endfor

        <button type="button" class="slide-btn" id="nextSlideBtn" onclick="changeSlide(currentSlide + 1)">Selanjutnya →</button>
    </div>
    @endif
@else
    <div style="text-align: center; padding: 60px 20px; background: #f8fafc; border-radius: 16px; color: #666;">
        Belum ada data produk skincare yang tersedia.
    </div>
@endif

<script>
    let currentSlide = 1;
    const totalSlides = {{ $totalSlides }};

    function changeSlide(slideNumber) {
        if (slideNumber < 1 || slideNumber > totalSlides) return;
        currentSlide = slideNumber;

        // Sembunyikan semua slide, tampilkan slide aktif
        document.querySelectorAll('.product-slide').forEach(el => {
            el.classList.remove('active');
            if (parseInt(el.dataset.slide) === currentSlide) {
                el.classList.add('active');
            }
        });

        // Update tombol aktif
        document.querySelectorAll('.page-num-btn').forEach(btn => {
            btn.classList.remove('active');
            if (parseInt(btn.dataset.target) === currentSlide) {
                btn.classList.add('active');
            }
        });

        // Update teks indikator di kanan atas
        const infoText = document.getElementById('slideInfoText');
        if (infoText) {
            infoText.textContent = `Slide ${currentSlide} dari ${totalSlides} (Maks. 6 produk per slide)`;
        }

        // Atur status tombol Sebelumnya & Selanjutnya
        const prevBtn = document.getElementById('prevSlideBtn');
        const nextBtn = document.getElementById('nextSlideBtn');
        if (prevBtn) prevBtn.disabled = (currentSlide === 1);
        if (nextBtn) nextBtn.disabled = (currentSlide === totalSlides);

        // Scroll halus ke atas katalog saat ganti slide
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Set status awal tombol
    document.addEventListener('DOMContentLoaded', () => {
        const prevBtn = document.getElementById('prevSlideBtn');
        if (prevBtn) prevBtn.disabled = true;
    });
</script>
@endsection