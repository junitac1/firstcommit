<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('auth.login');
});
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'registerPost']);
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/home', function () {
        return view('user.page.home');
    });

    Route::get('/home/allbooks', [UserController::class, 'index'])->name('home.allbooks');
    Route::get('/books/{id}/detail', [UserController::class, 'detail'])->name('books.detail');
    Route::get('/books/{id}/borrow', [UserController::class, 'borrowForm'])->name('books.borrow');
    Route::post('/books/{id}/borrow', [UserController::class, 'borrowStore'])->name('books.store');

    Route::get('/home/history', [UserController::class, 'history'])->name('user.history');
});

// admin access
Route::middleware(['auth', 'admin'])->group(function () {

    // Route::get('/dashboard', fn () => view('dashboard.index'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // userdata
    Route::get('/userdata', [AuthController::class, 'userIndex'])->name('users');
    Route::put('/users/{id}/role', [AuthController::class, 'updateRole']);
    Route::delete('/users/{id}', [AuthController::class, 'destroy'])->name('users.destroy');

    //categories
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::post('/category', [CategoryController::class, 'store']);
    Route::put('/category/{id}', [CategoryController::class, 'update']);
    Route::delete('/category/{id}', [CategoryController::class, 'destroy']);

    //books
    Route::get('/books', [BookController::class, 'index'])->name('books');
    Route::get('/books/create', [BookController::class, 'create']);
    Route::post('/books', [BookController::class, 'store']);
    Route::get('/books/{id}/edit', [BookController::class, 'edit']);
    Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{id}', [BookController::class, 'destroy']);

    //transaction
    Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction');
    Route::get('/transaction/create', [TransactionController::class, 'create']);
    Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');
    Route::get('/transaction/{id}/edit', [TransactionController::class, 'edit']);
    Route::put('/transaction/{id}', [TransactionController::class, 'update'])->name('transaction.update');
    Route::delete('/transaction/{id}', [TransactionController::class, 'destroy'])->name('transaction.destroy');
});