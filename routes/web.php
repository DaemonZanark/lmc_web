<?php

use App\Http\Controllers\OtherController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProgrammationController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\TicketShopController;
use App\Http\Controllers\Web\DemandesProfileController;
use Illuminate\Support\Facades\Route;
use Symfony\Contracts\EventDispatcher\Event;

Route::get('/', [HomeController::class, 'index'])->name('welcome');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/devenir-membre', [DemandesProfileController::class, 'create'])->name('demandes_profile.create');
    Route::post('/devenir-membre', [DemandesProfileController::class, 'store'])->name('demandes_profile.store');
    Route::get('/mes-demandes', [DemandesProfileController::class, 'mesDemandes'])->name('demandes_profile.mes_demandes');
});

Route::get('/about', [OtherController::class, 'about'])->name('about');
Route::get('/contact', [OtherController::class, 'contact'])->name('contact');
Route::get('/CGU', [OtherController::class, 'CGU'])->name('CGU');

// Programmation Routes
Route::get('/programmation', [ProgrammationController::class, 'index'])->name('programmation.index');
Route::get('/programmation/{manifestation}', [ProgrammationController::class, 'show'])->name('programmation.show');

Route::get('/billets', [TicketShopController::class, 'index'])->name('tickets.index');


require __DIR__.'/auth.php';
