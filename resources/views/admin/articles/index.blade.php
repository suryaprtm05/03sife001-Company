@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">BEAUTY JOURNAL</div>
        <h1 class="page-title">Data Artikel & Tips Kecantikan</h1>
    </div>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-pink">+ Tambah Artikel</a>
</div>

<div class="card-panel">
    <table class="table-beauty">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Judul Artikel</th>
                <th>Isi Konten</th>
                <th>Penulis</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $index => $article)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" width="85" height="55" style="object-fit: cover; border-radius: 8px; border: 1px solid #e0f2fe;">
                    @else
                        <span style="color: #999; font-size: 0.82rem;">No Image</span>
                    @endif
                </td>
                <td style="font-weight: 700;">{{ $article->title }}</td>
                <td style="color: #666;">{{ Str::limit($article->content, 55) }}</td>
                <td><span class="badge-pill">{{ $article->author }}</span></td>
                <td style="white-space: nowrap;">
                    <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-edit">Edit</a>
                    <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 28px; color: #888;">Belum ada data artikel.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection