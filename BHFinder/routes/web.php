<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserControl;
use App\Http\Controllers\Landlord\RoomController;
use App\Http\Controllers\Student\RoomController as StudentRoomController;
use App\Http\Controllers\CommentController;

// ----------------- Public Routes -----------------
Route::get('/forgot-password', function () {
    return view('forgot-password');
})->name('forgot-password');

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
    Route::get('/dashboard/student', fn() => view('student.dashboard'))->name('student.dashboard');

    Route::get('/student/solo', [StudentRoomController::class, 'solo'])->name('student.solo');
    Route::get('/student/duo', [StudentRoomController::class, 'duo'])->name('student.duo');
    Route::get('/student/squad', [StudentRoomController::class, 'squad'])->name('student.squad');
    Route::get('/student/alltype', [StudentRoomController::class, 'alltype'])->name('student.alltype');

    // Full view of a single room
    Route::get('/student/room/{room}', [StudentRoomController::class, 'show'])->name('student.room.show');

    // ----------------- Landlord -----------------
    Route::get('/dashboard/landlord', fn() => view('landlord.dashboard'))->name('landlord.dashboard');

    // Listing pages
    Route::get('/landlord/solo', [RoomController::class, 'indexSolo'])->name('landlord.solo');
    Route::get('/landlord/duo', [RoomController::class, 'indexDuo'])->name('landlord.duo');
    Route::get('/landlord/squad', [RoomController::class, 'indexSquad'])->name('landlord.squad');
    Route::get('/landlord/alltype', [RoomController::class, 'indexAllType'])->name('landlord.alltype');
    Route::get('/landlord/room/{room}', [RoomController::class, 'show'])->name('landlord.room.show');

    // Room management
    Route::get('/landlord/rooms/create', [RoomController::class, 'create'])->name('landlord.room.create');
    Route::post('/landlord/rooms', [RoomController::class, 'store'])->name('landlord.room.store');
    Route::get('/landlord/rooms/{id}/edit', [RoomController::class, 'edit'])->name('landlord.room.edit');
    Route::put('/landlord/rooms/{id}', [RoomController::class, 'update'])->name('landlord.room.update');
    Route::delete('/landlord/rooms/{id}', [RoomController::class, 'destroy'])->name('landlord.room.destroy');

    // ----------------- Comments -----------------
    Route::post('/rooms/{room}/comments', [CommentController::class, 'store'])->name('rooms.comments.store');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // ----------------- Logout -----------------
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});

// ----------------- Settings -----------------
Route::get('/student/settings', [App\Http\Controllers\Student\SettingsController::class, 'index'])
    ->name('student.settings');
Route::post('/student/settings', [App\Http\Controllers\Student\SettingsController::class, 'update'])
    ->name('student.settings.update');
Route::get('/landlord/settings', [App\Http\Controllers\Landlord\SettingsController::class, 'index'])
    ->name('landlord.settings');
Route::post('/landlord/settings', [App\Http\Controllers\Landlord\SettingsController::class, 'update'])
    ->name('landlord.settings.update');
