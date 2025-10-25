<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TaskDependencyController;

Route::group(['prefix' => 'auth'], function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::post('refresh', [AuthController::class, 'refresh'])->middleware('auth:api');
    Route::get('me', [AuthController::class, 'me'])->middleware('auth:api');
});

Route::middleware(['auth:api'])->prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index']);
    Route::post('/', [TaskController::class, 'store'])->middleware('role:manager');            
    Route::get('/{task}', [TaskController::class, 'show']);      
    Route::put('/{task}', [TaskController::class, 'update']);
    Route::get('/{task}/dependencies', [TaskDependencyController::class, 'index']);
    Route::delete('/{task}/dependencies/{dependency}', [TaskDependencyController::class, 'destroy']);
});