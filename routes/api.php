<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\Api\LogoutController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);

// Esta ruta es privada. El guardia (auth:sanctum) pide el token.
Route::middleware('auth:sanctum')->get('/user-profile', function (Request $request) {
    return $request->user(); // Devuelve los datos del usuario dueño del token
});

Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    // Esto crea automáticamente las rutas GET, POST, PUT, DELETE
    Route::apiResource('tasks', TaskController::class);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);
    Route::apiResource('tasks', TaskController::class);
});


