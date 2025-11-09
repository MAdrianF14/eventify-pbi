<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\EventController;


Route::get('/', [EventController::class, 'index'])->name('home');


Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');


Route::get('/seminar', function () {
    return redirect()->route('events.index', ['type' => 'seminar']);
})->name('seminar');

Route::get('/workshop', function () {
    return redirect()->route('events.index', ['type' => 'workshop']);
})->name('workshop');

Route::get('/pelatihan', function () {
    return redirect()->route('events.index', ['type' => 'pelatihan']);
})->name('pelatihan');


Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/create', [EventController::class, 'create'])->name('events.create'); // ✅ PINDAH KE SINI
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');


Route::middleware(['auth', 'role:penyelenggara'])->group(function () {
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
});


Route::post('/events/{event}/register', [EventController::class, 'register'])
    ->name('events.register')
    ->middleware(['auth', 'role:peserta']);