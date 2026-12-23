@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
    @php
        $books = [
            ['judul' => 'Laravel untuk Pemula', 'penulis' => 'Budi Santoso',  'stok' => 5, 'kategori' => 'Teknologi'],
            ['judul' => 'Dasar Basis Data',     'penulis' => 'Siti Aminah',   'stok' => 0, 'kategori' => 'Teknologi'],
            ['judul' => 'Laskar Pelangi',       'penulis' => 'Andrea Hirata', 'stok' => 3, 'kategori' => 'Novel'],
            ['judul' => 'Bumi Manusia',         'penulis' => 'Pramoedya A. T.', 'stok' => 2, 'kategori' => 'Novel'],
        ];
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Daftar Buku</h1>
            <p class="page-subtitle">Kelola koleksi buku perpustakaan.</p>
        </div>
        <a href="{{ url('/admin/buku/tambah') }}" class="btn btn-primary">+ Tambah Buku</a>
    </div>

    <div class="grid grid-stats">
        <div class="card hover" style="--i: 0">
            <p class="stat-label">Total Judul</p>
            <p class="stat-value" data-count="{{ count($books) }}">0</p>
        </div>
        <div class="card hover" style="--i: 1">
            <p class="stat-label">Total Stok</p>
            <p class="stat-value" data-count="{{ array_sum(array_column($books, 'stok')) }}">0</p>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($books as $i => $book)
                        <tr style="--i: {{ $i }}">
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $book['judul'] }}</strong></td>
                            <td>{{ $book['penulis'] }}</td>
                            <td>{{ $book['kategori'] }}</td>
                            <td>
                                <span class="status {{ $book['stok'] > 0 ? 'status-success' : 'status-danger' }}">
                                    {{ $book['stok'] > 0 ? $book['stok'].' tersedia' : 'Habis' }}
                                </span>
                            </td>
                            <td>
                                <a href="#" class="btn btn-outline btn-sm">Edit</a>
                                <a href="#" class="btn btn-danger btn-sm">Hapus</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection