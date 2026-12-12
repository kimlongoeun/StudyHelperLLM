<?php

use App\Http\Controllers\StudyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudyController::class, 'index'])->name('home');
Route::post('/upload', [StudyController::class, 'upload'])->name('upload');
Route::post('/chat', [StudyController::class, 'chat'])->name('chat');
Route::post('/clear', [StudyController::class, 'clear'])->name('clear');
