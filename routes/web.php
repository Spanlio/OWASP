<?php

use App\Http\Controllers\Admin\AdministratorController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Available to everyone.
Route::view('/', 'home')->name('home');
Route::view('/security', 'security')->name('security');

// Only for visitors who are not signed in.
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:register');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
});

// Only for signed-in users. auth.session ends other sessions after a password change.
Route::middleware(['auth', 'auth.session'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/username', [ProfileController::class, 'updateUsername'])->name('profile.username');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->middleware('throttle:6,1')->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->middleware('throttle:6,1')->name('profile.destroy');

    // Access to a single ticket is checked in TicketController through TicketPolicy.
    Route::resource('tickets', TicketController::class)
        ->whereNumber('ticket')
        ->middlewareFor('store', 'throttle:tickets');

    Route::middleware('can:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('tickets', AdminTicketController::class)
            ->only(['index', 'show', 'update'])
            ->whereNumber('ticket');

        Route::resource('administrators', AdministratorController::class)
            ->only(['index', 'store', 'destroy'])
            ->parameters(['administrators' => 'user'])
            ->whereNumber('user')
            ->middlewareFor(['store', 'destroy'], 'throttle:6,1');
    });
});
