@extends('layout')

@section('title', 'Daftar Buku')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h1>Daftar Buku</h1>
    <a href="/books/create" class="btn btn-primary">Tambah Buku</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $index => $book)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->year ?: '-' }}</td>
            <td>
                {{-- 🔥 PANGGIL DATA KATEGORI DARI RELASI --}}
                <span class="badge bg-primary">{{ $book->category->name }}</span>
            </td>
            <td>
                <a href="/books/{{ $book->id }}" class="btn btn-sm btn-info">Detail</a>
                <a href="/books/{{ $book->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                <form action="/books/{{ $book->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
