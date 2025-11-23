<?php

use App\Http\Controllers\Api\MoodController;
use App\Http\Controllers\Api\LifeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('mood', MoodController::class);
Route::patch('mood/{mood}/toggle', [MoodController::class, 'toggleStatus']);
Route::patch('mood/{mood}/favourite', [MoodController::class, 'favourited']);

Route::apiResource('life', LifeController::class);
Route::patch('life/{life}/toggle', [LifeController::class, 'toggleStatus']);
Route::patch('life/{life}/favourite', [LifeController::class, 'favourited']);