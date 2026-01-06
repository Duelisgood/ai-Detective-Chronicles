<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController; // Pastikan baris ini ada!


Route::get('/', function () {
    return view('welcome');
});

// Route View (Tampilan)
Route::get('/host/{code}/{id}', function ($code, $id) {
    return view('game.host', ['roomCode' => $code, 'playerId' => $id]);
});

Route::get('/player/{code}/{id}', function ($code, $id) {
    return view('game.player', ['roomCode' => $code, 'playerId' => $id]);
});

// Route untuk Halaman Game Over
Route::get('/gameover/{code}', [GameController::class, 'showGameOver'])->name('game.over');

// Route API (Logika Game)
// Kita gunakan prefix 'api/game' agar cocok dengan fetch() di Javascript
Route::prefix('api/game')->group(function () {
    Route::post('/create', [GameController::class, 'createRoom']);
    Route::post('/join', [GameController::class, 'joinRoom']);
    Route::post('/start', [GameController::class, 'startGame']);
    Route::get('/state/{code}/{playerId}', [GameController::class, 'getGameState']);
    Route::post('/vote', [GameController::class, 'submitVote']);
    Route::post('/next-turn', [GameController::class, 'processNextTurn']);
});