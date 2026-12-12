@extends('layouts.dashboard')

@section('title', 'Dashboard Anggota')

@section('content')
    <div class="welcome">
        <h1>Halo, {{ auth()->user()->name }}!</h1>
        <p>Selamat datang di perpustakaan online.</p>
    </div>

    <div class="card">
        <h2>Dashboard Anggota</h2>
        <p>Fitur pencarian buku, peminjaman, dan pengembalian akan tersedia di sini.</p>
    </div>
@endsection