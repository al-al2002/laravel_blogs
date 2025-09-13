<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\blogController;

Route::get("/", [blogController::class, "index"]);
Route::resource("blogs", BlogController::class);
