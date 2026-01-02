<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TournamentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tournament routes
    Route::resource('tournaments', TournamentController::class);

    // View available tournaments
    Route::get('/tournaments/available', [TournamentController::class, 'availableTournaments'])
        ->name('tournaments.available');

    // Join a tournament
    Route::post('/tournaments/{tournament}/join', [TournamentController::class, 'join'])
        ->name('tournaments.join');

    // View participants of a tournament (for the organizer)
    Route::get('/tournaments/{tournament}/participants', [TournamentController::class, 'participants'])
        ->name('tournaments.participants');

    // Update participant status (approve/reject)
    Route::put('/tournaments/{tournament}/participants/{participant}/update', [TournamentController::class, 'updateParticipantStatus'])
        ->name('tournaments.participant.update');

    //Approve participant
    Route::post('/tournaments/{tournament}/participants/{participant}/approve', [TournamentController::class, 'updateParticipantStatus'])
        ->name('participants.approve');
    
    //Cancel participant    
    Route::post('/tournaments/{tournament}/participants/{participant}/cancel', [TournamentController::class, 'updateParticipantStatus'])
    ->name('participants.cancel');

});

require __DIR__.'/auth.php';
