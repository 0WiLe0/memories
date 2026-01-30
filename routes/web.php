<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\MemoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/home', [ MainController::class, 'index'])->middleware('auth')->name('home');

Route::get('/memories', [ MemoryController::class, 'index'])->middleware('auth')->name('memories');
Route::post('/memories', [MemoryController::class, 'store'])->middleware('auth')->name('memories.store');


Route::get('/profile', [ ProfileController::class, 'index'])->middleware('auth')->name('profile.index');


Route::get('/register', [ RegisterController::class , 'create' ])->middleware('guest')->name('register');
Route::post('/register', [ RegisterController::class , 'store' ])->middleware('guest');

Route::get('/login', [ LoginController::class , 'create' ])->middleware('guest')->name('login');
Route::post('/login', [ LoginController::class , 'store' ])->middleware('guest');
Route::get('/logout', [ LoginController::class , 'destroy' ])->middleware('auth')->name('logout');
