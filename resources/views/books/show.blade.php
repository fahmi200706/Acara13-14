@extends('layout')

@section('title', 'Detail Buku')

@section('content')
<a href="/books" class="btn btn-secondary mb-4">← Kembali</a>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Detail Buku</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h2>{{ $book->title }}</h2>
                <h5 class="text-muted">Penulis: {{ $book->author }}</h5>
                <hr>
                <p><strong>Tahun Terbit:</strong> {{ $book->year ?: 'Tidak diketahui' }}</p>

                {{-- 🔥 MENAMPILKAN DATA KATEGORI DARI RELASI --}}
                <p><strong>Kategori:</strong>
                    <a href="/categories/{{ $book->category->id }}" class="badge bg-info">
                        {{ $book->category->name }}
                    </a>
                </p>
            </div>
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6>Info Kategori:</h6>
                        <p><strong>Nama:</strong> {{ $book->category->name }}</p>
                        <p><strong>Deskripsi:</strong> {{ $book->category->description ?: '-' }}</p>
                        <p><strong>Total Buku:</strong> {{ $book->category->books->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
