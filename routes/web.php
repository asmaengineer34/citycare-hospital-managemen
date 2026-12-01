<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['role:admin'])->group(function () {
        Route::resource('departments', DepartmentController::class);
        Route::resource('doctors', DoctorController::class);
    });

    Route::middleware(['role:admin,receptionist,doctor'])->group(function () {
        Route::get('patients', [PatientController::class, 'index'])->name('patients.index');
    });
    Route::middleware(['role:admin,receptionist'])->group(function () {
        Route::resource('patients', PatientController::class)->except(['index']);
    });

    Route::get('/appointments/booked-slots', [AppointmentController::class, 'bookedSlots'])->name('appointments.bookedSlots');
    Route::resource('appointments', AppointmentController::class);
// here waxan ku sameyay waxan ku group gareyay pesapal
    Route::middleware(['role:admin,cashier,patient'])->group(function () {
        Route::post('/payments/{payment}/pesapal-pay', [PaymentController::class, 'payWithPesapal'])->name('payments.pesapal.pay');
        Route::get('/payments/pesapal/callback', [PaymentController::class, 'pesapalCallback'])->name('payments.pesapal.callback');
        Route::resource('payments', PaymentController::class);
    });

    Route::middleware(['role:admin,doctor,cashier'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export');
    });
});

require __DIR__.'/auth.php';
