<?php

use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// ponytail: public katalog replaces default welcome page
Route::get('/', [EquipmentController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/equipments', [EquipmentController::class, 'index'])->name('equipments.index');
    Route::get('/equipments/{equipment}', [EquipmentController::class, 'show'])->name('equipments.show');
    Route::get('/equipments/{equipment}/qr', [EquipmentController::class, 'qr'])->name('equipments.qr');

    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/{borrowing}', [BorrowingController::class, 'show'])->name('borrowings.show');
    Route::get('/borrowings/{borrowing}/pdf', [BorrowingController::class, 'pdf'])->name('borrowings.pdf');
});

Route::middleware(['auth', 'student:student'])->group(function () {
    Route::get('/carts', [CartController::class, 'index'])->name('carts.index');
    Route::post('/carts', [CartController::class, 'store'])->name('carts.store');
    Route::patch('/carts/{cart}', [CartController::class, 'update'])->name('carts.update');
    Route::delete('/carts/{cart}', [CartController::class, 'destroy'])->name('carts.destroy');

    Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

Route::middleware(['auth', 'admin:admin'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('equipments', EquipmentController::class)->except(['index', 'show']);

    Route::patch('/borrowings/{borrowing}/status', [BorrowingController::class, 'updateStatus'])->name('borrowings.updateStatus');
});
