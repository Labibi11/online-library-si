<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookLoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookLoanController extends Controller
{
    public function index()
    {
        $loans = auth()->user()
            ->bookLoans()
            ->with([
                'loanDetails.book',
                'loanDetails.bookReturns.fine',
            ])
            ->latest()
            ->paginate(10);

        return view('anggota.loans.index', compact('loans'));
    }
    
    public function store(Request $request, Book $book)
    {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:' . $book->stock_available,
            ],
            'due_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
        ]);

        if ($book->stock_available < $validated['quantity']) {
            return back()->withErrors([
                'quantity' => 'Stok buku tidak mencukupi.',
            ]);
        }

        DB::transaction(function () use ($book, $validated) {
            $loan = BookLoan::create([
                'user_id' => auth()->id(),
                'loan_date' => now()->toDateString(),
                'due_date' => $validated['due_date'],
                'status' => 'pending',
            ]);

            $loan->loanDetails()->create([
                'book_id' => $book->id,
                'quantity' => $validated['quantity'],
            ]);
        });

        return redirect()
            ->route('anggota.books.show', $book->id)
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }
}
