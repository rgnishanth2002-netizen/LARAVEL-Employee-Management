<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\Announcement;
use App\Models\Notice;

/*
|--------------------------------------------------------------------------
| Default Route
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    | Profile Routes (For Breeze Navbar)
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    | Dashboard
    */

Route::get('/dashboard', function () {
    $attendance = Attendance::where('user_id', Auth::id())
        ->whereDate('created_at', today())
        ->latest()
        ->first();

    $notice = Notice::latest()->first();

    return view('dashboard', compact('attendance', 'notice'));
})->name('dashboard');
    /*
    | Attendance AJAX
    */
    Route::post('/check-in', [AttendanceController::class, 'checkin'])
        ->name('checkin');

    Route::post('/check-out', [AttendanceController::class, 'checkout'])
        ->name('checkout');

});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/users', [UserController::class, 'index'])
            ->name('admin.users');

        Route::get('/users/{id}/edit', [UserController::class, 'edit'])
            ->name('admin.users.edit');

        Route::post('/users/{id}', [UserController::class, 'update'])
            ->name('admin.users.update');

        Route::post('/upload-photo', [AdminController::class, 'uploadPhoto'])
            ->name('admin.upload-photo');

        Route::get('/announcements', [AdminController::class, 'index'])
            ->name('admin.announcements');

    });