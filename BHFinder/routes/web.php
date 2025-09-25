<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserControl;
use App\Http\Controllers\Landlord\RoomController;

// ----------------- Public Routes -----------------
Route::get('/', function () {
    return view('login');
})->name('login');

// Role choice page
Route::get('/register/choice', function () {
    return view('register-choice');
})->name('register.choice');

// Registration
Route::get('/register/{role}', [UserControl::class, 'showRegisterForm'])->name('register');
Route::post('/register', [UserControl::class, 'register'])->name('register.submit');

// Login
Route::post('/login', [UserControl::class, 'login'])->name('login.submit');

// ----------------- Protected Routes -----------------
Route::middleware('auth')->group(function () {

    // ----------------- Student -----------------
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', fn() => view('student.dashboard'))->name('dashboard');
        Route::get('/solo', fn() => view('student.solo'))->name('solo');
        Route::get('/duo', fn() => view('student.duo'))->name('duo');
        Route::get('/squad', fn() => view('student.squad'))->name('squad');
        Route::get('/alltype', fn() => view('student.alltype'))->name('alltype');
    });

    // ----------------- Landlord -----------------
    Route::prefix('landlord')->name('landlord.')->group(function () {
        Route::get('/dashboard', fn() => view('landlord.dashboard'))->name('dashboard');

        // Listing pages
        Route::get('/solo', [RoomController::class, 'indexSolo'])->name('solo');
        Route::get('/duo', [RoomController::class, 'indexDuo'])->name('duo');
        Route::get('/squad', [RoomController::class, 'indexSquad'])->name('squad');
        Route::get('/alltype', [RoomController::class, 'indexAllType'])->name('alltype');

        // Room management
        Route::get('/rooms/create', [RoomController::class, 'create'])->name('room.create');
        Route::post('/rooms', [RoomController::class, 'store'])->name('room.store');

        // Edit / Update Room
        Route::get('/rooms/{id}/edit', [RoomController::class, 'edit'])->name('room.edit');
        Route::put('/rooms/{id}', [RoomController::class, 'update'])->name('room.update');

        // Delete Room
        Route::delete('/rooms/{id}', [RoomController::class, 'destroy'])->name('room.destroy');

        // Delete Room Photo
        Route::delete('/rooms/photos/{id}', [RoomController::class, 'destroyPhoto'])->name('room.photo.destroy');
    });

    // ----------------- Logout -----------------
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});  