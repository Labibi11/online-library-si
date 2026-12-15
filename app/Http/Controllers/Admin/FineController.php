<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;

class FineController extends Controller
{
    
    
    public function index(Request $request)
    {
        $status = $request->query('status');

        if (!in_array($status, ['unpaid', 'paid'])) {
            $status = null;
        }

        // Query dasar untuk daftar denda.
        $query = Fine::with([
            'bookReturn.loanDetail.book',
            'bookReturn.loanDetail.bookLoan.user',
        ]);

        // Filter status pembayaran.
        $fines = (clone $query)
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        // Ringkasan seluruh denda, tidak terpengaruh filter.
        $totalFine = Fine::sum('amount');

        $unpaidFine = Fine::where('status', 'unpaid')
            ->sum('amount');

        $paidFine = Fine::where('status', 'paid')
            ->sum('amount');

        return view('admin.fines.index', compact(
            'fines',
            'status',
            'totalFine',
            'unpaidFine',
            'paidFine'
        ));
    }


    public function pay(Fine $fine)
    {
        DB::transaction(function () use ($fine) {

            $fine = Fine::whereKey($fine->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($fine->status !== 'unpaid') {
                throw ValidationException::withMessages([
                    'payment' => 'Denda ini sudah dibayar.',
                ]);
            }

            $fine->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.fines.index')
            ->with('success', 'Pembayaran denda berhasil dicatat.');
    }
}