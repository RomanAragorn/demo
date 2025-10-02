<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/user', function () {
    return '<h1>Roman Lopez</h1>';
});

Route::get('/employees', function() {
    return '<h1>Employee</h1>';
});