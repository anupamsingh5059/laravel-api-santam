<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');
Route::get('/allposts', function () {
    return view('allposts');
});
Route::get('/addposts', function () {
    return view('addposts');
});
