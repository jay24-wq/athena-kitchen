<?php

use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return back();
})->whereIn('locale', ['id', 'en'])->name('lang.switch');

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

Route::get('/hardware/{slug}', function (string $slug) {
    $devices = config('hardware.devices');

    abort_unless(isset($devices[$slug]), 404);

    return view('detail', [
        'slug' => $slug,
        'device' => [...$devices[$slug], 'slug' => $slug],
        'relatedDevices' => collect($devices)->except($slug)->take(3),
    ]);
})->name('hardware.detail');

Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');

Route::get('/get-demo', function () {
    return view('get-demo');
})->name('get-demo');

Route::view('/quote', 'quote')->name('quote');
