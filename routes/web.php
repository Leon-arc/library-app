<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowRequestController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', HomeController::class)->name('home');

Route::get('/home', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('home');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    // Profile routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [App\Http\Controllers\ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [App\Http\Controllers\ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Book management routes
    Route::get('/books', [BookController::class, 'indexWeb'])->name('books.index.web');
    Route::post('/books', [BookController::class, 'storeWeb'])->name('books.store.web');
    Route::put('/books/{book}', [BookController::class, 'updateWeb'])->name('books.update.web');
    Route::delete('/books/{book}', [BookController::class, 'destroyWeb'])->name('books.destroy.web');
    Route::get('/koleksi-buku', [BookController::class, 'catalog'])->name('books.catalog');
    Route::get('/koleksi-buku/{book}', [BookController::class, 'showCatalogBook'])->name('books.catalog.show');
    Route::post('/koleksi-buku/{book}/borrow', [BookController::class, 'requestBorrow'])->name('books.catalog.borrow');
    Route::post('/koleksi-buku/{book}/review', [BookController::class, 'storeReview'])->name('books.catalog.review');
    Route::get('/pinjaman-saya', [BorrowingController::class, 'myBorrowings'])->name('borrowings.member');
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
    Route::post('/borrowings/{borrowing}/extend', [BorrowingController::class, 'extend'])->name('borrowings.extend');
    Route::get('/riwayat-peminjaman', [BorrowingController::class, 'history'])->name('borrowings.history');

    // Borrow request management
    Route::get('/borrow-requests', [BorrowRequestController::class, 'index'])->name('borrow-requests.index');
    Route::post('/borrow-requests/{borrowRequest}/approve', [BorrowRequestController::class, 'approve'])->name('borrow-requests.approve');
    Route::post('/borrow-requests/{borrowRequest}/reject', [BorrowRequestController::class, 'reject'])->name('borrow-requests.reject');

    // Category management routes
    Route::get('/categories', [CategoryController::class, 'indexWeb'])->name('categories.index.web');
    Route::post('/categories', [CategoryController::class, 'storeWeb'])->name('categories.store.web');
    Route::put('/categories/{category}', [CategoryController::class, 'updateWeb'])->name('categories.update.web');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroyWeb'])->name('categories.destroy.web');

    // Reports routes (Admin only)
    Route::get('/laporan-peminjaman', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan-peminjaman/pdf', [App\Http\Controllers\ReportController::class, 'exportPdf'])->name('reports.export-pdf');

    // Member management (Admin only)
    Route::prefix('admin/members')->name('admin.members.')->group(function () {
        Route::get('/', [MemberController::class, 'index'])->name('index');
        Route::get('/{member}', [MemberController::class, 'show'])->name('show');
        Route::post('/{member}/ban', [MemberController::class, 'ban'])->name('ban');
        Route::put('/{member}/unban', [MemberController::class, 'unban'])->name('unban');
    });
});
