@extends('layout')

@section('title', 'Tambah Kategori')

@section('content')
<a href="/categories" class="btn btn-secondary mb-4">← Kembali</a>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Tambah Kategori Baru</h4>
    </div>
    <div class="card-body">
        <form action="/categories" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('name') is-invalid @enderror"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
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
                          rows="4">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
