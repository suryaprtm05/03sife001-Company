@extends('layouts.app')

@section('content')
<div class="text-center mb-4">
    <h2 class="fw-bold text-uppercase">Katalog Produk Skincare</h2>
    <p class="text-muted">Menampilkan 6 produk per slide</p>
</div>

<!-- Container Slider Produk -->
<div id="productCarousel">
    <div class="carousel-inner">
        @foreach ($skincares->chunk(6) as $chunkIndex => $chunk)
            <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                <div class="row">
                    @foreach ($chunk as $item)
                        <div class="col-lg-4">
                            <div class="card">
                                <img src="{{ asset($item->gambar) }}" class="card-img-top" alt="{{ $item->nama_produk }}">
                                <div class="card-body">
                                    <div>
                                        <span class="badge bg-primary">{{ $item->kategori }}</span>
                                        <span class="badge bg-secondary">{{ $item->merek }}</span>
                                    </div>
                                    <h5 class="card-title">{{ $item->nama_produk }}</h5>
                                    <p class="card-text">{{ $item->deskripsi }}</p>
                                    
                                    <div class="border-top mb-3">
                                        <span class="text-muted" style="font-size: 0.85rem;">Harga:</span>
                                        <span class="text-success">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                    </div>

                                    <!-- Tombol Lihat Detail -->
                                    <a href="{{ route('products.show', $item->id) }}" class="btn btn-primary" style="width: 100%; padding: 8px 0;">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Tombol Navigasi Slide Offline -->
    <div class="carousel-nav">
        <button class="btn-slide" onclick="moveSlide(-1)">❮ Sebelum</button>
        <span id="pageInfo" class="page-info">Slide 1 dari {{ ceil($skincares->count() / 6) }}</span>
        <button class="btn-slide" onclick="moveSlide(1)">Selanjutnya ❯</button>
    </div>
</div>
@endsection