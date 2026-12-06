@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">BEAUTY JOURNAL</div>
        <h1 class="page-title">Tambah Artikel Baru</h1>
    </div>
</div>

<div class="card-panel">
    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Judul Artikel</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="form-group">
            <label>Isi Konten</label>
            <textarea name="content" rows="7" class="form-control" required>{{ old('content') }}</textarea>
        </div>

        <div class="form-group">
            <label>Gambar Sampul Artikel</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-pink">Terbitkan Artikel</button>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection