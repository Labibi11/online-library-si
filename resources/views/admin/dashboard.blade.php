@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="welcome">
        <h1>Halo, {{ auth()->user()->name }}!</h1>
        <p>Kelola data buku dan transaksi perpustakaan.</p>
    </div>

    <div class="card">
        <h2>Dashboard Admin</h2>
        <p>Fitur kelola buku, peminjaman, dan pengembalian akan tersedia di sini.</p>
    </div>
@endsection