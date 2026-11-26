<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GeocodeController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\TenantMapController; 
use App\Http\Controllers\TenantDocumentController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Langsung arahkan ke login
Route::redirect('/', '/login');

Route::middleware(['auth'])->group(function () {

    // Semua user bisa
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Khusus Administrator
    Route::middleware(['role:admin'])->group(function () {

        // Tenant
        Route::get('/tenant/recycle', [TenantController::class, 'recycleBin'])
            ->name('tenant.recycle');

        Route::put('/tenant/{id}/restore', [TenantController::class, 'restore'])
            ->name('tenant.restore');

        Route::delete('/tenant/{id}/force-delete', [TenantController::class, 'forceDelete'])
            ->name('tenant.forceDelete');

        Route::get('/tenant/export', [TenantController::class, 'export'])
            ->name('tenant.export');

        Route::get('/tenant/peta-lokasi', [TenantMapController::class, 'index'])
            ->name('tenant.map');
            
        Route::resource('tenant', TenantController::class);

        // F3: dokumen tenant hanya bisa dibuka lewat route ini (login + admin)
        Route::get('/tenant-document/{document}', [TenantDocumentController::class, 'show'])
            ->name('tenant.document.show');

        // Reminder
        Route::get('/reminder-kontrak', [ReminderController::class, 'index'])
            ->name('reminder.index');

        // Activity Log
        Route::get('/activity-log', [ActivityLogController::class, 'index'])
            ->name('activity-log.index');

        // Management User
        Route::get('/management-user', [UserManagementController::class, 'index'])
            ->name('user-management.index');

        Route::post('/management-user', [UserManagementController::class, 'store'])
            ->name('user-management.store');

        Route::put('/management-user/{user}', [UserManagementController::class, 'update'])
            ->name('user-management.update');

        Route::delete('/management-user/{user}', [UserManagementController::class, 'destroy'])
            ->name('user-management.destroy');
            
        Route::get('/geocode/autocomplete', [GeocodeController::class, 'autocomplete'])
            ->name('geocode.autocomplete');

    });

});

// Login / Register / Logout
require __DIR__.'/auth.php';