@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">MANAJEMEN AKSES</div>
        <h1 class="page-title">Data Users Administrator</h1>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-pink">+ Tambah User</a>
</div>

<div class="card-panel">
    <table class="table-beauty">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="font-weight: 700;">{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone ?? '-' }}</td>
                <td>{{ $user->address ?? '-' }}</td>
                <td><span class="badge-pill">{{ $user->role }}</span></td>
                <td style="white-space: nowrap;">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-edit">Edit</a>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 28px; color: #888;">Belum ada data user.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection