<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserControl;
use App\Http\Controllers\Landlord\RoomController;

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

// Protected routes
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

    // Landlord rooms
    Route::prefix('landlord')->name('landlord.')->group(function () {
        Route::get('rooms/create', [RoomController::class, 'create'])->name('room.create');
        Route::post('rooms', [RoomController::class, 'store'])->name('room.store');
    });

    // Logout
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});
