<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Homepage', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('products', function () {
    return Inertia::render('Products');
})->name('products');

Route::get('contact', function () {
    return Inertia::render('Contact');
})->name('contact');

Route::get('about', function () {
    return Inertia::render('About');
})->name('about');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
