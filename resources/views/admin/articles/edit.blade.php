@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">BEAUTY JOURNAL</div>
        <h1 class="page-title">Edit Artikel</h1>
    </div>
</div>

<div class="card-panel">
    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Judul Artikel</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}" required>
        </div>

        <div class="form-group">
            <label>Isi Konten</label>
            <textarea name="content" rows="7" class="form-control" required>{{ old('content', $article->content) }}</textarea>
        </div>

        <div class="form-group">
            <label>Gambar Sampul (Kosongkan jika tidak ingin mengganti)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-pink">Update Artikel</button>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection