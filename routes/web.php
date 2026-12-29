<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('portfolio');
});

Route::post('/contact', [ContactController::class, 'submit'])
    ->middleware('throttle:5,1')
    ->name('contact.submit');

// Administration : uniquement en local (voir App\Http\Middleware\LocalOnly)
Route::middleware('local.only')->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/projects');
    Route::resource('projects', \App\Http\Controllers\Admin\ProjectController::class)->except('show');
    Route::resource('skills', \App\Http\Controllers\Admin\SkillController::class)->except('show');
    Route::resource('journeys', \App\Http\Controllers\Admin\JourneyController::class)->except('show');
});
