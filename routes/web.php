<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DiseaseController;
use App\Http\Controllers\OutpatientController;
use App\Http\Controllers\InpatientController;


Route::resource('doctors', DoctorController::class);
Route::resource('patients', PatientController::class);
Route::resource('diseases', DiseaseController::class);
Route::resource('outpatients', OutpatientController::class);
Route::resource('inpatients', InpatientController::class);
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

