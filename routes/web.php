<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/ecosystem', function () {
    return view('ecosystem');
})->name('ecosystem');

Route::get('/fitur', function () {
    return view('fitur');
})->name('features');

Route::get('/hardware', function () {
    return view('hardware');
})->name('hardware');

Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');

Route::get('/get-demo', function () {
    return view('get-demo');
})->name('get-demo');

Route::view('/quote', 'quote')->name('quote');
