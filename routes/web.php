<?php

use App\Http\Controllers\PrizeController;
use App\Http\Controllers\SimulationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('prizes.index');
});

// Simulation routes
Route::get('/simulation', [SimulationController::class, 'index'])->name('simulation.index');
Route::post('/simulation/run', [SimulationController::class, 'run'])
    ->middleware('throttle:10,1') // 10 requests per minute
    ->name('simulation.run');

// Prize configuration routes
Route::get('/prizes', [PrizeController::class, 'index'])->name('prizes.index');
Route::post('/prizes', [PrizeController::class, 'store'])
    ->middleware('throttle:20,1') // 20 requests per minute
    ->name('prizes.store');
Route::put('/prizes', [PrizeController::class, 'updateBulk'])
    ->name('prizes.updateBulk');
Route::delete('/prizes/{prize}', [PrizeController::class, 'destroy'])
    ->name('prizes.destroy');
