<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderImportController;

Route::get('/', [OrderImportController::class, 'create']);
Route::post('/', [OrderImportController::class, 'store']);
