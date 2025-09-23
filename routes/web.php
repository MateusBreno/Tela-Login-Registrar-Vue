<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return Inertia::render('Login');
});

Route::get('/registrar', function () {
    return Inertia::render('Registrar');
});
