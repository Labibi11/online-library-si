<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookLoan;
use App\Models\Book;
use App\Models\LoanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookReturnController extends Controller
{
    private const DAILY_LATE_FINE = 1000;
    
    public function index()
    {
        $loans = BookLoan::with([
            'user',
            'loanDetails.book',
            'loanDetails.bookReturns',
        ])
            ->where('status', 'approved')
            ->latest()
            ->paginate(10);

        return view('admin.returns.index', compact('loans'));
    }


    
    public function store(Request $request, LoanDetail $loanDetail)
    {
        $validated = $request->validate([
            'quantity_returned' => [
                'required',
                'integer',
                'min:1',
            ],
            'condition' => [
                'required',
                'in:good,damaged,lost',
            ],
            'return_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'condition_fine' => [
                'nullable',
                'numeric',
                'min:0',
                'required_if:condition,damaged,lost',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($loanDetail, $validated) {

            $detail = LoanDetail::whereKey($loanDetail->id)
                ->lockForUpdate()
                ->firstOrFail();

            $loan = BookLoan::whereKey($detail->book_loan_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'approved') {
                throw ValidationException::withMessages([
                    'return' => 'Peminjaman ini tidak dapat diproses.',
                ]);
            }

            $returned = $detail->bookReturns()
                ->sum('quantity_returned');

            $remaining = $detail->quantity - $returned;

            if ($validated['quantity_returned'] > $remaining) {
                throw ValidationException::withMessages([
                    'quantity_returned' =>
                        'Jumlah pengembalian melebihi sisa buku.',
                ]);
            }

            $book = Book::whereKey($detail->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $returnDate = \Illuminate\Support\Carbon::parse(
                $validated['return_date']
            );

            // Hitung keterlambatan.
            $lateDays = 0;

            if ($loan->due_date && $returnDate->gt($loan->due_date)) {
                $lateDays = $loan->due_date->diffInDays($returnDate);
            }

            // Hitung denda keterlambatan.
            $lateFine = $lateDays
                * self::DAILY_LATE_FINE
                * $validated['quantity_returned'];

            // Denda tambahan untuk buku rusak atau hilang.
            $conditionFine = in_array(
                $validated['condition'],
                ['damaged', 'lost']
            )
                ? (float) ($validated['condition_fine'] ?? 0)
                : 0;

            $totalFine = $lateFine + $conditionFine;

            // Simpan catatan pengembalian.
            $return = $detail->bookReturns()->create([
                'quantity_returned' => $validated['quantity_returned'],
                'return_date' => $validated['return_date'],
                'condition' => $validated['condition'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Simpan denda jika nominalnya lebih dari nol.
            if ($totalFine > 0) {
                $return->fine()->create([
                    'amount' => $totalFine,
                    'status' => 'unpaid',
                ]);
            }

            // Hanya buku dengan kondisi baik yang
            // menambah stok tersedia.
            if ($validated['condition'] === 'good') {
                $book->increment(
                    'stock_available',
                    $validated['quantity_returned']
                );
            }

            // Periksa apakah semua buku sudah dikembalikan.
            $loan->load('loanDetails.bookReturns');

            $allReturned = $loan->loanDetails->every(
                function ($item) {
                    return $item->bookReturns->sum('quantity_returned')
                        >= $item->quantity;
                }
            );

            if ($allReturned) {
                $loan->update([
                    'status' => 'returned',
                ]);
            }
        });

        return redirect()
            ->route('admin.returns.index')
            ->with('success', 'Pengembalian buku berhasil dicatat.');
    }

}
