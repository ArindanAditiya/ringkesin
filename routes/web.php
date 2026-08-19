<?php

use App\Http\Controllers\shorter;
use App\Http\Controllers\Shorter as ControllersShorter;
use App\Http\Controllers\ShorterController;
use App\Models\Shorter as ModelsShorter;
use Illuminate\Support\Facades\Route;

// campakkan user
// Route::redirect("/", "/app");

// Route::get('/app', function () {return view('app');});
Route::get("/", [ShorterController::class, "index"])->name("app");
Route::post("/post", [ShorterController::class, "store"])->name("original.link.insert");
Route::get("{short:short_link}", [ShorterController::class, "redirect"]);


