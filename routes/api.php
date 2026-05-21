<?php

use App\Http\Controllers\Api\FilterController;
use App\Http\Controllers\Api\GameController;
use Illuminate\Support\Facades\Route;

Route::get('games', [GameController::class, 'index']);
Route::get('games/{game}', [GameController::class, 'show']);
Route::get('filters', [FilterController::class, 'index']);
