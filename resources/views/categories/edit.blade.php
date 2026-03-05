@extends('layout')

@section('title', 'Edit Kategori')

@section('content')
<div class="mb-4">
    <a href="/categories" class="btn btn-secondary">← Kembali ke Daftar Kategori</a>
</div>

<div class="card">
    <div class="card-header bg-warning">
        <h4 class="mb-0">✏️ Edit Kategori</h4>
    </div>
    <div class="card-body">
        <form action="/categories/{{ $category->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('name') is-invalid @enderror"
                       id="name"
                       name="name"
                       value="{{ old('name', $category->name) }}"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('description') is-invalid @enderror"
                          id="description"
                          name="description"
                          rows="4">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-warning">Update Kategori</button>
        </form>
    </div>
</div>
@endsection
