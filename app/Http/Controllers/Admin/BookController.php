<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /**
     * Menampilkan daftar buku.
     */
    public function index()
    {
        $books = Book::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.books.index', compact('books'));
    }

    /**
     * Menampilkan form tambah buku.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.books.create', compact('categories'));
    }

    /**
     * Menyimpan buku baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_year' => [
                'nullable',
                'integer',
                'min:1000',
                'max:' . date('Y'),
            ],
            'isbn' => [
                'nullable',
                'string',
                'max:255',
                'unique:books,isbn',
            ],
            'description' => ['nullable', 'string'],
            'stock_total' => ['required', 'integer', 'min:0'],
            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Simpan cover jika Admin mengunggah gambar.
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')
                ->store('covers', 'public');
        }

        // Stok tersedia awal sama dengan total stok.
        $validated['stock_available'] = $validated['stock_total'];

        Book::create($validated);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit buku.
     */
    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        return view(
            'admin.books.edit',
            compact('book', 'categories')
        );
    }

    /**
     * Memperbarui data buku.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_year' => [
                'nullable',
                'integer',
                'min:1000',
                'max:' . date('Y'),
            ],
            'isbn' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('books', 'isbn')->ignore($book->id),
            ],
            'description' => ['nullable', 'string'],
            'stock_total' => ['required', 'integer', 'min:0'],
            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Menghitung buku yang sedang dipinjam.
        $borrowed = $book->stock_total - $book->stock_available;

        // Total stok baru tidak boleh kurang dari jumlah dipinjam.
        if ($validated['stock_total'] < $borrowed) {
            return back()
                ->withErrors([
                    'stock_total' => 'Total stok tidak boleh lebih kecil dari jumlah buku yang sedang dipinjam (' . $borrowed . ').',
                ])
                ->withInput();
        }

        // Sesuaikan stok tersedia berdasarkan stok yang sedang dipinjam.
        $validated['stock_available'] =
            $validated['stock_total'] - $borrowed;

        // Ganti cover jika Admin mengunggah gambar baru.
        if ($request->hasFile('cover')) {
            $newCover = $request->file('cover')
                ->store('covers', 'public');

            // Hapus cover lama.
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }

            $validated['cover'] = $newCover;
        }

        $book->update($validated);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    /**
     * Menghapus buku.
     */
    public function destroy(Book $book)
    {
        // Cegah penghapusan jika buku memiliki riwayat peminjaman.
        if ($book->loanDetails()->exists()) {
            return redirect()
                ->route('admin.books.index')
                ->with(
                    'error',
                    'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.'
                );
        }

        // Hapus file cover.
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}