
@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Manajemen Denda</h3>
            <p class="text-muted mb-0">
                Daftar denda keterlambatan, kerusakan, dan kehilangan buku.
            </p>
            <a href="{{ route('admin.dashboard') }}"
                class="btn btn-secondary">
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <div class="row mb-4">

        {{-- Total Denda --}}
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Denda</h6>
                    <h4 class="fw-bold">
                        Rp {{ number_format($totalFine, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        {{-- Denda Belum Dibayar --}}
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Belum Dibayar</h6>
                    <h4 class="fw-bold text-danger">
                        Rp {{ number_format($unpaidFine, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        {{-- Denda Sudah Dibayar --}}
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Sudah Lunas</h6>
                    <h4 class="fw-bold text-success">
                        Rp {{ number_format($paidFine, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

    </div>


    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.fines.index') }}" method="GET" class="mb-4">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label for="status" class="form-label">
                            Filter Status Pembayaran
                        </label>

                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Denda</option>

                            <option value="unpaid"
                                {{ ($status ?? '') === 'unpaid' ? 'selected' : '' }}>
                                Belum Dibayar
                            </option>

                            <option value="paid"
                                {{ ($status ?? '') === 'paid' ? 'selected' : '' }}>
                                Lunas
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 mt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel"></i>
                            Filter
                        </button>

                        <a href="{{ route('admin.fines.index') }}"
                        class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>


            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pengembalian</th>
                            <th>Jumlah Denda</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($fines as $fine)
                            @php
                                $return = $fine->bookReturn;
                                $detail = $return?->loanDetail;
                                $loan = $detail?->bookLoan;
                                $book = $detail?->book;
                            @endphp

                            <tr>
                                <td>
                                    {{ $fines->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $loan?->user?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $book?->title ?? '-' }}
                                </td>

                                <td>
                                    {{ $return?->return_date?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format((float) $fine->amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($fine->status === 'paid')
                                        <span class="badge bg-success">
                                            Lunas
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Belum Dibayar
                                        </span>
                                    @endif
                                </td>
                                <td>
                                @if ($fine->status === 'unpaid')
                                    <form
                                        action="{{ route('admin.fines.pay', $fine->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah pembayaran denda sudah diterima?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="bi bi-check-circle"></i>
                                            Tandai Lunas
                                        </button>
                                    </form>
                                @else
                                    <span class="text-success">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Sudah Lunas
                                    </span>
                                @endif
                            </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data denda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $fines->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
