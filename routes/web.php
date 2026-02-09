<?php

use App\Http\Controllers\Web\AvisController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\EventController;
use App\Http\Controllers\Web\OtherController;
use App\Http\Controllers\Web\HomeController;
use Symfony\Contracts\EventDispatcher\Event;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\TicketShopController;
use App\Http\Controllers\Web\ProgrammationController;
use App\Http\Controllers\Web\DemandesProfileController;
use App\Http\Controllers\Web\ReservationController;
use App\Http\Controllers\Web\PanierController;
use App\Http\Controllers\Web\PaiementController;

Route::get('/', [HomeController::class, 'index'])->name('welcome');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/devenir-membre', [DemandesProfileController::class, 'create'])->name('demandes.create');
    Route::post('/devenir-membre', [DemandesProfileController::class, 'store'])->name('demandes.store');
    Route::get('/mes-demandes', [DemandesProfileController::class, 'mesDemandes'])->name('demandes.mes-demandes');
    Route::get('/mes-reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/programme/{manifestation}/reservations', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/programmation/{manifestation}/reservation', [ReservationController::class, 'store'])->name('reservations.store');
    Route::post('/programmation/{manifestation}/avis', [AvisController::class, 'store'])->name('programmation.avis.store');
    Route::post('/panier/manifestations/{manifestation}', [PanierController::class, 'add'])->name('panier.add');
    Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
    Route::patch('/panier/manifestations/{manifestation}', [PanierController::class, 'update'])->name('panier.update');
    Route::delete('/panier/manifestations/{manifestation}', [PanierController::class, 'remove'])->name('panier.remove');
    Route::delete('/panier', [PanierController::class, 'clear'])->name('panier.clear');
    Route::post('/panier/checkout', [PanierController::class, 'checkout'])->name('panier.checkout');
    Route::get('/paiement', [PaiementController::class, 'show'])->name('paiement.show');
    Route::post('/paiement/confirmer', [PaiementController::class, 'confirmer'])->name('paiement.confirmer');
    Route::post('/paiement/annuler', [PaiementController::class, 'annuler'])->name('paiement.annuler');
});

Route::get('/actu', [EventController::class, 'actu'])->name('actu');
Route::get('/lieux', [EventController::class, 'lieux'])->name('lieux');
Route::get('/about', [OtherController::class, 'about'])->name('about');
Route::get('/contact', [OtherController::class, 'contact'])->name('contact');
Route::post('/contact/envoyer', [OtherController::class, 'envoyer'])->name('contact.envoyer');
Route::get('/cgu', [OtherController::class, 'cgu'])->name('cgu');

// Programmation Routes
Route::get('/programmation', [ProgrammationController::class, 'index'])->name('programmation.index');
Route::get('/programmation/{manifestation}', [ProgrammationController::class, 'show'])->name('programmation.show');



require __DIR__.'/auth.php';
