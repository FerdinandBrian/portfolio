<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', [PortfolioController::class, 'home'])->name('home');

Route::get('/projects/{slug}', [PortfolioController::class, 'project'])->name('projects.show');

Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');

Route::get('/gallery', [PortfolioController::class, 'gallery'])->name('gallery');