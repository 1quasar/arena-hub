<?php

use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TournamentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tournaments.index');
});
Route::get('/torneios', [TournamentController::class, 'index'])->name('tournaments.index');
Route::get('/torneios/criar', [TournamentController::class, 'create'])->name('tournaments.create');
Route::post('/torneios', [TournamentController::class, 'store'])->name('tournaments.store');
Route::get('/torneios/{tournament}', [TournamentController::class, 'show'])->name('tournaments.show');
Route::patch('/torneios/{tournament}/status', [TournamentController::class, 'updateStatus'])->name('tournaments.updateStatus');
Route::post('/equipes', [TeamController::class, 'store'])->name('teams.store');
Route::post('/torneios/{tournament}/inscricoes', [RegistrationController::class, 'store'])->name('registrations.store');
Route::delete('/inscricoes/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');