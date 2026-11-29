
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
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

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    })->name('home');

    Route::resource('books', BookController::class);

    Route::resource('categories', CategoryController::class);

    Route::get('/members', [MemberController::class, 'index'])->name('members.index');

    Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');

    Route::post('/members', [MemberController::class, 'store'])->name('members.store');

    Route::get('/members/{id}/edit', [MemberController::class, 'edit'])->name('members.edit');

    Route::put('/members/{id}', [MemberController::class, 'update'])->name('members.update');

    Route::delete('/members/{id}', [MemberController::class, 'destroy'])
    ->name('members.destroy');

    Route::get('/members/{id}', [MemberController::class, 'show'])->name('members.show'); 
});