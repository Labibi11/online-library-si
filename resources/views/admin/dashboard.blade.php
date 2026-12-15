
@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold">
            Halo, {{ auth()->user()->name }}!
        </h3>
        <p class="text-muted">
            Selamat datang di Dashboard Admin Online Library SI.
            Pantau aktivitas dan kelola perpustakaan melalui halaman ini.
        </p>
    </div>

    {{-- Statistik Perpustakaan --}}
    <h5 class="fw-bold mb-3">Statistik Perpustakaan</h5>

    <div class="row mb-4">

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">Total Buku</div>
                    <h3 class="fw-bold">
                        {{ $totalBooks }}
                    </h3>
                    <a href="{{ route('admin.books.index') }}"
                       class="small text-decoration-none">
                        Kelola Buku
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">Total Kategori</div>
                    <h3 class="fw-bold">
                        {{ $totalCategories }}
                    </h3>
                    <a href="{{ route('admin.categories.index') }}"
                       class="small text-decoration-none">
                        Kelola Kategori
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">Total Anggota</div>
                    <h3 class="fw-bold">
                        {{ $totalMembers }}
                    </h3>
                    <small class="text-muted">
                        Pengguna terdaftar
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">Denda Belum Dibayar</div>
                    <h4 class="fw-bold text-danger">
                        Rp {{ number_format((float) $unpaidFine, 0, ',', '.') }}
                    </h4>
                    <a href="{{ route('admin.fines.index', ['status' => 'unpaid']) }}"
                       class="small text-decoration-none">
                        Lihat Denda
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Statistik Peminjaman --}}
    <h5 class="fw-bold mb-3">Aktivitas Peminjaman</h5>

    <div class="row mb-4">

        <div class="col-md-4 col-sm-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Menunggu Persetujuan
                    </div>
                    <h3 class="fw-bold text-warning">
                        {{ $pendingLoans }}
                    </h3>
                    <a href="{{ route('admin.loans.index') }}"
                       class="small text-decoration-none">
                        Proses Pengajuan
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Sedang Dipinjam
                    </div>
                    <h3 class="fw-bold text-primary">
                        {{ $activeLoans }}
                    </h3>
                    <a href="{{ route('admin.returns.index') }}"
                       class="small text-decoration-none">
                        Kelola Pengembalian
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Peminjaman Selesai
                    </div>
                    <h3 class="fw-bold text-success">
                        {{ $completedLoans }}
                    </h3>
                    <small class="text-muted">
                        Buku telah dikembalikan seluruhnya
                    </small>
                </div>
            </div>
        </div>

    </div>

    {{-- Pengajuan Peminjaman Terbaru --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">
                        Pengajuan Peminjaman Terbaru
                    </h5>
                    <small class="text-muted">
                        Daftar pengajuan yang menunggu persetujuan Admin.
                    </small>
                </div>

                <a href="{{ route('admin.loans.index') }}"
                   class="btn btn-outline-primary btn-sm">
                    Lihat Semua
                </a>
            </div>

            @if ($recentLoans->isEmpty())

                <div class="alert alert-info mb-0">
                    Tidak ada pengajuan peminjaman yang menunggu persetujuan.
                </div>

            @else

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Anggota</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Daftar Buku</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($recentLoans as $loan)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $loan->user->name ?? '-' }}
                                    </td>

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
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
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

    {{-- Navigasi Pengelolaan --}}
    <h5 class="fw-bold mb-3">Menu Pengelolaan</h5>

    <div class="row">

        <div class="col-md-3 col-sm-6 mb-3">
            <a href="{{ route('admin.books.index') }}"
               class="btn btn-outline-primary w-100 py-3">
                Kelola Buku
            </a>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <a href="{{ route('admin.categories.index') }}"
               class="btn btn-outline-primary w-100 py-3">
                Kelola Kategori
            </a>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <a href="{{ route('admin.loans.index') }}"
               class="btn btn-outline-primary w-100 py-3">
                Pengajuan Peminjaman
            </a>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <a href="{{ route('admin.returns.index') }}"
               class="btn btn-outline-primary w-100 py-3">
                Pengembalian Buku
            </a>
        </div>

    </div>

</div>

@endsection
