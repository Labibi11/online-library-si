<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookLoan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookLoanController extends Controller
{
    public function index()
    {
        $loans = BookLoan::with(['user', 'loanDetails.book'])
            ->latest()
            ->paginate(10);

        return view('admin.loans.index', compact('loans'));
    }

    public function approve(BookLoan $loan)
    {
        DB::transaction(function () use ($loan) {

            // Kunci transaksi agar tidak diproses bersamaan.
            $loan = BookLoan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'pending') {
                throw ValidationException::withMessages([
                    'loan' => 'Pengajuan ini sudah diproses sebelumnya.',
                ]);
            }

            $details = $loan->loanDetails()
                ->orderBy('book_id')
                ->get();

            if ($details->isEmpty()) {
                throw ValidationException::withMessages([
                    'loan' => 'Pengajuan tidak memiliki detail buku.',
                ]);
            }

            // Kunci seluruh buku berdasarkan urutan ID.
            $books = Book::whereIn(
                'id',
                $details->pluck('book_id')
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Periksa seluruh stok sebelum mengurangi stok.
            foreach ($details as $detail) {
                $book = $books->get($detail->book_id);

                if (!$book || $book->stock_available < $detail->quantity) {
                    throw ValidationException::withMessages([
                        'loan' => 'Stok buku tidak mencukupi untuk menyetujui pengajuan.',
                    ]);
                }
            }

            // Kurangi stok setelah semua pemeriksaan berhasil.
            foreach ($details as $detail) {
                $book = $books->get($detail->book_id);

                $book->decrement('stock_available', $detail->quantity);
            }

            $loan->update([
                'status' => 'approved',
                'approved_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil disetujui.');
    }

    public function reject(BookLoan $loan)
    {
        DB::transaction(function () use ($loan) {

            $loan = BookLoan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'pending') {
                throw ValidationException::withMessages([
                    'loan' => 'Pengajuan ini sudah diproses sebelumnya.',
                ]);
            }

            $loan->update([
                'status' => 'rejected',
            ]);
        });

        return redirect()
            ->route('admin.loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil ditolak.');
    }
}
