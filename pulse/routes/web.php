<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonitorController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StatusPageController;
use App\Http\Controllers\PublicStatusPageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Livewire\MonitorShow;

Route::get('/', fn () => view('welcome'))->name('welcome');

Route::get('register', [RegisterController::class, 'create'])->name('register')->middleware('guest');
Route::post('register', [RegisterController::class, 'store'])->middleware('guest');

Route::get('login', [LoginController::class, 'create'])->name('login')->middleware('guest');
Route::post('login', [LoginController::class, 'store'])->middleware('guest');

Route::post('logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

Route::resource('status-pages', StatusPageController::class)
    ->only(['index', 'create', 'store', 'destroy'])
    ->middleware('auth');

Route::get('status/{slug}', [PublicStatusPageController::class, 'show'])
    ->name('status-pages.public');
Route::middleware('auth')->group(function () {
    Route::resource('monitors', MonitorController::class)->except(['show']);
    Route::get('/monitors/{monitor}', MonitorShow::class)->name('monitors.show');
    Route::delete('/monitors/{monitor}/history', [MonitorController::class, 'clearHistory'])->name('monitors.history.clear');
    Route::get('/dashboard', [MonitorController::class, 'dashboard'])->name('dashboard');
    // Settings
    Route::get('settings',          [SettingsController::class, 'index'])->name('settings.index');
    Route::put('settings.profile',  [SettingsController::class, 'updateProfile'])->name('settings.profile');
});
