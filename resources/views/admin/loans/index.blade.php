
@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3>Pengajuan Peminjaman</h3>
        <p class="text-muted">
            Kelola pengajuan peminjaman buku dari anggota.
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

    @if ($errors->has('loan'))
        <div class="alert alert-danger">
            {{ $errors->first('loan') }}
        </div>
    @endif

    @forelse ($loans as $loan)
        <div class="card mb-3">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">
                        Pengajuan #{{ $loan->id }}
                    </h5>

                    @php
                        $statusColors = [
                            'pending' => 'warning',
                            'approved' => 'success',
                            'rejected' => 'danger',
                            'cancelled' => 'secondary',
                            'returned' => 'info',
                        ];
                    @endphp

                    <span class="badge bg-{{ $statusColors[$loan->status] ?? 'secondary' }}">
                        {{ ucfirst($loan->status) }}
                    </span>
                </div>

                <p>
                    <strong>Nama Anggota:</strong>
                    {{ $loan->user->name }}
                </p>

                <p>
                    <strong>Email:</strong>
                    {{ $loan->user->email }}
                </p>

                <p>
                    <strong>Tanggal Pengajuan:</strong>
                    {{ $loan->loan_date->format('d-m-Y') }}
                </p>

                <p>
                    <strong>Rencana Pengembalian:</strong>
                    {{ $loan->due_date
                        ? $loan->due_date->format('d-m-Y')
                        : '-' }}
                </p>

                <hr>

                <h6>Daftar Buku</h6>

                <ul>
                    @foreach ($loan->loanDetails as $detail)
                        <li>
                            {{ $detail->book->title }}
                            — {{ $detail->quantity }} eksemplar
                        </li>
                    @endforeach
                </ul>

                @if ($loan->status === 'pending')
                    <div class="d-flex gap-2">

                        <form action="{{ route('admin.loans.approve', $loan->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-success">
                                Setujui
                            </button>
                        </form>

                        <form action="{{ route('admin.loans.reject', $loan->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menolak pengajuan ini?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-danger">
                                Tolak
                            </button>
                        </form>

                    </div>
                @endif

            </div>
        </div>
    @empty
        <div class="alert alert-info">
            Belum ada pengajuan peminjaman dari anggota.
        </div>
    @endforelse

    {{ $loans->links() }}

</div>
@endsection
