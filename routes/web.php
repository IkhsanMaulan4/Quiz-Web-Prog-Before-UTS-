<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\WriterController;
use App\Http\Controllers\PostController;

Route::get('/', [PageController::class, 'home']);
Route::get('/about-us', [PageController::class, 'aboutUs']);
Route::get('/writers', [WriterController::class, 'index']);
Route::get('/writer/{writer}', [WriterController::class, 'show']);
Route::get('/category/{category:slug}', [CategoryController::class, 'show']);
Route::get('/post/{post:slug}', [PostController::class, 'show']);
