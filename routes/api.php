<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'not.blocked'])
    ->get('/students', [StudentController::class, 'index']);

Route::middleware(['auth:sanctum', 'not.blocked'])
    ->get('/students/{student}', [StudentController::class, 'show']);

Route::middleware(['auth:sanctum', 'not.blocked'])
    ->post('/students', [StudentController::class, 'store']);


Route::middleware(['auth:sanctum', 'not.blocked'])
    ->put('/students/{student}', [StudentController::class, 'update']);
