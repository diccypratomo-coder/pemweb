<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

// dashboard admin
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });
});

// dashboard user
Route::middleware(['auth', 'isUser'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    });
});