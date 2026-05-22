<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelabuhanController;
use App\Http\Controllers\KapalController;
use App\Http\Controllers\KeberangkatanController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('pelabuhan', PelabuhanController::class)->names('pelabuhan');
Route::resource('kapal', KapalController::class)->names('kapal');
Route::resource('keberangkatan', KeberangkatanController::class)->names('keberangkatan');
