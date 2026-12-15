
@extends('layouts.dashboard')

@section('title', 'Tambah Buku')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Tambah Buku</h3>
        <p class="text-muted">
            Tambahkan koleksi buku baru ke perpustakaan.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.books.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row">

                    {{-- Judul Buku --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Judul Buku *</label>
                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="Masukkan judul buku">

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Penulis --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penulis *</label>
                        <input type="text"
                               name="author"
                               class="form-control @error('author') is-invalid @enderror"
                               value="{{ old('author') }}"
                               placeholder="Masukkan nama penulis">

                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori *</label>
                        <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">

                            <option value="">-- Pilih Kategori --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Penerbit --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penerbit</label>
                        <input type="text"
                               name="publisher"
                               class="form-control"
                               value="{{ old('publisher') }}"
                               placeholder="Masukkan nama penerbit">
                    </div>

                    {{-- Tahun Terbit --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number"
                               name="publication_year"
                               class="form-control"
                               value="{{ old('publication_year') }}"
                               placeholder="Contoh: 2024">
                    </div>

                    {{-- ISBN --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">ISBN</label>
                        <input type="text"
                               name="isbn"
                               class="form-control @error('isbn') is-invalid @enderror"
                               value="{{ old('isbn') }}"
                               placeholder="Masukkan ISBN buku">

                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Stok --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok Total *</label>
                        <input type="number"
                               name="stock_total"
                               min="1"
                               class="form-control @error('stock_total') is-invalid @enderror"
                               value="{{ old('stock_total', 1) }}">

                        @error('stock_total')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Cover --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cover Buku</label>
                        <input type="file"
                               name="cover"
                               accept="image/jpeg,image/png,image/webp"
                               class="form-control @error('cover') is-invalid @enderror">

                        <small class="text-muted">
                            Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                        </small>

                        @error('cover')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="col-12 mb-3">
                        <label class="form-label">Deskripsi Buku</label>
                        <textarea name="description"
                                  rows="4"
                                  class="form-control"
                                  placeholder="Masukkan deskripsi buku">{{ old('description') }}</textarea>
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.books.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Buku
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection
