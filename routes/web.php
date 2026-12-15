<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\BookLoanController as AdminBookLoanController;
use App\Http\Controllers\Admin\BookReturnController;
use App\Http\Controllers\Admin\FineController;
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Anggota\BookController as AnggotaBookController;
use App\Http\Controllers\Anggota\BookLoanController;

use App\Models\BookLoan;
use App\Models\Fine;
use App\Models\Book;
use App\Models\Category;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// Logout untuk pengguna yang sudah login
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Pintu masuk setelah login: arahkan sesuai role
Route::get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('anggota.dashboard');
})->middleware('auth')->name('dashboard');

// Halaman khusus Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD Kategori
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        // CRUD Buku
        Route::resource('books', BookController::class)
            ->except(['show']);

        // Pengelolaan Pengajuan Peminjaman
        Route::get('/loans', [AdminBookLoanController::class, 'index'])
            ->name('loans.index');

        Route::patch('/loans/{loan}/approve', [AdminBookLoanController::class, 'approve'])
            ->name('loans.approve');

        Route::patch('/loans/{loan}/reject', [AdminBookLoanController::class, 'reject'])
            ->name('loans.reject');

        // Pengelolaan Pengembalian Buku
        Route::get('/returns', [BookReturnController::class, 'index'])
            ->name('returns.index');

        Route::post('/returns/{loanDetail}', [BookReturnController::class, 'store'])
            ->name('returns.store');

        // Pengelolaan Denda
        Route::get('/fines', [FineController::class, 'index'])
            ->name('fines.index');

        Route::patch('/fines/{fine}/pay', [FineController::class, 'pay'])
            ->name('fines.pay');
        

    });

// Halaman khusus Anggota
Route::middleware(['auth', 'role:anggota'])
    ->prefix('anggota')
    ->name('anggota.')
    ->group(function () {
        
        Route::get('/dashboard', function () {

            $user = auth()->user();

            // Mengambil kata kunci pencarian.
            $search = request('search');

            // Mengambil daftar kategori.
            $categories = Category::orderBy('name')->get();

            // Katalog buku dengan fitur pencarian.
            $books = Book::with('category')
                ->when($search, function ($query) use ($search) {

                    $query->where(function ($q) use ($search) {

                        // Pencarian berdasarkan judul.
                        $q->where('title', 'like', "%{$search}%")

                            // Pencarian berdasarkan penulis.
                            ->orWhere('author', 'like', "%{$search}%")

                            // Pencarian berdasarkan kategori.
                            ->orWhereHas('category', function ($categoryQuery) use ($search) {
                                $categoryQuery->where('name', 'like', "%{$search}%");
                            });

                    });

                })
                ->latest()
                ->paginate(5)
                ->withQueryString();

            // Statistik peminjaman.
            $totalLoans = $user->bookLoans()->count();

            $activeLoans = $user->bookLoans()
                ->where('status', 'approved')
                ->count();

            $completedLoans = $user->bookLoans()
                ->where('status', 'returned')
                ->count();

            // Total denda yang belum dibayar.
            $unpaidFine = Fine::where('status', 'unpaid')
                ->whereHas('bookReturn.loanDetail.bookLoan', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->sum('amount');

            // Lima transaksi peminjaman terbaru.
            $recentLoans = $user->bookLoans()
                ->with('loanDetails.book')
                ->latest()
                ->take(5)
                ->get();

            return view('anggota.dashboard', compact(
                'books',
                'categories',
                'search',
                'totalLoans',
                'activeLoans',
                'completedLoans',
                'unpaidFine',
                'recentLoans'
            ));

        })->name('dashboard');



        Route::get('/books/{book}', [AnggotaBookController::class, 'show'])
            ->name('books.show');

        Route::post('/books/{book}/loans', [BookLoanController::class, 'store'])
            ->name('books.loans.store');

        Route::get('/loans', [BookLoanController::class, 'index'])
            ->name('loans.index');

    });