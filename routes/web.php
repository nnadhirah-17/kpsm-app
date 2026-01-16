<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\RegistrationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes();

// Route Dashboard
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    
    // 1. Route Pasien
    Route::resource('patients', PatientController::class);

    // 2. Route Dokter 
    Route::resource('doctors', DoctorController::class);

    // 3. Route Obat
    Route::resource('medicines', MedicineController::class);

    // 4. Route Pendaftaran & Transaksi
    Route::resource('registrations', RegistrationController::class);

});