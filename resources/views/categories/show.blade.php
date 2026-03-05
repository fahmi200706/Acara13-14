@extends('layout')

@section('title', 'Detail Kategori')

@section('content')
<a href="/categories" class="btn btn-secondary mb-4">← Kembali</a>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informasi Kategori</h5>
            </div>
            <div class="card-body">
                <h4>{{ $category->name }}</h4>
                <p><strong>Deskripsi:</strong> {{ $category->description ?: 'Tidak ada' }}</p>
                <p><strong>Total Buku:</strong> <span class="badge bg-success">{{ $category->books->count() }}</span></p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">📚 Daftar Buku dalam Kategori "{{ $category->name }}"</h5>
            </div>
            <div class="card-body">
                {{-- 🔥 INI CONTOH PEMANGGILAN DATA RELASI ONE TO MANY --}}
                {{-- Kita panggil $category->books karena sudah didefinisikan relasi hasMany di Model --}}

                @if($category->books->count() > 0)
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Tahun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($category->books as $index => $book)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->year ?: '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-warning">
                        Belum ada buku dalam kategori ini.
                        <a href="/books/create">Tambah buku sekarang</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
