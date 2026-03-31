<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;

/* CONTROLLER */
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\User\LoanController as UserLoanController;
use App\Http\Controllers\UserReviewController;
use App\Http\Controllers\User\BookController as UserBookController;

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Admin\ReturnController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\PetugasController;

use App\Http\Controllers\Petugas\BookController as PetugasBookController;
use App\Http\Controllers\Petugas\DashboardController;

use App\Http\Controllers\Auth\PetugasAuthController;


/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
});


/*
|--------------------------------------------------------------------------
| AUTH BREEZE (LOGIN USER + REGISTER)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';



Route::prefix('petugas')->name('petugas.')->group(function () {

    Route::resource('books', PetugasBookController::class);

    Route::get('/login', [PetugasAuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [PetugasAuthController::class, 'login'])
        ->name('login.process');

    Route::middleware('auth')->get('/dashboard', function () {

        if(auth()->user()->role != 'petugas'){
            abort(403);
        }

        return view('petugas.dashboard');

    })->name('dashboard');

    Route::get('/peminjaman', [DashboardController::class, 'peminjaman'])->name('peminjaman.index');

    Route::put('/approve/{id}', [DashboardController::class, 'approve'])->name('approve');

    Route::put('/reject/{id}', [DashboardController::class, 'reject'])->name('reject');

    Route::get('/pengembalian', [DashboardController::class, 'returns'])
    ->name('pengembalian.index');

    Route::get('/pengembalian/pdf', [DashboardController::class, 'returnsPdf'])
    ->name('pengembalian.pdf');

    Route::post('/logout', function () {

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/petugas/login');

    })->name('logout');

});

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::prefix('user')->name('user.')->middleware('auth')->group(function () {

    Route::get('/dashboard', function () {

        if(auth()->user()->role != 'user'){
            abort(403);
        }

        $books = Book::all();

        return view('user.dashboard', compact('books'));

    })->name('dashboard');


    Route::get('/pinjam/{book}', [UserLoanController::class, 'create'])
        ->name('pinjam.form');

    Route::post('/pinjam/{book}', [UserLoanController::class, 'store'])
        ->name('pinjam');

    Route::get('/riwayat-peminjaman', [UserLoanController::class, 'index'])
        ->name('riwayat_peminjaman');

    Route::post('/kembalikan/{id}', [UserLoanController::class, 'kembalikan'])
        ->name('kembalikan');

    Route::get('/riwayat-pengembalian', [UserLoanController::class, 'riwayatPengembalian'])
        ->name('riwayat_pengembalian');

    Route::get('/ulasan/{id}', [UserReviewController::class, 'create'])
        ->name('ulasan.form');

    Route::post('/review', [UserReviewController::class, 'store'])
        ->name('review.store');

    Route::get('/profile', function () {
        return view('user.profile');
    })->name('profile');

    Route::get('/search', [UserBookController::class, 'search'])
        ->name('books.search');

    Route::get('/cetak/{id}', [UserLoanController::class, 'cetak'])
        ->name('cetak');
});


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('books', AdminBookController::class);

    /* DASHBOARD */
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    });

    /* BOOKS */
    Route::resource('books', BookController::class);

    /* CATEGORY */
    Route::resource('categories', CategoryController::class)
    ->only(['index','create','store','destroy']);

    /* USERS */
    Route::resource('users', UserController::class)
        ->only(['index','destroy']);

    /* PETUGAS */
    Route::get('/petugas', [UserController::class, 'indexPetugas'])
        ->name('petugas.index');

    Route::get('/petugas/create', [UserController::class, 'createPetugas'])
        ->name('petugas.create');

    Route::post('/petugas/store', [UserController::class, 'storePetugas'])
        ->name('petugas.store');

    /* LOANS */
    Route::get('/loans', [LoanController::class, 'adminIndex'])
        ->name('loans.index');

    Route::put('/loans/{id}/approve', [LoanController::class, 'approve'])
        ->name('approve');

    Route::put('/loans/{id}/reject', [LoanController::class, 'reject'])
        ->name('reject');

    /* RETURNS */
    Route::get('/returns', [LoanController::class, 'returns'])
        ->name('returns.index');

    Route::get('/returns/pdf', [LoanController::class, 'returnsPdf'])
        ->name('returns.pdf');

    Route::get('/kembalikan/{id}', [ReturnController::class, 'kembalikan'])
        ->name('kembalikan');

    /* REVIEWS */
    Route::get('/reviews', [ReviewController::class, 'index'])
        ->name('reviews.index');

    Route::delete('/petugas/{id}', [PetugasController::class, 'destroy'])->name('petugas.destroy');

});