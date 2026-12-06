<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\http\Controllers\StudentController;


Route::middleware('guest')->group(function(){

Route::get('/login', [LoginController::class ,'showLogin'])->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.authenticate');

});

Route::middleware('auth')->group(function(){
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/students/create',[StudentController::class, 'create'])->name('students.create');

    Route::post('/students',[StudentController::class, 'store'])->name('students.store');

    Route::get('/students', [StudentController::class, 'index'])->name('students.index');

    Route::post('/logout',[LoginController::class, 'logout'])->name('logout');

    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');

    Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');

    Route::delete('/students/{id}',[StudentController::class, 'destroy'])->name('students.destroy');


});

