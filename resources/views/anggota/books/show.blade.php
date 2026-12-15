
@extends('layouts.dashboard')

@section('title', 'Detail Buku')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold">Detail Buku</h3>
        <p class="text-muted">
            Informasi lengkap mengenai koleksi buku perpustakaan.
        </p>
    </div>

    {{-- Detail Buku --}}
    <div class="card shadow-sm">
        
        <div class="card-body">

            <div class="row">

                {{-- Cover Buku --}}
                <div class="col-md-4 text-center mb-4">

                    @if($book->cover)
                        <img
                            src="{{ asset('storage/' . $book->cover) }}"
                            alt="{{ $book->title }}"
                            class="img-fluid rounded shadow-sm"
                            style="max-height: 400px; object-fit: contain;"
                        >
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                             style="height: 350px;">
                            <span class="text-muted">
                                Tidak ada cover buku
                            </span>
                        </div>
                    @endif

                </div>

                {{-- Informasi Buku --}}
                <div class="col-md-8">

                    <h3 class="fw-bold mb-3">
                        {{ $book->title }}
                    </h3>

                    <p class="text-muted mb-4">
                        Ditulis oleh {{ $book->author }}
                    </p>

                    <hr>

                    <table class="table table-borderless">

                        <tr>
                            <th width="35%">Kategori</th>
                            <td>{{ $book->category->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Penulis</th>
                            <td>{{ $book->author }}</td>
                        </tr>

                        <tr>
                            <th>Penerbit</th>
                            <td>{{ $book->publisher ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Tahun Terbit</th>
                            <td>{{ $book->publication_year ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>ISBN</th>
                            <td>{{ $book->isbn ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Stok Total</th>
                            <td>{{ $book->stock_total }}</td>
                        </tr>

                        <tr>
                            <th>Stok Tersedia</th>
                            <td>
                                @if($book->stock_available > 0)
                                    <span class="badge bg-success">
                                        {{ $book->stock_available }} Buku
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Stok Habis
                                    </span>
                                @endif
                            </td>
                        </tr>

                    </table>

                    <hr>

                    <h5 class="fw-bold">Deskripsi Buku</h5>

                    <p style="white-space: pre-line;">
                        {{ $book->description ?: 'Belum ada deskripsi buku.' }}
                    </p>

                    <hr>

                    <div class="d-flex gap-2">

                        <a href="{{ route('anggota.dashboard') }}"
                           class="btn btn-secondary">
                            Kembali ke Katalog
                        </a>

                    </div>

                </div>

            </div>

        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('anggota.books.loans.store', $book->id) }}"
            method="POST">
            @csrf

            <div class="mb-3">
                <label for="quantity" class="form-label">
                    Jumlah Buku
                </label>

                <input
                    type="number"
                    name="quantity"
                    id="quantity"
                    class="form-control"
                    min="1"
                    max="{{ $book->stock_available }}"
                    value="{{ old('quantity', 1) }}"
                    required
                >

                @error('quantity')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="due_date" class="form-label">
                    Rencana Tanggal Pengembalian
                </label>

                <input
                    type="date"
                    name="due_date"
                    id="due_date"
                    class="form-control"
                    min="{{ now()->toDateString() }}"
                    value="{{ old('due_date') }}"
                    required
                >

                @error('due_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button
                type="submit"
                class="btn btn-primary"
                {{ $book->stock_available < 1 ? 'disabled' : '' }}
            >
                Ajukan Peminjaman
            </button>
        </form>
    </div>

</div>

@endsection
