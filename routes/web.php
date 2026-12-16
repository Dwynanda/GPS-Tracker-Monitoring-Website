<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GpsController;
use App\Http\Controllers\TraccarController;

Route::get('/', [GpsController::class, 'index']);
Route::get('/posisi', [TraccarController::class, 'posisi']);
Route::get('/perangkat', [TraccarController::class, 'perangkat']);
Route::get('/history', [App\Http\Controllers\HistoryKendaraanController::class, 'index']);