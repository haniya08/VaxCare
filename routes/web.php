<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChildrenController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ParentsController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\ContactController;


// Public Home
Route::get('/', function () {
    return view('frontend-main');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::view('/services', 'services')->name('services');

Route::post('/contact/send', [ContactController::class, 'send'])
    ->name('contact.send');


// Authentication
// Registration Options
Route::view('/register', 'auth.register')->name('register');


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register/parent', [AuthController::class, 'showParentRegister']);
Route::post('/register/parent', [AuthController::class, 'registerParent']);


Route::get('/register/hospital', [AuthController::class, 'showHospitalRegister']);
Route::post('/register/hospital', [AuthController::class, 'registerHospital']);

// Protected Dashboards
Route::middleware(['auth'])->group(function () {

    // Admin
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/profile', [AdminController::class, 'editProfile'])
            ->name('admin.profile.edit');
        Route::put('/admin/profile', [AdminController::class, 'updateProfile'])
            ->name('admin.profile.update');
        Route::put('/admin/profile/password', [AdminController::class, 'updatePassword'])
            ->name('admin.profile.password');

        Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);


        Route::get('/admin/parents', [ParentsController::class, 'index']);

        Route::get('/admin/appointments', [AdminController::class, 'appointments']);
       
       Route::post('/admin/appointments/{id}/approve', [AdminController::class, 'approveAppointment']);
       
       Route::post('/admin/appointments/{id}/reject', [AdminController::class, 'rejectAppointment']);

       Route::get('/admin/children', [AdminController::class, 'children'])->name('admin.children');

       Route::get('/admin/hospitals', [HospitalController::class, 'index'])->name('admin.hospitals');
    });

    Route::get('/admin/vaccination-records',
    [AdminController::class, 'vaccinationRecords']
)->name('admin.vaccination-records');

Route::get('/admin/vaccination-records/export',
    [AdminController::class, 'exportVaccinationRecords']
)->name('admin.vaccination-records.export');

    // Parent


// Parent Profile
Route::get('/parent/profile', [ParentsController::class, 'editProfile']);
Route::put('/parent/profile', [ParentsController::class, 'updateProfile']);
Route::put('/parent/profile/password', [ParentsController::class, 'updatePassword']);

    Route::middleware(['role:parent'])->group(function () {

   Route::get('/parent/dashboard', [ChildrenController::class, 'dashboard']);
   
    Route::get('/parent/children/create', [ChildrenController::class, 'create']);

    Route::post('/parent/children', [ChildrenController::class, 'store']);

    Route::get('/parent/appointments/create', [AppointmentController::class, 'create']);
    
    Route::post('/parent/appointments', [AppointmentController::class, 'store']);

});


// Hospital
Route::middleware(['role:hospital'])->group(function () {

    Route::get('/hospital/dashboard',
        [HospitalController::class, 'dashboard']
    )->name('hospital.dashboard');

    Route::get('/hospital/appointments',
        [HospitalController::class, 'appointments']
    )->name('hospital.appointments');

    Route::post('/hospital/appointments/{appointment}/outcome',
        [HospitalController::class, 'updateOutcome']
    )->name('hospital.appointments.outcome');

    Route::get('/hospital/vaccination-records',
        [HospitalController::class, 'vaccinationRecords']
    )->name('hospital.vaccination-records');

    Route::get('/hospital/patients',
        [HospitalController::class, 'patients']
    )->name('hospital.patients');

});

// Hospital Profile
Route::get('/hospital/profile',
    [HospitalController::class, 'editProfile']
)->name('hospital.profile.edit');

Route::put('/hospital/profile',
    [HospitalController::class, 'updateProfile']
)->name('hospital.profile.update');

Route::put('/hospital/profile/password',
    [HospitalController::class, 'updatePassword']
)->name('hospital.profile.password');


    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
}); 