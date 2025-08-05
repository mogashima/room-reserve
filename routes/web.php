<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ReservationController;

Route::get('/{any}', function () {
    return view('app');
})->where('any', '^(?!api/).*$');

Route::post('/api/login', [AuthController::class, 'login']);
Route::post('/api/logout', [AuthController::class, 'logout']);
Route::post('/api/register', [AuthController::class, 'register']);


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/api/rooms', [RoomController::class, 'index']);
    Route::post('/api/rooms', [RoomController::class, 'store']);
    Route::put('/api/rooms/{room}', [RoomController::class, 'update']);
    Route::delete('/api/rooms/{room}', [RoomController::class, 'destroy']);

    Route::get('/api/user', [UserController::class, 'show']);

    Route::get('/api/reservations', [ReservationController::class, 'index']);
    Route::post('/api/reservations', [ReservationController::class, 'store']);
    Route::delete('/api/reservations/{id}', [ReservationController::class, 'destroy']);
});