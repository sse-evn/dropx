<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [FileController::class, 'showUploadForm']);
Route::post('/upload', [FileController::class, 'upload']);
Route::get('/f/{uuid}', [FileController::class, 'download']);
Route::post('/f/{uuid}/verify-password', [FileController::class, 'verifyPassword']);
Route::get('/qr/{uuid}', [FileController::class, 'qrcode']);