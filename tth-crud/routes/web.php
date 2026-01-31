<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerTthController;
use App\Http\Controllers\CustomerTthDetailController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('customers', CustomerController::class)->except(['edit', 'update']);
Route::resource('tths', CustomerTthController::class)->except(['edit', 'update']);
Route::patch('tths/{tth}/confirm-receipt', [CustomerTthController::class, 'confirmReceipt'])->name('tths.confirm-receipt');

Route::get('tth-details/{detail}/edit', [CustomerTthDetailController::class, 'edit'])->name('tth-details.edit');
Route::put('tth-details/{detail}', [CustomerTthDetailController::class, 'update'])->name('tth-details.update');
