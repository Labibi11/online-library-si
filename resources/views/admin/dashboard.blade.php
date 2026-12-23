@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="welcome">
        <h1>Halo, {{ auth()->user()->name }}!</h1>
        <p>Kelola data buku dan transaksi perpustakaan.</p>
    </div>

    <div class="grid grid-stats">
        <div class="card hover stat-green" style="--i: 0">
            <p class="stat-label">Total Buku</p>
            <p class="stat-value" data-count="120">0</p>
        </div>
        <div class="card hover stat-gold" style="--i: 1">
            <p class="stat-label">Sedang Dipinjam</p>
            <p class="stat-value" data-count="18">0</p>
        </div>
        <div class="card hover stat-sage" style="--i: 2">
            <p class="stat-label">Anggota</p>
            <p class="stat-value" data-count="64">0</p>
        </div>
    </div>

    <div class="card">
        <h2>Dashboard Admin</h2>
        <p style="color: var(--muted); font-size: 14px; margin-top: 8px;">
            Fitur kelola buku, peminjaman, dan pengembalian akan tersedia di sini.
        </p>
    </div>
@endsection