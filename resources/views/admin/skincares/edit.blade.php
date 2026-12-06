@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">KATALOG SKINCARE</div>
        <h1 class="page-title">Edit Produk Skincare</h1>
    </div>
</div>

<div class="card-panel">
    <form action="{{ route('admin.skincares.update', $skincare->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $skincare->nama_produk) }}" required>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $skincare->kategori) }}" required>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="{{ old('harga', $skincare->harga) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi Produk</label>
            <textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi', $skincare->deskripsi) }}</textarea>
        </div>

        <div class="form-group">
            <label>Gambar Produk (Kosongkan jika tidak ingin mengganti)</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-pink">Update Produk</button>
            <a href="{{ route('admin.skincares.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection