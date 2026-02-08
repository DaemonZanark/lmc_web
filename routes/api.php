<?php
use App\Http\Controllers\Api\PasswordResetApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ProgrammationApiController;
use App\Http\Controllers\Api\ProfileApiController;
use App\Http\Controllers\Api\DemandesProfilApiController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\TestController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('ping', [TestController::class, 'ping']);


Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login',    [AuthApiController::class, 'login']);

Route::post('password/forgot', [PasswordResetApiController::class, 'sendResetLinkEmail']);
Route::post('password/reset', [PasswordResetApiController::class, 'reset']);

Route::get('/programmation',           [ProgrammationApiController::class, 'index']);
Route::get('/programmation/{manifestation}', [ProgrammationApiController::class, 'show']);

Route::post('/tickets/validate', [TicketController::class, 'validateBillet']);
Route::post('/tickets/show', [TicketController::class, 'showByQr']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me',      [AuthApiController::class, 'me']);

    Route::get('/profile',              [ProfileApiController::class, 'show']);
    Route::put('/profile',              [ProfileApiController::class, 'update']);
    Route::put('/profile/password',     [ProfileApiController::class, 'updatePassword']);
    Route::post('/profile/photo',       [ProfileApiController::class, 'updatePhoto']);

    Route::get('/demandes-profil',      [DemandesProfilApiController::class, 'index']);
    Route::post('/demandes-profil',     [DemandesProfilApiController::class, 'store']);
    Route::get('/my-tickets', [TicketController::class, 'myTickets']);
});
