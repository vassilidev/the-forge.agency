<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/ia', 'ia')->name('ia');
Route::view('/mentions-legales', 'cgu')->name('cgu');
