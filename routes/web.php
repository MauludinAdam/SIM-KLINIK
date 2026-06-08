<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClinicController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\EmployeesController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\HistoryMedicalRecordController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\MedicationsController;
use App\Http\Controllers\MedicationTypeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientQueueController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;







Route::get('/auth/login', [AuthController::class, 'login'])->name('auth/login');
Route::post('/auth/cekLogin', [AuthController::class, 'cekLogin'])->name('auth/cekLogin');

Route::get('/auth/register', [AuthController::class, 'register'])->name('auth/register');
Route::post('/auth/registerStore', [AuthController::class, 'registerStore'])->name('auth/registerStore');

Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [FrontendController::class, 'index']);

Route::get('/queue', [FrontendController::class, 'queue'])->name('queue');

Route::post('/patient/patientSignUp', [FrontendController::class, 'patientSignUp'])->name('patient.signup');

Route::get('dashboard.index', [DashboardController::class, 'index'])->name('dashboard.index');
Route::resource('dashboard', DashboardController::class);

Route::middleware(['auth','is_admin'])->group(function(){
    Route::resource('patient-queue', PatientQueueController::class);
    Route::resource('medical-record', MedicalRecordController::class);
    Route::resource('doctor', DoctorController::class);
    Route::resource('clinic', ClinicController::class);
    Route::resource('schedule', ScheduleController::class);
    Route::resource('medication', MedicationTypeController::class);
    Route::resource('medikasi', MedicationsController::class);
    Route::get('medikasi/editStock/{id}', [MedicationsController::class, 'editStock'])->name('medikasi.edit_stock');
    Route::post('medikasi/add-stock/{id}', [MedicationsController::class, 'addStock'])->name('medikasi.add_stock');
    Route::resource('employees', EmployeesController::class);
    Route::resource('patient', PatientController::class);
    Route::get('medical-record/details/{id}', [PatientController::class, 'details'])->name('medical-record.details');
    Route::post('patient/{id}/medical-record', [PatientController::class, 'storeMedicalRecord'])->name('patient.medical-record.store');
    Route::resource('daily-report', DailyReportController::class);
});

Route::middleware(['auth','is_super_admin'])->group(function(){
    Route::resource('user', UserController::class);
    Route::resource('setting', SettingController::class);

    Route::get('setting/index', [SettingController::class, 'index'])->name('setting.index');
    Route::get('setting/detail/{id}', [SettingController::class, 'detail'])->name('setting.detail');
    Route::put('setting/update', [SettingController::class, 'update'])->name('setting.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/setting', [SettingController::class, 'edit'])->name('setting.edit');
    Route::patch('/setting', [SettingController::class, 'update'])->name('setting.update');
    Route::delete('/setting', [SettingController::class, 'destroy'])->name('setting.destroy');
});

require __DIR__.'/auth.php';
