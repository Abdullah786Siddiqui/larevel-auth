<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/',[UserController::class , 'indexpage'])->name('index');
Route::get('/showlogin', [UserController::class, 'showlogin'])->name('showlogin');
Route::get('/showregister', [UserController::class, 'showRegister'])->name('showregister');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');
Route::post('/register', [UserController::class, 'Register'])->name('register');
Route::post('/login', [UserController::class, 'login'])->name('login');




Route::resource('students', StudentController::class);
