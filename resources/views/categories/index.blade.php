@extends('layout')

@section('title', 'Daftar Kategori')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h1>Daftar Kategori</h1>
    <a href="/categories/create" class="btn btn-primary">Tambah Kategori</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $index => $category)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->description ?: '-' }}</td>
            <td>
                <a href="/categories/{{ $category->id }}" class="btn btn-sm btn-info">Detail</a>
                <a href="/categories/{{ $category->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                <form action="/categories/{{ $category->id }}" method="POST" style="display:inline">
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
