<?php
// routes/web.php

use App\Http\Controllers\PatientController;
use App\Http\Controllers\WardController;
use App\Http\Controllers\DoctorTeamController;
use App\Http\Controllers\DoctorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Patient Routes
Route::resource('patients', PatientController::class);
Route::get('/patients/{patient}/transfer', [PatientController::class, 'transferForm'])->name('patients.transfer-form');
Route::post('/patients/{patient}/transfer', [PatientController::class, 'transfer'])->name('patients.transfer');
Route::delete('/patients/{patient}/discharge', [PatientController::class, 'discharge'])->name('patients.discharge');
Route::get('/patients/{patient}/record-treatment', [PatientController::class, 'recordTreatmentForm'])->name('patients.record-treatment-form');
Route::post('/patients/{patient}/record-treatment', [PatientController::class, 'recordTreatment'])->name('patients.record-treatment');
Route::delete('/patients/{patient}/remove-doctor/{doctor}', [PatientController::class, 'removeDoctorTreatment'])->name('patients.remove-doctor-treatment');

// Ward Routes
Route::resource('wards', WardController::class);

// Doctor Team Routes
Route::resource('doctor-teams', DoctorTeamController::class);

// Doctor Routes
Route::resource('doctors', DoctorController::class);
