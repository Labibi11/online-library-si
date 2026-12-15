
@extends('layouts.dashboard')

@section('title', 'Manajemen Buku')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Manajemen Buku</h3>
            <p class="text-muted">
                Kelola data koleksi buku perpustakaan.
            </p>
        </div>

        <a href="{{ route('admin.books.create') }}"
           class="btn btn-primary">
            + Tambah Buku
        </a>
        
        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-secondary">
            Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Cover</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>ISBN</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($books as $book)
                            <tr>
                                <td>
                                    {{ $books->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if($book->cover)
                                        <img
                                            src="{{ asset('storage/' . $book->cover) }}"
                                            alt="Cover {{ $book->title }}"
                                            width="55"
                                            height="75"
                                            style="object-fit: cover;"
                                        >
                                    @else
                                        <span class="text-muted">
                                            Tidak ada cover
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $book->title }}
                                </td>

                                <td>
                                    {{ $book->author }}
                                </td>

                                <td>
                                    {{ $book->category->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $book->publisher ?? '-' }}
                                </td>

                                <td>
                                    {{ $book->publication_year ?? '-' }}
                                </td>

                                <td>
                                    {{ $book->isbn ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $book->stock_available }}
                                        / {{ $book->stock_total }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <a
                                            href="{{ route('admin.books.edit', $book->id) }}"
                                            class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.books.destroy', $book->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="10"
                                    class="text-center py-4">
                                    Belum ada data buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $books->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
