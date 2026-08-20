<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $ua = request()->header('User-Agent', '');
    $isMobile = preg_match('/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i', $ua);

    return $isMobile ? view('mobile_dashboard') : view('dashboard');
});

Route::get('/desktop', function () {
    return view('dashboard');
});

Route::get('/mobile', function () {
    return view('mobile_dashboard');
});
