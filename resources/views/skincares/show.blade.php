@extends('layouts.app')

@section('content')
<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 36px; margin-top: 36px; box-shadow: 0 10px 30px rgba(2, 132, 199, 0.06);">
    <a href="{{ route('products') }}" style="display: inline-block; margin-bottom: 24px; color: #0284c7; text-decoration: none; font-weight: 700; font-size: 0.9rem;">
        ← Kembali ke Katalog Produk
    </a>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 36px; align-items: center;">
        <div style="background: #f8fafc; border-radius: 14px; overflow: hidden; text-align: center;">
            @if($skincare->gambar)
                <img src="{{ str_starts_with($skincare->gambar, 'images/') ? asset($skincare->gambar) : asset('storage/' . $skincare->gambar) }}" alt="{{ $skincare->nama_produk }}" style="width: 100%; max-height: 380px; object-fit: cover; display: block;">
            @else
                <div style="padding: 80px 20px; color: #0284c7; font-weight: 700;">No Image Available</div>
            @endif
        </div>

        <div>
            <span style="display: inline-block; background: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd; padding: 5px 14px; border-radius: 20px; font-size: 0.78rem; font-weight: 700; text-transform: uppercase; margin-bottom: 12px;">
                {{ $skincare->kategori }}
            </span>
            <h1 style="font-size: 2rem; font-weight: 800; color: #222; margin-bottom: 10px;">{{ $skincare->nama_produk }}</h1>
            <div style="font-size: 1.5rem; font-weight: 800; color: #0284c7; margin-bottom: 20px;">
                Rp {{ number_format($skincare->harga, 0, ',', '.') }}
            </div>
            <p style="color: #555; font-size: 0.98rem; line-height: 1.75; white-space: pre-line; margin-bottom: 28px;">
                {{ $skincare->deskripsi }}
            </p>
            <a href="{{ route('contact') }}" class="btn-pink">Hubungi Kami untuk Pemesanan</a>
        </div>
    </div>
</div>
@endsection