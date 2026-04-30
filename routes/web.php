<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index.index');
})->name('main.index');

Route::get('/coming-soon', function () {
    return view('index.soon');
})->name('main.soon');
