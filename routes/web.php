<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/menu', function () {
    return view('pages.menu');
});

Route::get('/tentang', function () {
    return view('pages.tentang');
});

Route::get('/kontak', function () {
    return view('pages.kontak');
});

Route::get('/login', function () {
    return view('pages.login');
});

Route::get('/dashboard', function () {
    return view('admin.dashboard');
});