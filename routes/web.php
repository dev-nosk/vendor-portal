<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;

Route::get('/', [HomeController::class,'index'])->name('classroom');
Route::get('/login', [PageController::class,'login'])->name('login');
Route::get('/oink', [HomeController::class,'oink'])->name('oink');
Route::post('/authenticate', [AuthController::class,'authenticate']);
Route::get('/logout', [AuthController::class,'logout']);
Route::post('/fetchPhonebook', [HomeController::class,'fetchPhonebook']);
Route::post('/printQr', [HomeController::class,'printQr']);
Route::get('/view/{email}', [PageController::class,'view']);

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/insurance', function () {
    return view('insurance.main');
});