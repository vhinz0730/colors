<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\AddColor;
use App\Livewire\DashBoard;
use App\Livewire\WelcomePage;

Route::get('/', WelcomePage::class)->name('welcome-page');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', DashBoard::class)->name('dashboard');
    Route::get('/addcolor', AddColor::class)->name('addcolor');
});
