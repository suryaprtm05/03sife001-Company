@extends('layouts.app')

@section('content')
<style>
    .about-hero {
        background: linear-gradient(120deg, #0369a1 0%, #0284c7 55%, #38bdf8 100%);
        border-radius: 18px;
        padding: 50px 6%;
        margin-top: 28px;
        color: #ffffff;
        text-align: center;
        box-shadow: 0 12px 30px rgba(2, 132, 199, 0.15);
    }

    .about-tag {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        margin-bottom: 10px;
        opacity: 0.95;
    }

    .about-hero h1 {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .about-hero p {
        max-width: 620px;
        margin: 0 auto;
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.95);
    }

    .about-story-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 36px;
        margin-top: 48px;
        align-items: center;
    }

    .story-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 36px;
        box-shadow: 0 8px 24px rgba(2, 132, 199, 0.05);
    }

    .section-eyebrow {
        color: #0284c7;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .story-card h2 {
        font-size: 1.75rem;
        font-weight: 800;
        color: #222222;
        margin-bottom: 16px;
    }

    .story-text {
        color: #555555;
        font-size: 0.98rem;
        line-height: 1.8;
        white-space: pre-line;
    }

    .vision-box {
        background: linear-gradient(180deg, #f0f9ff 0%, #e0f2fe 100%);
        border: 1px solid #bae6fd;
        border-radius: 18px;
        padding: 36px 28px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .vision-box h3 {
        font-family: Georgia, serif;
        font-size: 1.5rem;
        color: #075985;
        margin-bottom: 14px;
    }

    .vision-box p {
        color: #0c4a6e;
        font-size: 0.95rem;
        line-height: 1.75;
        white-space: pre-line;
    }

    .pillars-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin-top: 44px;
    }

    .pillar-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 28px 24px;
        text-align: center;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.03);
        transition: transform 0.25s ease;
    }

    .pillar-card:hover {
        transform: translateY(-5px);
    }

    .pillar-icon {
        width: 54px;
        height: 54px;
        background-color: #f0f9ff;
        color: #0284c7;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 14px;
        border: 1px solid #bae6fd;
    }

    .pillar-card h4 {
        font-size: 1.08rem;
        font-weight: 700;
        color: #222222;
        margin-bottom: 8px;
    }

    .pillar-card p {
        font-size: 0.88rem;
        color: #666666;
        line-height: 1.6;
    }

    @media (max-width: 850px) {
        .about-story-grid,
        .pillars-grid {
            grid-template-columns: 1fr;
        }
        .about-hero h1 {
            font-size: 1.9rem;
        }
    }
</style>

<!-- Banner Atas -->
<section class="about-hero">
    <div class="about-tag">OUR STORY & PHILOSOPHY</div>
    <h1>Tentang {{ $profile->company_name ?? 'GlowSkin Official' }}</h1>
    <p>Menghadirkan rangkaian perawatan kulit modern dengan bahan aktif pilihan untuk kulit sehat, lembap, dan bercahaya alami setiap hari.</p>
</section>

<!-- Profil & Visi Misi -->
<section class="about-story-grid">
    <div class="story-card">
        <div class="section-eyebrow">WHO WE ARE</div>
        <h2>Mengenal Lebih Dekat {{ $profile->company_name ?? 'GlowSkin Official' }}</h2>
        <div class="story-text">{{ $profile->about ?? 'GlowSkin Official adalah perusahaan yang bergerak di bidang perawatan kulit dan kecantikan dengan produk berkualitas tinggi yang diformulasikan aman untuk berbagai jenis kulit tropis.' }}</div>
        <div style="margin-top: 26px;">
            <a href="{{ route('products') }}" class="btn-pink">Jelajahi Produk Kami</a>
        </div>
    </div>

    <div class="vision-box">
        <div class="section-eyebrow">OUR COMMITMENT</div>
        <h3>Visi & Misi Perusahaan</h3>
        <p>{{ !empty($profile->vision_mission) ?$profile->vision_mission : 'Menjadi brand skincare lokal terpercaya yang mengutamakan keamanan, kualitas bahan alami, dan inovasi berkelanjutan untuk meningkatkan kepercayaan diri setiap individu.' }}</p>
    </div>
</section>

<!-- 3 Keunggulan Produk -->
<section class="pillars-grid">
    <div class="pillar-card">
        <div class="pillar-icon">✨</div>
        <h4>Bahan Aktif Pilihan</h4>
        <p>Menggunakan ekstrak alami dan bahan aktif teruji seperti Niacinamide, Panthenol, dan Hyaluronic Acid.</p>
    </div>
    <div class="pillar-card">
        <div class="pillar-icon">♥</div>
        <h4>Lembut & Aman di Kulit</h4>
        <p>Diformulasikan tanpa paraben dan iritan berlebih sehingga nyaman digunakan untuk rutinitas harian.</p>
    </div>
    <div class="pillar-card">
        <div class="pillar-icon">★</div>
        <h4>Kualitas Terstandarisasi</h4>
        <p>Setiap produk melewati proses uji kualitas ketat demi menjaga efektivitas dan kepuasan pelanggan.</p>
    </div>
</section>
@endsection