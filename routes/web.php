<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\FuelLogController;
use App\Http\Controllers\MaintenanceRecordController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TransportRouteController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
    Route::get('/forgot-password', [LoginController::class, 'forgot'])->name('password.request');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('drivers', DriverController::class)->middleware('role:admin,supervisor');
    Route::resource('vehicles', VehicleController::class)->middleware('role:admin,supervisor');
    Route::resource('transport-routes', TransportRouteController::class)->middleware('role:admin,supervisor');
    Route::resource('schedules', ScheduleController::class)->middleware('role:admin,supervisor');
    Route::resource('fuel-logs', FuelLogController::class);
    Route::resource('maintenance-records', MaintenanceRecordController::class)->middleware('role:admin,supervisor');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/schedules', [ReportController::class, 'schedules'])->name('reports.schedules');
});
