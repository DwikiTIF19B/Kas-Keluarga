<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SpouseDebtController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/transactions', [DashboardController::class, 'store'])->name('transactions.store');
Route::delete('/transactions/{id}', [DashboardController::class, 'destroy'])->name('transactions.destroy');

// Menu List Hutang ke Istri
Route::get('/hutang-istri', [SpouseDebtController::class, 'index'])->name('debts.index');
Route::post('/hutang-istri', [SpouseDebtController::class, 'store'])->name('debts.store');
Route::patch('/hutang-istri/{id}/toggle', [SpouseDebtController::class, 'markAsPaid'])->name('debts.toggle');
Route::delete('/hutang-istri/{id}', [SpouseDebtController::class, 'destroy'])->name('debts.destroy');
