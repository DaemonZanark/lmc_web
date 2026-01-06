<?php

use App\Http\Controllers\FormController;
use App\Http\Controllers\ProgrammationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketShopController;
use Illuminate\Support\Facades\Route;
use Symfony\Contracts\EventDispatcher\Event;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Programmation Routes
Route::get('/programmation', [ProgrammationController::class, 'index'])->name('programmation.index');
Route::get('/programmation/{manifestation}', [ProgrammationController::class, 'show'])->name('programmation.show');

Route::get('/billets', [TicketShopController::class, 'index'])->name('tickets.index');


require __DIR__.'/auth.php';
