
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;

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

    // Halaman utama diarahkan ke daftar buku
    Route::get('/', function () {
        return redirect()->route('books.index');
    })->name('home');

    // CRUD buku
    Route::resource('books', BookController::class);

    // CRUD kategori
    Route::resource('categories', CategoryController::class);

    // Data anggota
    Route::get('/members', [MemberController::class, 'index'])
        ->name('members.index');

    Route::get('/members/{id}', [MemberController::class, 'show'])
        ->name('members.show');
});
