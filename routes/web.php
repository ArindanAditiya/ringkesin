<?php

use App\Http\Controllers\shorter;
use App\Http\Controllers\Shorter as ControllersShorter;
use App\Http\Controllers\ShorterController;
use App\Models\Shorter as ModelsShorter;
use Illuminate\Support\Facades\Route;

// campakkan user
Route::redirect("/", "/app");

// Route::get('/app', function () {return view('app');});
Route::get("/app", [ShorterController::class, "index"])->name("app");
Route::get("/post", [ShorterController::class, "store"])->name("original.link.insert");


