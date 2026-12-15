
@extends('layouts.dashboard')

@section('title', 'Edit Buku')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Edit Buku</h3>
        <p class="text-muted">Perbarui informasi koleksi buku.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.books.update', $book->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Judul Buku *</label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $book->title) }}">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penulis *</label>
                        <input type="text" name="author"
                               class="form-control @error('author') is-invalid @enderror"
                               value="{{ old('author', $book->author) }}">
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori *</label>
                        <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">

                            <option value="">-- Pilih Kategori --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="publisher"
                               class="form-control"
                               value="{{ old('publisher', $book->publisher) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="publication_year"
                               class="form-control"
                               value="{{ old('publication_year', $book->publication_year) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn"
                               class="form-control @error('isbn') is-invalid @enderror"
                               value="{{ old('isbn', $book->isbn) }}">
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok Total *</label>
                        <input type="number" name="stock_total" min="1"
                               class="form-control @error('stock_total') is-invalid @enderror"
                               value="{{ old('stock_total', $book->stock_total) }}">
                        @error('stock_total')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Stok tersedia akan disesuaikan otomatis.
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cover Buku</label>

                        @if($book->cover)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $book->cover) }}"
                                     alt="Cover buku"
                                     width="90">
                            </div>
                        @endif

                        <input type="file" name="cover"
                               accept="image/jpeg,image/png,image/webp"
                               class="form-control @error('cover') is-invalid @enderror">

                        @error('cover')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="4"
                                  class="form-control">{{ old('description', $book->description) }}</textarea>
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.books.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
