<?php

use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return view('Homepage');
});

// About Page
Route::get('/about', function () {
    return view('Aboutpage');
});

// Contact Page
Route::get('/contact', function () {
    return view('Contactpage');
});
