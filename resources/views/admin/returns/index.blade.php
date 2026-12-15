
@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3>Pengembalian Buku</h3>
        <p class="text-muted">
            Catat buku yang telah dikembalikan oleh anggota.
        </p>
        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-secondary">
            Kembali ke Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @forelse ($loans as $loan)
        <div class="card mb-4">
            <div class="card-body">

                <h5>Transaksi Peminjaman #{{ $loan->id }}</h5>

                <p>
                    <strong>Anggota:</strong>
                    {{ $loan->user->name }}
                </p>

                <p>
                    <strong>Tanggal Peminjaman:</strong>
                    {{ $loan->loan_date->format('d-m-Y') }}
                </p>

                <p>
                    <strong>Jatuh Tempo:</strong>
                    {{ $loan->due_date
                        ? $loan->due_date->format('d-m-Y')
                        : '-' }}
                </p>

                <hr>

                @foreach ($loan->loanDetails as $detail)

                    @php
                        $returned = $detail->bookReturns->sum('quantity_returned');

                        $remaining = $detail->quantity - $returned;
                    @endphp

                    <div class="border rounded p-3 mb-3">

                        <h6>{{ $detail->book->title }}</h6>

                        <p class="mb-1">
                            Jumlah dipinjam: {{ $detail->quantity }}
                        </p>

                        <p class="mb-1">
                            Sudah dikembalikan: {{ $returned }}
                        </p>

                        <p class="mb-3">
                            Sisa pengembalian: {{ $remaining }}
                        </p>

                        @if ($remaining > 0)

                            <form
                                action="{{ route('admin.returns.store', $detail->id) }}"
                                method="POST"
                            >
                                @csrf

                                <div class="row">

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">
                                            Jumlah Dikembalikan
                                        </label>

                                        <input
                                            type="number"
                                            name="quantity_returned"
                                            class="form-control"
                                            min="1"
                                            max="{{ $remaining }}"
                                            value="1"
                                            required
                                        >
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">
                                            Kondisi Buku
                                        </label>

                                        <select
                                            name="condition"
                                            class="form-select"
                                            required
                                        >
                                            <option value="good">
                                                Baik
                                            </option>

                                            <option value="damaged">
                                                Rusak
                                            </option>

                                            <option value="lost">
                                                Hilang
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">
                                            Denda Kerusakan/Kehilangan (Rp)
                                        </label>

                                        <input
                                            type="number"
                                            name="condition_fine"
                                            class="form-control"
                                            min="0"
                                            step="1000"
                                            value="{{ old('condition_fine', 0) }}"
                                            placeholder="Contoh: 25000"
                                        >

                                        <small class="text-muted">
                                            Isi nominal tambahan jika buku rusak atau hilang.
                                            Untuk buku baik, nominal ini diabaikan.
                                        </small>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">
                                            Tanggal Pengembalian
                                        </label>

                                        <input
                                            type="date"
                                            name="return_date"
                                            class="form-control"
                                            value="{{ now()->toDateString() }}"
                                            max="{{ now()->toDateString() }}"
                                            required
                                        >
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">
                                            Catatan
                                        </label>

                                        <input
                                            type="text"
                                            name="notes"
                                            class="form-control"
                                            placeholder="Opsional"
                                        >
                                    </div>

                                </div>

                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                    onclick="return confirm('Simpan catatan pengembalian buku ini?')"
                                >
                                    Catat Pengembalian
                                </button>

                            </form>

                        @else
                            <span class="badge bg-success">
                                Buku sudah dikembalikan seluruhnya
                            </span>
                        @endif

                    </div>

                @endforeach

            </div>
        </div>

    @empty
        <div class="alert alert-info">
            Tidak ada peminjaman yang menunggu pengembalian.
        </div>
    @endforelse

    {{ $loans->links() }}

</div>
@endsection
