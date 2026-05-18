<?php

use App\Livewire\Notes;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')
        ->name('dashboard');

    Route::redirect('settings', 'settings/profile');

    Route::view('settings/profile', 'settings/profile')
        ->name('settings.profile');

    Route::view('settings/password', 'settings/password')
        ->name('settings.password');

    Route::view('settings/appearance', 'settings/appearance')
        ->name('settings.appearance');

    Route::livewire('notes', Notes::class)
        ->name('notes');

});

require __DIR__.'/settings.php';