@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">DOKUMENTASI & PROMO</div>
        <h1 class="page-title">Edit Foto Galeri</h1>
    </div>
</div>

<div class="card-panel">
    <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-grid-2">
            <div class="form-group">
                <label>Judul Foto / Kegiatan</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $gallery->title) }}" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="category" class="form-control" value="{{ old('category', $gallery->category) }}">
            </div>
        </div>

        <div class="form-group">
            <label>Keterangan Singkat</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description', $gallery->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Foto Saat Ini</label><br>
            <img src="{{ asset('storage/' . $gallery->image) }}" width="160" style="border-radius: 10px; border: 1px solid #cbd5e1; margin-bottom: 10px;">
        </div>

        <div class="form-group">
            <label>Ganti Foto (Kosongkan jika tidak ingin mengganti)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-pink">Update Galeri</button>
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection