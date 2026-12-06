@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">IDENTITAS BRAND</div>
        <h1 class="page-title">Kelola Profil Perusahaan</h1>
    </div>
</div>

<div class="card-panel">
    <form action="{{ route('admin.profile.update') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama Perusahaan</label>
            <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $profile->company_name ?? 'GlowSkin Official') }}" required>
        </div>

        <div class="form-group">
            <label>Tentang Kami (Deskripsi Perusahaan)</label>
            <textarea name="about" rows="4" class="form-control" required>{{ old('about', $profile->about ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label>Visi & Misi</label>
            <textarea name="vision_mission" rows="3" class="form-control">{{ old('vision_mission', $profile->vision_mission ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label>Alamat Kantor & Store</label>
            <input type="text" name="address" class="form-control" value="{{ old('address', $profile->address ?? '') }}" required>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>Email Resmi</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $profile->email ?? '') }}" required>
            </div>
            <div class="form-group">
                <label>Nomor Telepon / WhatsApp</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $profile->phone ?? '') }}" required>
            </div>
        </div>

        <button type="submit" class="btn btn-pink">Simpan Perubahan Profil</button>
    </form>
</div>
@endsection