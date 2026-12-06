@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">DOKUMENTASI & PROMO</div>
        <h1 class="page-title">Data Galeri GlowSkin</h1>
    </div>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-pink">+ Tambah Foto Galeri</a>
</div>

<div class="card-panel">
    <table class="table-beauty">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Judul Kegiatan / Promo</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($galleries as $index => $gallery)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <img src="{{ asset('storage/' . $gallery->image) }}" width="90" height="60" style="object-fit: cover; border-radius: 8px; border: 1px solid #e0f2fe;">
                </td>
                <td style="font-weight: 700;">{{ $gallery->title }}</td>
                <td><span class="badge-pill">{{ $gallery->category ?? 'Umum' }}</span></td>
                <td style="color: #666;">{{ Str::limit($gallery->description, 50) ?? '-' }}</td>
                <td style="white-space: nowrap;">
                    <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="btn btn-edit">Edit</a>
                    <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 28px; color: #888;">Belum ada data foto galeri.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection