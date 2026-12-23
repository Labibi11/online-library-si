@extends('layouts.app')

@section('title', 'Dashboard Anggota')

@section('content')
    <div class="welcome">
        <h1>Halo, {{ auth()->user()->name }}!</h1>
        <p>Selamat datang di perpustakaan online.</p>
    </div>

    <div class="grid grid-stats">
        <div class="card hover stat-green" style="--i: 0">
            <p class="stat-label">Sedang Dipinjam</p>
            <p class="stat-value" data-count="2">0</p>
        </div>
        <div class="card hover stat-gold" style="--i: 1">
            <p class="stat-label">Total Peminjaman</p>
            <p class="stat-value" data-count="9">0</p>
        </div>
        <div class="card hover stat-sage" style="--i: 2">
            <p class="stat-label">Jatuh Tempo Dekat</p>
            <p class="stat-value" data-count="1">0</p>
        </div>
    </div>

    <div class="card">
        <h2>Dashboard Anggota</h2>
        <p style="color: var(--muted); font-size: 14px; margin-top: 8px;">
            Fitur pencarian buku, peminjaman, dan pengembalian akan tersedia di sini.
        </p>
    </div>
@endsection