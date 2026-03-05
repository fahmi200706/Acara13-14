@extends('layout')

@section('title', 'Edit Buku')

@section('content')
<div class="mb-4">
    <a href="/books" class="btn btn-secondary">← Kembali ke Daftar Buku</a>
</div>

<div class="card">
    <div class="card-header bg-warning">
        <h4 class="mb-0">✏️ Edit Buku</h4>
    </div>
    <div class="card-body">
        <form action="/books/{{ $book->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('title') is-invalid @enderror"
                       id="title"
                       name="title"
                       value="{{ old('title', $book->title) }}"
                       required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="author" class="form-label">Penulis <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('author') is-invalid @enderror"
                       id="author"
                       name="author"
                       value="{{ old('author', $book->author) }}"
                       required>
                @error('author')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="year" class="form-label">Tahun Terbit</label>
                <input type="number"
                       class="form-control @error('year') is-invalid @enderror"
                       id="year"
                       name="year"
                       value="{{ old('year', $book->year) }}"
                       min="1900"
                       max="{{ date('Y') }}">
                @error('year')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                <select class="form-control @error('category_id') is-invalid @enderror"
                        id="category_id"
                        name="category_id"
                        required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-warning">Update Buku</button>
        </form>
    </div>
</div>
@endsection
