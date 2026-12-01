
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\UserController;

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

// Route logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    })->name('home');

    // User Management: Hanya Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

    // Book Management
    Route::resource('books', BookController::class);

    // Kategori: Hanya Admin yang bisa mengelola
    Route::middleware('role:admin')->group(function () {
        Route::get('/categories/create', [CategoryController::class, 'create'])
            ->name('categories.create');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
            ->name('categories.edit');

        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');
    });

    // Kategori: Admin dan Petugas hanya bisa melihat
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');

        Route::get('/categories/{category}', [CategoryController::class, 'show'])
            ->name('categories.show');
    });

    // Member Management
    Route::get('/members', [MemberController::class, 'index'])
        ->name('members.index');

    Route::get('/members/create', [MemberController::class, 'create'])
        ->name('members.create');

    Route::post('/members', [MemberController::class, 'store'])
        ->name('members.store');

    Route::get('/members/{id}/edit', [MemberController::class, 'edit'])
        ->name('members.edit');

    Route::put('/members/{id}', [MemberController::class, 'update'])
        ->name('members.update');

    Route::delete('/members/{id}', [MemberController::class, 'destroy'])
        ->name('members.destroy');

    Route::get('/members/{id}', [MemberController::class, 'show'])
        ->name('members.show');

    // Borrowing Management: Hanya pengguna yang sudah login
    Route::get('/borrowings', [BorrowingController::class, 'index'])
        ->name('borrowings.index');

    Route::get('/borrowings/create', [BorrowingController::class, 'create'])
        ->name('borrowings.create');

    Route::post('/borrowings', [BorrowingController::class, 'store'])
        ->name('borrowings.store');

    Route::get('/borrowings/{id}', [BorrowingController::class, 'show'])
        ->name('borrowings.show');

    Route::post('/borrowings/{id}/return', [BorrowingController::class, 'returnBorrowing'])
        ->name('borrowings.return');
});
