<?php

use App\Http\Controllers\CommentModerationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MatchManagementController;
use App\Http\Controllers\MatchResultController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\SportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'home'])->name('home');
Route::get('/pertandingan', [EventController::class, 'matches'])->name('matches.index');
Route::get('/pertandingan/jadwal/{sport?}', [EventController::class, 'schedule'])->name('matches.schedule');
Route::get('/tentang', [EventController::class, 'about'])->name('about');

Route::middleware(['auth', 'admin'])->prefix('panitia')->group(function () {
    Route::resource('hasil', MatchResultController::class)
        ->only(['index', 'update'])
        ->parameters(['hasil' => 'sport'])
        ->names('admin.results');

    Route::resource('cabor', SportController::class)
        ->except(['create', 'show', 'edit'])
        ->parameters(['cabor' => 'sport'])
        ->names('admin.sports');

    Route::resource('kontingen', RegionController::class)
        ->except(['create', 'show', 'edit'])
        ->parameters(['kontingen' => 'region'])
        ->names('admin.regions');

    Route::resource('pertandingan', MatchManagementController::class)
        ->except(['create', 'show', 'edit'])
        ->parameters(['pertandingan' => 'matchGame'])
        ->names('admin.matches');

    Route::resource('komentar', CommentModerationController::class)
        ->only(['index', 'destroy'])
        ->parameters(['komentar' => 'comment'])
        ->names('admin.comments');
});

require __DIR__.'/settings.php';
