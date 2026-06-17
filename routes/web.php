<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UploadController;

use Illuminate\Support\Facades\Http;


// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [UploadController::class, 'index']);
Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');
Route::get('/dashboard', [DashboardController::class, 'index']);