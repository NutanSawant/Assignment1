<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LeadController;

Route::resource('leads', LeadController::class);
Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::post('/submit-lead', [LandingController::class, 'store'])->name('landing.store');

