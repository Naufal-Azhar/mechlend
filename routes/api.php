<?php

use App\Http\Controllers\BorrowingController;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());

    Route::get('/equipments', function () {
        return Equipment::with('category')->paginate(12);
    });

    Route::post('/borrowings', [BorrowingController::class, 'store']);
});
