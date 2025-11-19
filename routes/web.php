<?php

use Illuminate\Support\Facades\Route;
//importamos controlador
use App\Http\Controllers\PostController;


Route::resource('posts', PostController::class);

