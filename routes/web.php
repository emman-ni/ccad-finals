<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\TechnicianController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::apiResource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::apiResource('employees', EmployeeController::class);
    Route::apiResource('departments', DepartmentController::class)->only(['index', 'store', 'destroy']);
    Route::apiResource('technicians', TechnicianController::class)->only(['index', 'store', 'destroy']);
    Route::apiResource('support-tickets', SupportTicketController::class);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
