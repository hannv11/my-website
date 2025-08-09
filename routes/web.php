<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OutlookCalendarController;
use App\Http\Controllers\DocumentController;
use App\Models\Blog;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/outlook-calendar/auth', [OutlookCalendarController::class, 'redirectToMicrosoft']);
Route::get('/outlook-calendar/callback', [OutlookCalendarController::class, 'handleMicrosoftCallback']);
Route::get('/outlook-calendar/events', [OutlookCalendarController::class, 'listEvents']);

Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
Route::get('/documents/github', [DocumentController::class, 'githubIndex'])->name('documents.github');
Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/plans', function () {
    return view('plans.index');
})->name('plans.index');

Route::get('/contact', function () {
    return view('contact.index');
})->name('contact.index');

Route::get('/calendar', function () {
    return view('calendar.index');
})->name('calendar.index');
