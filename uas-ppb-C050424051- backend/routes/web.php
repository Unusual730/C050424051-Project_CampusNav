<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BuildingWebController;
use App\Http\Controllers\Web\ChangeLogWebController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\RoomWebController;
use App\Http\Controllers\Web\ScheduleWebController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard (or login if not authenticated)
Route::get('/', fn () => redirect()->route('admin.dashboard'));

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes (require web auth)
Route::prefix('admin')->name('admin.')->middleware('admin.web')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rooms
    Route::get('/rooms',            [RoomWebController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/create',     [RoomWebController::class, 'create'])->name('rooms.create');
    Route::get('/rooms/{room}/edit',[RoomWebController::class, 'edit'])->name('rooms.edit');

    // Buildings & floor maps
    Route::get('/buildings',                      [BuildingWebController::class, 'index'])->name('buildings.index');
    Route::get('/buildings/{building}/floors',    [BuildingWebController::class, 'floors'])->name('buildings.floors');

    // Schedules
    Route::get('/schedules', [ScheduleWebController::class, 'index'])->name('schedules.index');

    // Change logs
    Route::get('/change-logs', [ChangeLogWebController::class, 'index'])->name('change-logs.index');
});
