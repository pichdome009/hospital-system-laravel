<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {

    // ── Dashboard (role-aware) ──
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');

    // ── Appointments ──
    // All roles: view appointments
    Route::get('/appointments',      [AppointmentController::class, 'index'])->name('appointments.index');

    // Patient only: book appointment
    Route::middleware('patient')->group(function () {
        Route::get('/appointments/create',  [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('/appointments',        [AppointmentController::class, 'store'])->name('appointments.store');
        Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
    });

    // Doctor + Admin: update appointment status
    Route::middleware('doctor')->group(function () {
        Route::put('/appointments/{id}/status', [AppointmentController::class, 'updateStatus'])
             ->name('appointments.status');
    });

    // ── Medical Records ──
    // Patient + Doctor + Admin: view records
    Route::get('/records', [MedicalRecordController::class, 'index'])->name('records.index');

    // Doctor + Admin: create & delete records
    Route::middleware('doctor')->group(function () {
        Route::get('/records/create',  [MedicalRecordController::class, 'create'])->name('records.create');
        Route::post('/records',        [MedicalRecordController::class, 'store'])->name('records.store');
        Route::delete('/records/{id}', [MedicalRecordController::class, 'destroy'])->name('records.destroy');
    });

    // ── Admin only ──
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users',             [UserController::class, 'index'])->name('users');
        Route::put('/users/{id}/role',   [UserController::class, 'updateRole'])->name('users.role');
        Route::delete('/users/{id}',     [UserController::class, 'destroy'])->name('users.destroy');
    });
});

require __DIR__ . '/auth.php';