<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\NoteShareController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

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

});

require __DIR__.'/auth.php';
