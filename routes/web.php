<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\MyScholarshipController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('login');
    })->name('login');

    Route::post('/login', [UserController::class, 'loginAuth'])->name('login.auth');

    Route::get('/sign-up', function () {
        return view('signup');
    })->name('sign_up');

    Route::post('/sign-up', [UserController::class, 'signUp'])->name('sign_up.add');
});

Route::get('/pending', [PendingController::class, 'index'])->name('pending.index');
Route::post('/pending/check', [PendingController::class, 'checkStatus'])->name('pending.check');

Route::middleware('auth')->group(function () {
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');

    // Application routes
    Route::middleware('isApplication')->group(function () {
        Route::get('/scholarships', [ScholarshipController::class, 'index'])->name('scholarships.index');
        Route::get('/scholarships/{scholarship}/register', [ScholarshipController::class, 'showRegistrationForm'])->name('scholarships.register');
        Route::post('/scholarships/{scholarship}/register', [RegistrationController::class, 'store'])->name('registrations.store');
        Route::get('/registrations/{registration}/confirmed', [RegistrationController::class, 'confirmed'])->name('registrations.confirmed');
        Route::get('/myscholarships', [MyScholarshipController::class, 'index'])->name('myscholarships.index');
    });

    // Staff routes
    Route::middleware('isStaff')->group(function () {
        Route::get('/staff/dashboard', function () {
            return view('staff.dashboard');
        })->name('staff.dashboard');

        Route::get('/staff/verifications', [VerificationController::class, 'index'])->name('staff.verifications.index');
        Route::get('/staff/verifications/{verification}/verify', [VerificationController::class, 'show'])->name('staff.verifications.show');
        Route::put('/staff/verifications/{verification}/verify', [VerificationController::class, 'update'])->name('staff.verifications.update');
    });

    // Admin routes
    Route::middleware('isAdmin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // Staff management
        Route::get('/admin/staff', [StaffController::class, 'index'])->name('admin.staff.index');
        Route::get('/admin/staff/export/excel', [StaffController::class, 'exportExcel'])->name('admin.staff.export.excel');
        Route::get('/admin/staff/create', [StaffController::class, 'create'])->name('admin.staff.create');
        Route::post('/admin/staff', [StaffController::class, 'store'])->name('admin.staff.store');
        Route::get('/admin/staff/{staff}', [StaffController::class, 'show'])->name('admin.staff.show');
        Route::get('/admin/staff/{staff}/edit', [StaffController::class, 'edit'])->name('admin.staff.edit');
        Route::put('/admin/staff/{staff}', [StaffController::class, 'update'])->name('admin.staff.update');
        Route::delete('/admin/staff/{staff}', [StaffController::class, 'destroy'])->name('admin.staff.destroy');
        Route::patch('/admin/staff/{id}/restore', [StaffController::class, 'restore'])->name('admin.staff.restore');
        Route::delete('/admin/staff/{id}/force-delete', [StaffController::class, 'forceDelete'])->name('admin.staff.force-delete');

        // Scholarship management
        Route::get('/admin/scholarships', [ScholarshipController::class, 'adminIndex'])->name('admin.scholarships.index');
        Route::get('/admin/scholarships/create', [ScholarshipController::class, 'create'])->name('admin.scholarships.create');
        Route::post('/admin/scholarships', [ScholarshipController::class, 'store'])->name('admin.scholarships.store');
        Route::get('/admin/scholarships/{scholarship}', [ScholarshipController::class, 'show'])->name('admin.scholarships.show');
        Route::get('/admin/scholarships/{scholarship}/edit', [ScholarshipController::class, 'edit'])->name('admin.scholarships.edit');
        Route::put('/admin/scholarships/{scholarship}', [ScholarshipController::class, 'update'])->name('admin.scholarships.update');
        Route::delete('/admin/scholarships/{scholarship}', [ScholarshipController::class, 'destroy'])->name('admin.scholarships.destroy');
    });
});
