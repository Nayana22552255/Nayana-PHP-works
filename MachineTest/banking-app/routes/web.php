
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TransactionController;


Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/register', [AuthController::class, 'showRegister']) ->name('register');

Route::post('/register', [AuthController::class, 'register']) ->name('register.submit');

Route::get('/login', [AuthController::class, 'showLogin']) ->name('login');

Route::post('/login', [AuthController::class, 'login']) ->name('login.submit');


Route::middleware('auth')->group(function () {

    Route::get('/home', [HomeController::class, 'index']) ->name('home');

    Route::get('/deposit', [TransactionController::class, 'depositForm']) ->name('deposit.form');

    Route::post('/deposit', [TransactionController::class, 'deposit']) ->name('deposit.store');

    Route::get('/withdrawal', [TransactionController::class, 'withdrawalForm']) ->name('withdrawal.form');

    Route::post('/withdrawal', [TransactionController::class, 'withdrawal']) ->name('withdrawal.store');

    Route::get('/transfer',[TransactionController::class, 'transferForm']) ->name('transfer.form');

    Route::post('/transfer',[TransactionController::class,'transfer']) ->name('transfer.store');

    Route::get('/statement',[TransactionController::class, 'statement'])->name('statement');

    Route::post('/logout', [AuthController::class, 'logout']) ->name('logout');
});
