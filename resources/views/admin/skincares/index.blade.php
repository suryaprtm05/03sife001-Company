@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">KATALOG SKINCARE</div>
        <h1 class="page-title">Data Produk Skincare</h1>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.skincares.create') }}" class="btn btn-pink">+ Tambah Produk</a>
        <a href="{{ route('admin.skincares.pdf') }}" target="_blank" class="btn btn-pdf">Cetak PDF</a>
    </div>
</div>

<div class="card-panel">
    <table class="table-beauty">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($skincares as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    @if($item->gambar)
                        <img src="{{ str_starts_with($item->gambar, 'images/') ? asset($item->gambar) : asset('storage/' . $item->gambar) }}" width="68" height="68" style="object-fit: cover; border-radius: 10px; border: 1px solid #e0f2fe;">
                    @else
                        <span style="color: #999; font-size: 0.82rem;">No Image</span>
                    @endif
                </td>
                <td style="font-weight: 700;">{{ $item->nama_produk }}</td>
                <td><span class="badge-pill">{{ $item->kategori }}</span></td>
                <td style="font-weight: 700; color: #0284c7; white-space: nowrap;">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td style="color: #666;">{{ Str::limit($item->deskripsi, 50) }}</td>
                <td style="white-space: nowrap;">
                    <a href="{{ route('admin.skincares.edit', $item->id) }}" class="btn btn-edit">Edit</a>
                    <form action="{{ route('admin.skincares.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 28px; color: #888;">Belum ada data produk skincare.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection