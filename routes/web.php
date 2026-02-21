<?php


use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index']) ;
Route::get('/catalog', [MainController::class, 'catalog']) ;
Route::get('/catalog/{part}', [MainController::class, 'catalogchild']) ;
Route::get('/product/{part}', [MainController::class, 'products']) ;
Route::get('/show/{product}', [MainController::class, 'show']) ;
Route::get('/search', [MainController::class, 'search']) ;
Route::get('/login', [LoginController::class, 'loginPage']) ;
Route::post('/login', [LoginController::class, 'login']) ;
Route::get('/register', [RegisterController::class, 'registerPage']) ;
Route::post('/register', [RegisterController::class, 'register']) ;
Route::get('/logout', [MainController::class, 'logout']) ;
Route::get('/profile', [ProfileController::class, 'profile']) ;
Route::get('/cart', [ProfileController::class, 'cart']) ;
Route::get('/application/create', [ApplicationController::class, 'create']) ;
Route::post('/application/create', [ApplicationController::class, 'store']) ;






