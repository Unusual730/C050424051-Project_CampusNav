<?php

use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\ChangeLogController;
use App\Http\Controllers\Api\Admin\FloorAdminController;
use App\Http\Controllers\Api\Admin\RoomAdminController;
use App\Http\Controllers\Api\Admin\ScheduleAdminController;
use App\Http\Controllers\Api\BuildingController;
use App\Http\Controllers\Api\NavigationController;
use App\Http\Controllers\Api\RoomController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES — No authentication required
|--------------------------------------------------------------------------
*/

// Buildings & Floors
Route::get('/buildings', [BuildingController::class, 'index']);
Route::get('/buildings/{id}/floors', [BuildingController::class, 'floors']);
Route::get('/floors/{id}', [BuildingController::class, 'floor']);

// Rooms: search, detail, schedule, status
Route::get('/rooms/search', [RoomController::class, 'search']);
Route::get('/rooms/{id}', [RoomController::class, 'show']);
Route::get('/rooms/{id}/schedule', [RoomController::class, 'schedule']);
Route::get('/rooms/{id}/status', [RoomController::class, 'status']);

// Navigation
Route::get('/navigation/route', [NavigationController::class, 'route']);
Route::get('/navigation/start-points', [NavigationController::class, 'startPoints']);

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        // Room management
        Route::get('/rooms', [RoomAdminController::class, 'index']);
        Route::post('/rooms', [RoomAdminController::class, 'store']);
        Route::put('/rooms/{id}', [RoomAdminController::class, 'update']);
        Route::delete('/rooms/{id}', [RoomAdminController::class, 'destroy']);
        Route::patch('/rooms/{id}/status', [RoomAdminController::class, 'updateStatus']);

        // Floor denah upload
        Route::post('/floors/{id}/upload-denah', [FloorAdminController::class, 'uploadDenah']);

        // Schedule management
        Route::post('/schedules', [ScheduleAdminController::class, 'store']);
        Route::put('/schedules/{id}', [ScheduleAdminController::class, 'update']);
        Route::delete('/schedules/{id}', [ScheduleAdminController::class, 'destroy']);

        // Change log audit trail
        Route::get('/change-logs', [ChangeLogController::class, 'index']);
    });
});
