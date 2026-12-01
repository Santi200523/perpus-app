<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Models\Book;
use App\Models\Member;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


// ===== ENDPOINT AJAX MODUL PRAKTIKUM =====

Route::get('/ajax/buku', function (Illuminate\Http\Request $request) {
    $search = $request->query('search', '');

    $books = Book::query()
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_buku', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('pengarang', 'like', "%{$search}%")
                  ->orWhere('penerbit', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->limit(50)
        ->get();

    return response()->json($books);
})->name('ajax.buku');

Route::get('/ajax/members', function (Illuminate\Http\Request $request) {
    $search = $request->query('search', '');

    $members = Member::query()
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis_nim', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->limit(50)
        ->get();

    return response()->json($members);
})->name('ajax.members');

Route::get('/ajax/cek-nis-nim', function (Illuminate\Http\Request $request) {
    $nis = trim($request->query('nis_nim', ''));
    $memberId = $request->query('member_id');

    $exists = $nis !== ''
        ? Member::where('nis_nim', $nis)
            ->when($memberId, function ($query, $id) {
                $query->where('id', '!=', $id);
            })
            ->exists()
        : false;

    return response()->json([
        'available' => !$exists,
        'exists' => $exists,
    ]);
})->name('ajax.cek-nis-nim');

// ===== AKHIR ENDPOINT AJAX =====

Route::get('/books/cek-kode', [BookController::class, 'cekKode'])->name('books.cek-kode');
Route::resource('buku', BookController::class);
Route::resource('members', MemberController::class);

require __DIR__.'/auth.php';




Route::middleware('auth')->group(function () {
    Route::resource('loans', \App\Http\Controllers\LoanController::class)
        ->only(['index', 'create', 'store']);

    Route::patch('loans/{loan}/kembalikan', [\App\Http\Controllers\LoanController::class, 'kembalikan'])
        ->name('loans.kembalikan');
});
