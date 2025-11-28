<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TrainController;
use App\Http\Controllers\TicketController;
use App\Http\Middleware\AdminMiddleware;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/auth/register', [AuthController::class, 'index']);


Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/login', [AuthController::class, 'indexLogin']);

 Route::get('auth/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');






Route::middleware(['auth', AdminMiddleware::class])->group(function() {
   

Route::get('admin',[ DashboardController::class, 'index'])->name('admin.dashboard');
Route::resource('admin/train', TrainController::class)->names('trains');

    Route::get('/admin/ticket', [TicketController::class, 'getAll'])
        ->name('admin.tickets.index');
});



// Routes untuk user tickets
Route::middleware(['auth'])->group(function () {
    Route::resource('member/tickets', TicketController::class)->names('tickets');


  Route::get('member/train', [TrainController::class, 'getTrain'])->name('trains.search');

});
