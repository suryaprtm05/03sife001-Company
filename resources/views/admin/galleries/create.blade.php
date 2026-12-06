@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">DOKUMENTASI & PROMO</div>
        <h1 class="page-title">Tambah Foto Galeri</h1>
    </div>
</div>

<div class="card-panel">
    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid-2">
            <div class="form-group">
                <label>Judul Foto / Kegiatan</label>
                <input type="text" name="title" class="form-control" placeholder="Contoh: Klinik & Store GlowSkin Tangerang" value="{{ old('title') }}" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="category" class="form-control" placeholder="Contoh: Store, Event, Produk, Testimoni" value="{{ old('category') }}">
            </div>
        </div>

        <div class="form-group">
            <label>Keterangan Singkat</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Upload Foto Galeri</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-pink">Simpan Galeri</button>
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection