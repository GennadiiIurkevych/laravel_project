<?php

use Illuminate\Support\Facades\Route;


Route::get('/startpage', function () {
    return view('startpage');
});

Route::get('/header', function () {
    return view('header');
});





