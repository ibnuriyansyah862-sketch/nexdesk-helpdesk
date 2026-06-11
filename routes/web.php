<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [TicketController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('ticket/{ticket}/close', [TicketController::class, 'close'])->name('ticket.close');
    Route::resource('ticket', TicketController::class);
    Route::resource('category', CategoryController::class);
    Route::resource('reply', ReplyController::class);
    Route::post('ticket/{ticket}/reply', [ReplyController::class, 'storeFromTicket'])->name('ticket.reply.store');
    Route::resource('user', UserController::class);
});




require __DIR__.'/auth.php';
