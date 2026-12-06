@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">OVERVIEW SISTEM</div>
        <h1 class="page-title">Admin Dashboard</h1>
    </div>
</div>

<p style="color: #666; margin-bottom: 24px;">Selamat datang kembali, <strong style="color: #0284c7;">{{ Auth::user()->name }}</strong>! Berikut adalah ringkasan data sistem <strong>GlowSkin Official</strong>:</p>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 20px;">
    <div class="card-panel" style="border-top: 4px solid #0284c7;">
        <div style="color: #888; font-size: 0.85rem; font-weight: 700; text-transform: uppercase;">Total Produk Skincare</div>
        <div style="font-size: 2.3rem; font-weight: 800; color: #0284c7; margin: 8px 0;">{{ $totalProduk }}</div>
        <a href="{{ route('admin.skincares.index') }}" style="font-size: 0.85rem; color: #075985; font-weight: 700; text-decoration: none;">Kelola Produk →</a>
    </div>

    <div class="card-panel" style="border-top: 4px solid #0ea5e9;">
        <div style="color: #888; font-size: 0.85rem; font-weight: 700; text-transform: uppercase;">Total Artikel / Berita</div>
        <div style="font-size: 2.3rem; font-weight: 800; color: #0ea5e9; margin: 8px 0;">{{ $totalArtikel }}</div>
        <a href="{{ route('admin.articles.index') }}" style="font-size: 0.85rem; color: #075985; font-weight: 700; text-decoration: none;">Kelola Artikel →</a>
    </div>

    <div class="card-panel" style="border-top: 4px solid #0284c7;">
    <div style="color: #888; font-size: 0.85rem; font-weight: 700; text-transform: uppercase;">Total Foto Galeri</div>
    <div style="font-size: 2.3rem; font-weight: 800; color: #0284c7; margin: 8px 0;">{{ \App\Models\Gallery::count() }}</div>
    <a href="{{ route('admin.galleries.index') }}" style="font-size: 0.85rem; color: #075985; font-weight: 700; text-decoration: none;">Kelola Galeri →</a>
</div>

    <div class="card-panel" style="border-top: 4px solid #075985;">
        <div style="color: #888; font-size: 0.85rem; font-weight: 700; text-transform: uppercase;">Total Pengguna (Admin)</div>
        <div style="font-size: 2.3rem; font-weight: 800; color: #075985; margin: 8px 0;">{{ $totalUser }}</div>
        <a href="{{ route('admin.users.index') }}" style="font-size: 0.85rem; color: #075985; font-weight: 700; text-decoration: none;">Kelola Users →</a>
    </div>
</div>
@endsection