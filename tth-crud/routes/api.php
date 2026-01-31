<?php

use App\Http\Controllers\Api\CustomerApiController;
use App\Http\Controllers\Api\CustomerTthApiController;
use App\Http\Controllers\Api\CustomerTthDetailApiController;
use Illuminate\Support\Facades\Route;

Route::get('/customers', [CustomerApiController::class, 'index']);
Route::post('/customers', [CustomerApiController::class, 'store']);
Route::get('/customers/{customer}', [CustomerApiController::class, 'show']);
Route::delete('/customers/{customer}', [CustomerApiController::class, 'destroy']);

Route::get('/tths', [CustomerTthApiController::class, 'index']);
Route::post('/tths', [CustomerTthApiController::class, 'store']);
Route::get('/tths/{tth}', [CustomerTthApiController::class, 'show']);
Route::delete('/tths/{tth}', [CustomerTthApiController::class, 'destroy']);

Route::put('/tth-details/{detail}', [CustomerTthDetailApiController::class, 'update']);
