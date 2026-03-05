@extends('layout')

@section('title', 'Tambah Buku')

@section('content')
<a href="/books" class="btn btn-secondary mb-4">← Kembali</a>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Tambah Buku</h4>
    </div>
    <div class="card-body">
        <form action="/books" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" class="form-control" name="title" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Penulis</label>
                <input type="text" class="form-control" name="author" value="{{ old('author') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun</label>
                <input type="number" class="form-control" name="year" value="{{ old('year') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select class="form-control" name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
