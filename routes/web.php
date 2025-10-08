<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\NoteShareController;
use App\Http\Controllers\PublicNoteController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::resource('notes', NoteController::class);
    Route::post('notes/{note}/share', [NoteShareController::class, 'shareToUser'])->name('notes.share');
    Route::delete('notes/{note}/share/{user}', [NoteShareController::class, 'revokeShare'])->name('notes.share.revoke');
    Route::get('/p/{uuid}', [PublicNoteController::class, 'show'])->name('public.notes.show');
    Route::patch('/notes/{note}/toggle-public', [NoteController::class, 'togglePublic'])->name('notes.togglePublic');
});

require __DIR__.'/auth.php';
