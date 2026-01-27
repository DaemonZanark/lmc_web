<?php

use Carbon\Traits\ToStringFormat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ProgrammationApiController;

use App\Http\Controllers\Api\TestController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('ping', [TestController::class, 'ping']);

// Faire toute les méthodes destinés à l'api !
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);
});

Route::get('/programmation', [ProgrammationApiController::class, 'index'])->name('api.programmation.index');
Route::get('/programmation/{manifestation}', [ProgrammationApiController::class, 'show'])->name('api.programmation.show');