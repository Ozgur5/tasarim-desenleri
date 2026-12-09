<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
// Uygulama rotaları: Sipariş formunu listeleme (GET) ve sipariş kaydetme (POST)
Route::get('/', [OrderController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
