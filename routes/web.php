<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;

Route::get('/', [FileController::class, 'showUploadForm'])->name('home');
Route::get('/upload', [FileController::class, 'showUploadForm'])->name('file.upload.form'); // ← ДОБАВЬ ЭТО
Route::post('/upload', [FileController::class, 'upload'])->name('file.upload');

Route::get('/f/{uuid}', [FileController::class, 'show'])->name('file.show');
Route::get('/f/{uuid}/download', [FileController::class, 'download'])->name('file.download');
Route::post('/f/{uuid}/password', [FileController::class, 'verifyPassword'])->name('file.password.verify');
Route::get('/qr/{uuid}', [FileController::class, 'qrcode'])->name('file.qrcode');
Route::view('/limit', 'file.limit')->name('file.limit');