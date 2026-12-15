<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookLoan;
use App\Models\Category;
use App\Models\Fine;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik perpustakaan.
        $totalBooks = Book::count();

        $totalCategories = Category::count();

        $totalMembers = User::where('role', 'anggota')->count();

        // Statistik peminjaman.
        $pendingLoans = BookLoan::where('status', 'pending')->count();

        $activeLoans = BookLoan::where('status', 'approved')->count();

        $completedLoans = BookLoan::where('status', 'returned')->count();

        // Total denda yang belum dibayar.
        $unpaidFine = Fine::where('status', 'unpaid')
            ->sum('amount');

        // Lima pengajuan peminjaman terbaru.
        $recentLoans = BookLoan::with([
            'user',
            'loanDetails.book',
        ])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalCategories',
            'totalMembers',
            'pendingLoans',
            'activeLoans',
            'completedLoans',
            'unpaidFine',
            'recentLoans'
        ));
    }
}