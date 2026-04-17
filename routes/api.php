<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/inventories', [InventoryController::class, 'index']);
Route::post('/inventories', [InventoryController::class, 'store']);
Route::get('/inventories/{id}', [InventoryController::class, 'show']); 
Route::put('/inventories/{id}', [InventoryController::class, 'update']); 
Route::delete('/inventories/{id}', [InventoryController::class, 'destory']);