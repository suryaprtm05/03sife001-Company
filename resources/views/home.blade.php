@extends('layouts.app')

@section('content')
<div class="p-5 text-center my-5">
    <h1 class="display-5 mb-3">Selamat Datang di GlowSkin Official</h1>
    <p class="fs-5 text-muted mb-4">Solusi terpercaya untuk kesehatan, kecantikan, dan perawatan kulit wajah Anda.</p>
    <a href="{{ route('products') }}" class="btn btn-primary btn-lg">Lihat Katalog Produk</a>
</div>
@endsection