<?php


use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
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
Route::get('/login', [LoginController::class, 'loginPage'])->name('login') ;
Route::post('/login', [LoginController::class, 'login']) ;
Route::get('/register', [RegisterController::class, 'registerPage']) ;
Route::post('/register', [RegisterController::class, 'register']) ;
Route::get('/logout', [MainController::class, 'logout'])->middleware('auth') ;
Route::get('/profile', [ProfileController::class, 'profile'])->middleware('auth') ;
Route::get('/profile/history', [ProfileController::class, 'history'])->middleware('auth') ;
Route::get('/cart', [CartController::class, 'cart'])->middleware('auth') ;
Route::get('/order/create', [OrderController::class, 'create'])->middleware('auth') ;
Route::post('/order/create', [OrderController::class, 'store'])->middleware('auth') ;
Route::get('/cart/add/{id}', [CartController::class, 'add'])->middleware('auth') ;
Route::get('/cart/minus/{id}', [CartController::class, 'minus'])->middleware('auth') ;
Route::get('/cart/destroy/{id}', [CartController::class, 'destroy'])->middleware('auth') ;
Route::get('/cart/clear', [CartController::class, 'clearAll'])->middleware('auth') ;
Route::get('/adminpanel', [AdminController::class, 'index'])->middleware('auth') ;
Route::post('/order/changestatus', [AdminController::class, 'changeStatus'])->middleware('auth') ;
Route::post('/application/create', [ApplicationController::class, 'store'])->middleware('auth') ;
Route::get('/applications', [ApplicationController::class, 'index'])->middleware('auth') ;







