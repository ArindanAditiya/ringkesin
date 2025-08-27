<?php

use App\Http\Controllers\shorter;
use App\Http\Controllers\Shorter as ControllersShorter;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main');
});


