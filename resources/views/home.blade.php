@extends('layouts.app')

@section('content')
@php
    $resolveImageUrl = function (?string $path, ?string $fallback = null): ?string {
        if (!$path) {
            return $fallback;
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

    $heroProduct = (isset($skincares) && $skincares->count() > 0) ? $skincares->first() : null;
    $heroImageUrl = $heroProduct ? $resolveImageUrl($heroProduct->gambar, asset('images/FotoProduk1.jpg')) : null;
@endphp

<style>
    /* 1. HERO BANNER */
    .hero-banner {
        background: linear-gradient(120deg, #0369a1 0%, #0284c7 55%, #38bdf8 100%);
        border-radius: 16px;
        padding: 60px 6%;
        margin-top: 24px;
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        align-items: center;
        gap: 30px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(2, 132, 199, 0.22);
    }

    .hero-banner::before {
        content: "";
        position: absolute;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(255,255,255,0.28) 0%, rgba(255,255,255,0) 70%);
        right: 8%;
        top: 50%;
        transform: translateY(-50%);
        border-radius: 50%;
        pointer-events: none;
    }

    .hero-subtitle {
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        margin-bottom: 12px;
        opacity: 0.95;
    }

    .hero-title {
        font-size: 2.8rem;
        font-weight: 800;
        line-height: 1.15;
        margin-bottom: 18px;
    }

    .hero-desc {
        font-size: 0.98rem;
        line-height: 1.7;
        margin-bottom: 28px;
        max-width: 480px;
        color: rgba(255, 255, 255, 0.92);
    }

    .hero-visual {
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    .hero-showcase-card {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 24px;
        padding: 24px;
        text-align: center;
        width: 100%;
        max-width: 300px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .hero-showcase-card img {
        width: 100%;
        height: 230px;
        object-fit: cover;
        border-radius: 16px;
        margin-bottom: 12px;
        background: #fff;
    }

    /* 2. SECTION OUR PRODUCTS ARE */
    .products-showcase-section {
        margin-top: 70px;
        display: grid;
        grid-template-columns: 1.5fr 0.85fr;
        gap: 36px;
        align-items: stretch;
    }

    .section-tag {
        color: #0284c7;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .section-heading {
        font-size: 2rem;
        font-weight: 800;
        color: #222222;
        margin-bottom: 14px;
        text-transform: uppercase;
    }

    .section-text {
        color: #666666;
        font-size: 0.95rem;
        margin-bottom: 28px;
        max-width: 580px;
    }

    .mini-product-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }

    .mini-product-card {
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #f1f1f1;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
    }

    .mini-product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(2, 132, 199, 0.12);
    }

    .mini-product-card img {
        width: 100%;
        height: 155px;
        object-fit: cover;
        background-color: #f8fafc;
    }

    .mini-product-info {
        padding: 12px;
    }

    .mini-product-info h4 {
        font-size: 0.92rem;
        font-weight: 700;
        color: #222;
        margin-bottom: 4px;
    }

    .mini-product-info span {
        font-size: 0.85rem;
        font-weight: 700;
        color: #0284c7;
    }

    /* Banner Kanan Vertikal */
    .vertical-promo-card {
        background: linear-gradient(180deg, #e0f2fe 0%, #bae6fd 100%);
        border-radius: 18px;
        padding: 36px 28px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: center;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(2, 132, 199, 0.1);
    }

    .vertical-promo-card h3 {
        font-family: Georgia, serif;
        font-size: 1.8rem;
        letter-spacing: 3px;
        color: #075985;
        margin-bottom: 6px;
    }

    .vertical-promo-card p {
        color: #0369a1;
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .promo-bottle-illustration {
        width: 150px;
        height: 210px;
        background: linear-gradient(135deg, #0284c7, #38bdf8);
        border-radius: 28px 28px 12px 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-family: Georgia, serif;
        font-weight: 700;
        letter-spacing: 2px;
        writing-mode: vertical-rl;
        text-orientation: mixed;
        box-shadow: 0 15px 30px rgba(2, 132, 199, 0.25);
        margin: 15px 0 25px 0;
        border: 3px solid rgba(255,255,255,0.6);
    }

    /* 3. SECTION ARTIKEL TERBARU */
    .articles-section {
        margin-top: 80px;
    }

    .articles-header {
        text-align: center;
        margin-bottom: 36px;
    }

    .articles-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
    }

    .article-card {
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #f2f2f2;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease;
    }

    .article-card:hover {
        transform: translateY(-4px);
    }

    .article-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: #f0f9ff;
    }

    .article-body {
        padding: 22px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .article-meta {
        font-size: 0.8rem;
        color: #0284c7;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .article-title {
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .article-title a {
        text-decoration: none;
        color: #222222;
    }

    .article-title a:hover {
        color: #0284c7;
    }

    .article-excerpt {
        font-size: 0.9rem;
        color: #666666;
        margin-bottom: 18px;
        flex: 1;
    }

    .read-more-link {
        color: #0284c7;
        font-weight: 700;
        font-size: 0.88rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .read-more-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 900px) {
        .hero-banner,
        .products-showcase-section {
            grid-template-columns: 1fr;
        }
        .hero-title {
            font-size: 2.1rem;
        }
        .mini-product-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- 1. HERO BANNER -->
<section class="hero-banner">
    <div class="hero-content">
        <div class="hero-subtitle">TODAY'S BEST DEAL</div>
        <h1 class="hero-title">Most Essential Skin Care Products</h1>
        <p class="hero-desc">
            {{ $profile->about ?? 'Solusi terpercaya untuk kesehatan, kecantikan, dan perawatan kulit wajah Anda dengan formula alami terbaik dari ' . ($profile->company_name ?? 'GlowSkin Official') . '.' }}
        </p>
        <a href="{{ route('products') }}" class="btn-pink">Lihat Katalog</a>
    </div>

    <div class="hero-visual">
        <div class="hero-showcase-card">
            @if($heroProduct && $heroImageUrl)
                <img src="{{ $heroImageUrl }}" alt="{{ $heroProduct->nama_produk ?? 'Featured Skincare' }}">
                <div style="font-weight: 700; font-size: 1rem;">{{ $heroProduct->nama_produk ?? 'GlowSkin' }}</div>
                <div style="font-size: 0.85rem; opacity: 0.9;">Best Seller Formula</div>
            @else
                <div style="height: 200px; display: flex; align-items: center; justify-content: center; font-family: Georgia, serif; font-size: 1.5rem; font-weight: 700;">
                    ✨ {{ $profile->company_name ?? 'GlowSkin' }}
                </div>
            @endif
        </div>
    </div>
</section>

<!-- 2. SECTION OUR PRODUCTS ARE -->
<section class="products-showcase-section">
    <div>
        <div class="section-tag">GAME-CHANGING SKIN CARES</div>
        <h2 class="section-heading">OUR PRODUCTS ARE</h2>
        <p class="section-text">
            Diformulasikan khusus menggunakan bahan aktif pilihan yang lembut di kulit, bebas paraben, teruji secara dermatologis, dan cocok untuk perawatan harian kulit sehat bercahaya.
        </p>

        @if(isset($skincares) && $skincares->count() > 0)
            <div class="mini-product-grid">
                @foreach($skincares as $item)
                @php
                    $productImg = $resolveImageUrl($item->gambar, "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='150' fill='%23fce4ec'%3E%3Crect width='200' height='150'/%3E%3C/svg%3E");
                @endphp
                <a href="{{ route('products.show', $item->id) }}" class="mini-product-card">
                    <img src="{{ $productImg }}" alt="{{ $item->nama_produk }}">
                    <div class="mini-product-info">
                        <h4>{{ Str::limit($item->nama_produk, 22) }}</h4>
                        <span>Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                    </div>
                </a>
                @endforeach
            </div>
        @else
            <p style="color: #888;">Belum ada produk yang ditambahkan.</p>
        @endif
    </div>

    <!-- Banner Vertikal Kanan -->
    <div class="vertical-promo-card">
        <div>
            <h3>{{ strtoupper($profile->company_name ?? 'GLOWSKIN') }}</h3>
            <p>Pure Hydration & Skincare</p>
        </div>
        <div class="promo-bottle-illustration">
            ESSENTIAL CARE
        </div>
        <a href="{{ route('products') }}" class="btn-pink">Semua Produk</a>
    </div>
</section>

<!-- 3. SECTION ARTIKEL / BERITA TERBARU -->
<section class="articles-section">
    <div class="articles-header">
        <div class="section-tag">BEAUTY JOURNAL & TIPS</div>
        <h2 class="section-heading">Artikel & Tips Kecantikan</h2>
    </div>

    @if(isset($articles) && $articles->count() > 0)
        <div class="articles-grid">
            @foreach($articles as $article)
            @php
                $articleImg = $resolveImageUrl($article->image);
            @endphp
            <article class="article-card">
                @if($articleImg)
                    <a href="{{ route('articles.show', $article->id) }}">
                        <img src="{{ $articleImg }}" alt="{{ $article->title }}">
                    </a>
                @endif
                <div class="article-body">
                    <div class="article-meta">
                        Oleh {{ $article->author }} • {{ $article->created_at->format('d M Y') }}
                    </div>
                    <h3 class="article-title">
                        <a href="{{ route('articles.show', $article->id) }}">{{ $article->title }}</a>
                    </h3>
                    <p class="article-excerpt">{{ Str::limit($article->content, 115) }}</p>
                    <a href="{{ route('articles.show', $article->id) }}" class="read-more-link">
                        Baca Selengkapnya →
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    @else
        <p style="text-align: center; color: #888;">Belum ada artikel yang dipublikasikan.</p>
    @endif
</section>

@if(isset($galleries) && $galleries->count() > 0)
<section id="galeri" style="margin: 56px 0 30px; scroll-margin-top: 90px;">
    <div style="text-align: center; margin-bottom: 28px;">
        <span style="color: #0284c7; font-size: 0.78rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">GALERI & AKTIVITAS</span>
        <h2 style="font-size: 1.8rem; font-weight: 800; color: #1e293b; margin-top: 4px;">Galeri GlowSkin Official</h2>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
        @foreach($galleries as $item)
        @php
            $galleryImg = $resolveImageUrl($item->image, asset('images/FotoLab.jpg'));
        @endphp
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);">
            <img src="{{ $galleryImg }}" alt="{{ $item->title }}" style="width: 100%; height: 200px; object-fit: cover;">
            <div style="padding: 16px;">
                <span style="display: inline-block; background: #f0f9ff; color: #0284c7; font-size: 0.75rem; font-weight: 700; padding: 3px 10px; border-radius: 12px; margin-bottom: 6px;">{{ $item->category ?? 'Galeri' }}</span>
                <h3 style="font-size: 1.05rem; font-weight: 700; color: #1e293b; margin-bottom: 4px;">{{ $item->title }}</h3>
                @if($item->description)
                    <p style="font-size: 0.88rem; color: #64748b; line-height: 1.5;">{{ $item->description }}</p>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif
@endsection