<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index.index');
})->name('main.index');

Route::get('/coming-soon', function () {
    return view('index.soon');
})->name('main.soon');

Route::get('/tests', function () {
    return view('menu_pages.test');
})->name('main.tests');

Route::get('/councils', function () {
    return view('menu_pages.councils');
})->name('main.councils');

Route::get('/discover', function () {
    return view('menu_pages.discover');
})->name('main.discover');

Route::get('/news', function () {
    return view('menu_pages.news');
})->name('main.news');

Route::get('/views', function () {
    return view('menu_pages.views');
})->name('main.views');

Route::get('/interviews', function () {
    return view('menu_pages.interviews');
})->name('main.interviews');

Route::get('/reviews', function () {
    return view('menu_pages.reviews');
})->name('main.reviews');

Route::get('/perviews', function () {
    return view('menu_pages.perviews');
})->name('main.perviews');

Route::get('/events', function () {
    return view('menu_pages.events');
})->name('main.events');

Route::get('/services', function () {
    return view('menu_pages.services');
})->name('main.services');

Route::get('/about', function () {
    return view('menu_pages.about');
})->name('main.about');
