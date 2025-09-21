<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserControl;

Route::get('/', function () {
    return view('login');
})->name('login');

// Role choice page
Route::get('/register/choice', function () {
    return view('register-choice');
})->name('register.choice');

// Registration forms
Route::get('/register/{role}', [UserControl::class, 'showRegisterForm'])->name('register');
Route::post('/register', [UserControl::class, 'register'])->name('register.submit');

// Login
Route::post('/login', [UserControl::class, 'login'])->name('login.submit');

// Dashboards (protected)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/student', fn() => view('dashboardstudent'))->name('student.dashboard');
    Route::get('/dashboard/landlord', fn() => view('dashboardlandlord'))->name('landlord.dashboard');

Route::middleware('auth')->group(function () {

    // Student dashboard
    Route::get('/dashboard/student', fn() => view('student.dashboard'))->name('student.dashboard');
    Route::get('/student/solo', fn() => view('student.solo'))->name('student.solo');
    Route::get('/student/dou', fn() => view('student.dou'))->name('student.dou');
    Route::get('/student/squad', fn() => view('student.squad'))->name('student.squad');
    Route::get('/student/alltype', fn() => view('student.alltype'))->name('student.alltype');

    // Landlord dashboard
    Route::get('/dashboard/landlord', fn() => view('landlord.dashboard'))->name('landlord.dashboard');
    Route::get('/landlord/solo', fn() => view('landlord.solo'))->name('landlord.solo');
    Route::get('/landlord/dou', fn() => view('landlord.dou'))->name('landlord.dou');
    Route::get('/landlord/squad', fn() => view('landlord.squad'))->name('landlord.squad');
    Route::get('/landlord/alltype', fn() => view('landlord.alltype'))->name('landlord.alltype');

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});

    

 Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');
});

use App\Http\Controllers\StudentController;
use App\Http\Controllers\LandlordController;

// Landlord routes
Route::prefix('landlord')->name('landlord.')->group(function () {
    Route::get('/dashboard', [LandlordController::class, 'dashboard'])->name('dashboard');
    Route::get('/settings', [LandlordController::class, 'settings'])->name('settings');
    Route::get('/solo', [LandlordController::class, 'solo'])->name('solo');
    Route::get('/dou', [LandlordController::class, 'dou'])->name('dou');
    Route::get('/squad', [LandlordController::class, 'squad'])->name('squad');
    Route::get('/alltype', [LandlordController::class, 'alltype'])->name('alltype');
});

// Student routes
Route::prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/settings', [StudentController::class, 'settings'])->name('settings');
    Route::get('/solo', [StudentController::class, 'solo'])->name('solo');
    Route::get('/dou', [StudentController::class, 'dou'])->name('dou');
    Route::get('/squad', [StudentController::class, 'squad'])->name('squad');
    Route::get('/alltype', [StudentController::class, 'alltype'])->name('alltype');
});