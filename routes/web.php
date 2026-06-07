<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ─────────────────────────────────────────────
// PUBLIC ROUTES
// ─────────────────────────────────────────────

Route::get('/', fn () => view('pages.landing'))->name('landing');

// ─────────────────────────────────────────────
// AUTH ROUTES (Guest only)
// ─────────────────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/login', \App\Livewire\Auth\Login::class)->name('login');
    Route::get('/register', \App\Livewire\Auth\Register::class)->name('register');
});

// ─────────────────────────────────────────────
// LOGOUT
// ─────────────────────────────────────────────

Route::post('/logout', function (Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('landing');
})->middleware('auth')->name('logout');

// ─────────────────────────────────────────────
// ADMIN ROUTES (auth + role:admin)
// ─────────────────────────────────────────────

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');

    // Buku
    Route::get('/books', \App\Livewire\Admin\BookManager::class)->name('books.index');
    Route::get('/books/create', \App\Livewire\Admin\BookForm::class)->name('books.create');
    Route::get('/books/{bookId}/edit', \App\Livewire\Admin\BookForm::class)->name('books.edit');

    // Kategori
    Route::get('/categories', \App\Livewire\Admin\CategoryManager::class)->name('categories.index');

    // Anggota
    Route::get('/members', \App\Livewire\Admin\MemberManager::class)->name('members.index');

    // Peminjaman
    Route::get('/loans/create', \App\Livewire\Admin\LoanCreate::class)->name('loans.create');

    // Pengembalian
    Route::get('/returns', \App\Livewire\Admin\ReturnManager::class)->name('returns.index');

    // Denda
    Route::get('/fines', \App\Livewire\Admin\FineManager::class)->name('fines.index');

    // Laporan
    Route::get('/reports', \App\Livewire\Admin\ReportDashboard::class)->name('reports.index');
});

// ─────────────────────────────────────────────
// MEMBER ROUTES (auth + role:member)
// ─────────────────────────────────────────────

Route::middleware(['auth', 'role:member'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Member\DashboardController::class, 'index'])->name('dashboard');

    // Katalog
    Route::get('/catalog', \App\Livewire\Member\CatalogGrid::class)->name('catalog.index');

    // Pinjaman
    Route::get('/loans', \App\Livewire\Member\LoanHistory::class)->name('loans.index');

    // Profil
    Route::get('/profile', \App\Livewire\Member\ProfileEdit::class)->name('profile.edit');
});
