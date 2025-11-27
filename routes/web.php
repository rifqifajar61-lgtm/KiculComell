<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TrainController;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/auth/register', [AuthController::class, 'index']);


Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/login', [AuthController::class, 'indexLogin']);






Route::middleware('auth')->group(function() {
    Route::get('auth/logout', [AuthController::class, 'logout'])->name('logout');

Route::resource('admin/train', TrainController::class)->names('trains');

});



// Routes untuk user tickets
Route::middleware(['auth'])->group(function () {
    Route::resource('member/tickets', TicketController::class)->names('tickets');
});