@extends('layouts.app')

@section('content')
<div class="my-4">
    <!-- Tombol Kembali ke Katalog -->
    <a href="{{ route('products') }}" class="btn btn-secondary mb-4" style="background-color: #6c757d; color: #fff;">
        &larr; Kembali ke Katalog
    </a>

    <!-- Card Detail Produk -->
    <div class="p-4" style="background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
        <div class="row align-items-center">
            <!-- Gambar Produk -->
            <div class="col-md-6 text-center">
                <img src="{{ asset($skincare->gambar) }}" alt="{{ $skincare->nama_produk }}" class="img-fluid rounded-3" style="max-height: 400px; width: 100%; object-fit: cover; border-radius: 12px;">
            </div>

            <!-- Informasi Produk -->
            <div class="col-md-6">
                <div class="mb-3 mt-3 mt-md-0">
                    <span class="badge bg-primary" style="font-size: 0.85rem; padding: 6px 14px;">{{ $skincare->kategori }}</span>
                    <span class="badge bg-secondary" style="font-size: 0.85rem; padding: 6px 14px;">{{ $skincare->merek }}</span>
                </div>

                <h2 class="fw-bold text-dark mb-2" style="font-size: 2rem;">{{ $skincare->nama_produk }}</h2>

                <div class="my-3">
                    <span class="text-muted small d-block">Harga Produk:</span>
                    <span class="text-success fw-bold" style="font-size: 1.8rem; color: #198754;">Rp {{ number_format($skincare->harga, 0, ',', '.') }}</span>
                </div>

                <hr style="border-top: 1px solid #e9ecef; margin: 20px 0;">

                <div class="mb-4">
                    <h5 class="fw-bold text-dark mb-2">Deskripsi Produk:</h5>
                    <p class="text-muted" style="line-height: 1.8; font-size: 1rem;">{{ $skincare->deskripsi }}</p>
                </div>

                <a href="{{ route('products') }}" class="btn btn-primary btn-lg" style="width: 100%; display: block;">
                    Kembali ke Katalog Produk
                </a>
            </div>
        </div>
    </div>
</div>
@endsection