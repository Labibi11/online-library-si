
@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Riwayat Peminjaman</h3>
            <p class="text-muted">
                Daftar peminjaman, pengembalian, dan denda buku Anda.
            </p>
        </div>

        <a href="{{ route('anggota.dashboard') }}"
           class="btn btn-secondary">
            Kembali ke Katalog
        </a>
    </div>

    @if ($loans->isEmpty())
        <div class="alert alert-info">
            Anda belum memiliki riwayat peminjaman buku.
        </div>
    @else

        @foreach ($loans as $loan)
            @php
                $statusColors = [
                    'pending' => 'warning',
                    'approved' => 'success',
                    'rejected' => 'danger',
                    'cancelled' => 'secondary',
                    'returned' => 'info',
                ];

                $totalFine = 0;
                $unpaidFine = 0;

                foreach ($loan->loanDetails as $detail) {
                    foreach ($detail->bookReturns as $return) {
                        if ($return->fine) {
                            $totalFine += (float) $return->fine->amount;

                            if ($return->fine->status === 'unpaid') {
                                $unpaidFine += (float) $return->fine->amount;
                            }
                        }
                    }
                }
            @endphp

            <div class="card mb-4 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">
                        <h5>
                            Peminjaman #{{ $loan->id }}
                        </h5>

                        <span class="badge bg-{{ $statusColors[$loan->status] ?? 'secondary' }}">
                            {{ ucfirst($loan->status) }}
                        </span>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p>
                                <strong>Tanggal Peminjaman:</strong><br>
                                {{ $loan->loan_date->format('d-m-Y') }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p>
                                <strong>Rencana Pengembalian:</strong><br>
                                {{ $loan->due_date
                                    ? $loan->due_date->format('d-m-Y')
                                    : '-' }}
                            </p>
                        </div>
                    </div>

                    <hr>

                    <h6 class="mb-3">Daftar Buku dan Pengembalian</h6>

                    @foreach ($loan->loanDetails as $detail)
                        @php
                            $returnedQuantity = $detail->bookReturns
                                ->sum('quantity_returned');

                            $remainingQuantity = max(
                                0,
                                $detail->quantity - $returnedQuantity
                            );
                        @endphp

                        <div class="border rounded p-3 mb-3">

                            <h6>
                                {{ $detail->book?->title ?? 'Buku tidak tersedia' }}
                            </h6>

                            <p class="mb-2">
                                Jumlah Dipinjam:
                                <strong>{{ $detail->quantity }}</strong> eksemplar
                            </p>

                            <p class="mb-2">
                                Sudah Dikembalikan:
                                <strong class="text-success">
                                    {{ $returnedQuantity }}
                                </strong> eksemplar
                            </p>

                            <p class="mb-3">
                                Belum Dikembalikan:
                                <strong class="text-danger">
                                    {{ $remainingQuantity }}
                                </strong> eksemplar
                            </p>

                            @if ($detail->bookReturns->isNotEmpty())
                                <hr>

                                <h6>Riwayat Pengembalian</h6>

                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Jumlah</th>
                                                <th>Kondisi</th>
                                                <th>Denda</th>
                                                <th>Status Pembayaran</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($detail->bookReturns as $return)
                                                @php
                                                    $conditionLabels = [
                                                        'good' => 'Baik',
                                                        'damaged' => 'Rusak',
                                                        'lost' => 'Hilang',
                                                    ];

                                                    $fine = $return->fine;
                                                @endphp

                                                <tr>
                                                    <td>
                                                        {{ $return->return_date->format('d-m-Y') }}
                                                    </td>

                                                    <td>
                                                        {{ $return->quantity_returned }}
                                                    </td>

                                                    <td>
                                                        {{ $conditionLabels[$return->condition] ?? $return->condition }}
                                                    </td>

                                                    <td>
                                                        @if ($fine)
                                                            Rp {{ number_format((float) $fine->amount, 0, ',', '.') }}
                                                        @else
                                                            Rp 0
                                                        @endif
                                                    </td>

                                                    <td>
                                                        @if (!$fine)
                                                            <span class="text-muted">Tidak ada denda</span>
                                                        @elseif ($fine->status === 'paid')
                                                            <span class="badge bg-success">
                                                                Lunas
                                                            </span>
                                                        @else
                                                            <span class="badge bg-danger">
                                                                Belum Dibayar
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted mb-0">
                                    Belum ada pengembalian buku.
                                </p>
                            @endif

                        </div>
                    @endforeach

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1">
                                <strong>Total Denda:</strong>
                            </p>
                            <h5>
                                Rp {{ number_format($totalFine, 0, ',', '.') }}
                            </h5>
                        </div>

                        <div class="col-md-6">
                            <p class="mb-1">
                                <strong>Denda Belum Dibayar:</strong>
                            </p>
                            <h5 class="{{ $unpaidFine > 0 ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($unpaidFine, 0, ',', '.') }}
                            </h5>
                        </div>
                    </div>

                    @if ($loan->notes)
                        <hr>
                        <p class="mb-0">
                            <strong>Catatan:</strong>
                            {{ $loan->notes }}
                        </p>
                    @endif

                </div>
            </div>
        @endforeach

        {{ $loans->links() }}

    @endif

</div>
@endsection
