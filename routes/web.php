<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PredictionController;

Route::get('/predict', [PredictionController::class, 'index'])->name('predict.index');
Route::post('/predict', [PredictionController::class, 'predict'])->name('predict.submit');
Route::get('/', function () {
    return view('welcome');
});
