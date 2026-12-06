@extends('layouts.app')

@section('content')
<style>
    .contact-header {
        text-align: center;
        margin-top: 38px;
        margin-bottom: 40px;
    }

    .contact-tag {
        color: #0284c7;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .contact-header h1 {
        font-size: 2.2rem;
        font-weight: 800;
        color: #222222;
        margin-bottom: 10px;
    }

    .contact-header p {
        color: #666666;
        max-width: 560px;
        margin: 0 auto;
        font-size: 0.96rem;
    }

    .contact-wrapper {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        gap: 32px;
        align-items: stretch;
    }

    .contact-info-card {
        background: linear-gradient(145deg, #38bdf8 0%, #0284c7 100%);
        color: #ffffff;
        border-radius: 18px;
        padding: 36px 30px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 14px 30px rgba(2, 132, 199, 0.2);
    }

    .contact-info-card h3 {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .contact-info-card > p {
        font-size: 0.92rem;
        opacity: 0.92;
        margin-bottom: 28px;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 22px;
    }

    .info-badge {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        flex-shrink: 0;
    }

    .info-label {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.85;
        margin-bottom: 2px;
    }

    .info-value {
        font-size: 0.98rem;
        font-weight: 600;
        line-height: 1.5;
    }

    .contact-form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 36px 32px;
        box-shadow: 0 8px 24px rgba(2, 132, 199, 0.05);
    }

    .contact-form-card h3 {
        font-size: 1.4rem;
        font-weight: 800;
        color: #222222;
        margin-bottom: 20px;
    }

    .form-group-beauty {
        margin-bottom: 18px;
    }

    .form-group-beauty label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: #444444;
        margin-bottom: 6px;
    }

    .form-control-beauty {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.95rem;
        font-family: inherit;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-control-beauty:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
    }

    .alert-sent {
        display: none;
        background-color: #f0f9ff;
        color: #075985;
        border: 1px solid #bae6fd;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 18px;
    }

    @media (max-width: 850px) {
        .contact-wrapper {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="contact-header">
    <div class="contact-tag">GET IN TOUCH</div>
    <h1>Hubungi {{ $profile->company_name ?? 'GlowSkin Official' }}</h1>
    <p>Punya pertanyaan seputar kecocokan produk skincare, pemesanan, atau kerja sama? Tim beauty advisor kami siap membantu Anda.</p>
</div>

<div class="contact-wrapper">
    <!-- Kolom Kiri: Info Kontak dari Database -->
    <div class="contact-info-card">
        <div>
            <h3>Informasi Kontak</h3>
            <p>Silakan kunjungi atau hubungi kami langsung melalui saluran resmi di bawah ini:</p>

            <div class="info-item">
                <div class="info-badge">⚲</div>
                <div>
                    <div class="info-label">Alamat Kantor & Store</div>
                    <div class="info-value">{{ $profile->address ?? 'Tangerang, Banten, Indonesia' }}</div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-badge">✉</div>
                <div>
                    <div class="info-label">Email Resmi</div>
                    <div class="info-value">{{ $profile->email ?? 'info@glowskin.com' }}</div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-badge">☎</div>
                <div>
                    <div class="info-label">Telepon / WhatsApp</div>
                    <div class="info-value">{{ $profile->phone ?? '0812-3456-7890' }}</div>
                </div>
            </div>
        </div>

        <div style="border-top: 1px solid rgba(255,255,255,0.25); padding-top: 18px; font-size: 0.85rem; opacity: 0.9;">
            Jam Operasional: Senin – Sabtu, 09.00 – 17.00 WIB
        </div>
    </div>

    <!-- Kolom Kanan: Form Kirim Pesan -->
    <div class="contact-form-card">
        <h3>Kirim Pesan & Konsultasi</h3>

        <div class="alert-sent" id="contactAlert">
            Terima kasih! Pesan Anda telah diterima oleh tim {{ $profile->company_name ?? 'GlowSkin Official' }}.
        </div>

        <form id="contactForm" onsubmit="handleContactSubmit(event)">
            <div class="form-group-beauty">
                <label>Nama Lengkap</label>
                <input type="text" class="form-control-beauty" placeholder="Masukkan nama Anda" required>
            </div>
            <div class="form-group-beauty">
                <label>Alamat Email</label>
                <input type="email" class="form-control-beauty" placeholder="nama@email.com" required>
            </div>
            <div class="form-group-beauty">
                <label>Subjek</label>
                <input type="text" class="form-control-beauty" placeholder="Contoh: Konsultasi Jenis Kulit / Pemesanan" required>
            </div>
            <div class="form-group-beauty">
                <label>Pesan Anda</label>
                <textarea rows="4" class="form-control-beauty" placeholder="Tuliskan pertanyaan atau pesan Anda di sini..." required></textarea>
            </div>
            <button type="submit" class="btn-pink" style="width: 100%; text-align: center;">Kirim Pesan Sekarang</button>
        </form>
    </div>
</div>

<script>
    function handleContactSubmit(e) {
        e.preventDefault();
        document.getElementById('contactAlert').style.display = 'block';
        document.getElementById('contactForm').reset();
    }
</script>
@endsection