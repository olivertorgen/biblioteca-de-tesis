<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\ThesisController;

// ...otras rutas
Route::resource('theses', ThesisController::class);