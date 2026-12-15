
@extends('layouts.dashboard')

@section('title', 'Dashboard Anggota')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold">Dashboard Anggota</h3>
        <p class="text-muted">
            Selamat datang, {{ auth()->user()->name }}.
            Pantau aktivitas peminjaman dan temukan buku favoritmu.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="row mb-4">

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Total Peminjaman
                    </div>
                    <h3 class="fw-bold">
                        {{ $totalLoans }}
                    </h3>
                    <small class="text-muted">
                        Seluruh transaksi
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Sedang Dipinjam
                    </div>
                    <h3 class="fw-bold text-primary">
                        {{ $activeLoans }}
                    </h3>
                    <small class="text-muted">
                        Peminjaman aktif
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Peminjaman Selesai
                    </div>
                    <h3 class="fw-bold text-success">
                        {{ $completedLoans }}
                    </h3>
                    <small class="text-muted">
                        Sudah dikembalikan
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Denda Belum Dibayar
                    </div>
                    <h4 class="fw-bold text-danger">
                        Rp {{ number_format((float) $unpaidFine, 0, ',', '.') }}
                    </h4>
                    <small class="text-muted">
                        Total kewajiban denda
                    </small>
                </div>
            </div>
        </div>

    </div>

    {{-- Peminjaman Terbaru --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    Peminjaman Terbaru
                </h5>

                <a href="{{ route('anggota.loans.index') }}"
                   class="btn btn-outline-primary btn-sm">
                    Lihat Semua
                </a>
            </div>

            @if ($recentLoans->isEmpty())

                <div class="alert alert-info mb-0">
                    Anda belum memiliki transaksi peminjaman.
                </div>

            @else

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Tanggal Peminjaman</th>
                                <th>Judul Buku</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($recentLoans as $loan)
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'cancelled' => 'secondary',
                                        'returned' => 'info',
                                    ];
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $loan->loan_date->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        @foreach ($loan->loanDetails as $detail)
                                            <div>
                                                {{ $detail->book?->title ?? '-' }}
                                                ({{ $detail->quantity }})
                                            </div>
                                        @endforeach
                                    </td>

                                    <td>
                                        {{ $loan->due_date
                                            ? $loan->due_date->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-{{ $statusColors[$loan->status] ?? 'secondary' }}">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @endif

        </div>
    </div>

    
    {{-- Katalog Buku --}}
    <div class="mb-4">

        <div class="mb-3">
            <h4 class="fw-bold">Katalog Buku</h4>
            <p class="text-muted">
                Temukan buku berdasarkan judul, penulis, atau kategori.
            </p>
        </div>

        {{-- Form Pencarian --}}
        <form action="{{ route('anggota.dashboard') }}"
            method="GET"
            class="mb-4">

            <div class="row g-2">

                <div class="col-md-9">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari judul, penulis, atau kategori buku..."
                        value="{{ $search }}"
                    >
                </div>

                <div class="col-md-3 d-flex gap-2">

                    <button type="submit"
                            class="btn btn-primary w-100">
                        Cari Buku
                    </button>

                    <a href="{{ route('anggota.dashboard') }}"
                    class="btn btn-outline-secondary">
                        Reset
                    </a>

                </div>

            </div>

        </form>

        {{-- Informasi Pencarian --}}
        @if ($search)
            <div class="alert alert-info">
                Hasil pencarian untuk:
                <strong>{{ $search }}</strong>

                <span class="ms-1">
                    ({{ $books->total() }} buku ditemukan)
                </span>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('anggota.loans.index') }}"
            class="btn btn-outline-primary">
                Riwayat Peminjaman
            </a>
        </div>

    </div>


    <div class="row">

        @forelse($books as $book)

            <div class="col-md-3 col-sm-6 mb-4">

                <div class="card h-100 shadow-sm">

                    @if($book->cover)
                        <img
                            src="{{ asset('storage/' . $book->cover) }}"
                            class="card-img-top"
                            alt="{{ $book->title }}"
                            style="height: 220px; object-fit: cover;"
                        >
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 220px;">
                            <span class="text-muted">
                                Tidak ada cover
                            </span>
                        </div>
                    @endif

                    <div class="card-body">

                        <h5 class="card-title fw-bold">
                            {{ $book->title }}
                        </h5>

                        <p class="text-muted mb-2">
                            {{ $book->author }}
                        </p>

                        <p class="small mb-2">
                            Kategori:
                            {{ $book->category->name ?? '-' }}
                        </p>

                        <p class="small mb-2">
                            Penerbit:
                            {{ $book->publisher ?? '-' }}
                        </p>

                        <p class="small mb-2">
                            Tahun:
                            {{ $book->publication_year ?? '-' }}
                        </p>

                        <p class="small">
                            Stok tersedia:
                            <strong>{{ $book->stock_available }}</strong>
                        </p>

                    </div>

                    <a href="{{ route('anggota.books.show', $book->id) }}"
                       class="btn btn-primary w-100 mt-2">
                        Lihat Detail
                    </a>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada buku yang tersedia.
                </div>
            </div>

        @endforelse

    </div>

    <div class="mt-3">
        {{ $books->links() }}
    </div>

</div>

@endsection
