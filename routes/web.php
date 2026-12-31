<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('locale/{locale}', LocaleController::class)
    ->whereIn('locale', config()->array('site.locales'))
    ->name('locale.update');

Route::get('about', AboutController::class)->name('about');

Route::get('careers', CareerController::class)->name('careers');
Route::post('careers/applications', [JobApplicationController::class, 'store'])
    ->middleware('throttle:job-applications')
    ->name('careers.applications.store');

// The same form under two headings.
Route::inertia('contact', 'Contact', [
    'heading' => 'contact.heading',
    'intro' => 'contact.intro',
])->name('contact');
Route::inertia('contact/project', 'Contact', ['heading' => 'contact.project_heading'])->name('contact.project');
Route::post('contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:contact-messages')
    ->name('contact.store');

Route::get('services', [ServiceController::class, 'index'])->name('services.index');
Route::get('services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::inertia('grants', 'Grants')->name('grants');
