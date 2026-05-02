<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/request-demo', [\App\Http\Controllers\LeadController::class, 'store'])->name('request_demo');

// Public Hospital "Mini-Website" Route
Route::get('/h/{id}', [\App\Http\Controllers\HospitalProfileController::class, 'show'])->name('hospital.public_profile');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::middleware(\App\Http\Middleware\SuperAdminMiddleware::class)->prefix('super-admin')->name('super_admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/users/{user}/extend-trial', [\App\Http\Controllers\SuperAdminController::class, 'extendTrial'])->name('extend_trial');
        Route::post('/users/{user}/assign-plan', [\App\Http\Controllers\SuperAdminController::class, 'assignSubscription'])->name('assign_plan');
        Route::post('/users/{user}/toggle-status', [\App\Http\Controllers\SuperAdminController::class, 'toggleStatus'])->name('toggle_status');
    });

    // Hospital Module Routes
    Route::resource('patients', \App\Http\Controllers\PatientController::class);
    Route::resource('doctors', \App\Http\Controllers\DoctorController::class);
    Route::resource('appointments', \App\Http\Controllers\AppointmentController::class);
    Route::resource('billings', \App\Http\Controllers\BillingController::class);
    Route::resource('pharmacies', \App\Http\Controllers\PharmacyController::class);
    Route::resource('lab_tests', \App\Http\Controllers\LabTestController::class);
});

require __DIR__.'/auth.php';
