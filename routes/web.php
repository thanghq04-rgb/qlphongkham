<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ActivityNewsController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Customer\AppointmentController as CustomerAppointmentController;
use App\Http\Controllers\Customer\DoctorController as CustomerDoctorController;
use Illuminate\Support\Facades\Route;

// Test route
Route::get('/test', [\App\Http\Controllers\TestController::class, 'index']);

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Customer routes
Route::prefix('doctors')->name('doctors.')->group(function () {
    Route::get('/', [CustomerDoctorController::class, 'index'])->name('index');
    Route::get('/{doctor}', [CustomerDoctorController::class, 'show'])->name('show');
});

Route::get('/appointments/create', [CustomerAppointmentController::class, 'create'])->name('appointments.create');
Route::post('/appointments', [CustomerAppointmentController::class, 'store'])->name('appointments.store');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Activity News routes
    Route::resource('activity-news', ActivityNewsController::class);

    // Doctor routes
    Route::resource('doctors', DoctorController::class);

    // Appointment routes
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}/edit', [AdminAppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('/appointments/{appointment}', [AdminAppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{appointment}', [AdminAppointmentController::class, 'destroy'])->name('appointments.destroy');

    // Statistics routes
    Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics.index');
});

