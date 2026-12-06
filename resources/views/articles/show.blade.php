@extends('layouts.app')

@section('content')
<div class="bg-white p-4 p-md-5 rounded shadow-sm my-4">
    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mb-4">← Kembali ke Beranda</a>

    <h1 class="fw-bold mb-2">{{ $article->title }}</h1>
    <p class="text-muted small mb-4">
        Ditulis oleh <strong>{{ $article->author }}</strong> pada {{ $article->created_at->format('d M Y') }}
    </p>

    @if($article->image)
        <div class="mb-4 text-center">
            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="img-fluid rounded" style="max-height: 450px; object-fit: cover;">
        </div>
    @endif

    <div class="fs-5 text-dark" style="line-height: 1.8; white-space: pre-line;">
        {{ $article->content }}
    </div>
</div>
@endsection