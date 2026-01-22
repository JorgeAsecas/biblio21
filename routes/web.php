<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ConController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IdeaController;

//Route::get('/index', [ConController::class, 'index'])->name('con.index');
//Route::get('/crear', [ConController::class, 'create'])->name('con.crear');
Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard',  function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/ideas', [IdeaController::class, 'index'])->name('ideas.index');
Route::get('/ideas/crear', [IdeaController::class, 'create'])->name('ideas.create');
Route::post('/ideas/crear', [IdeaController::class, 'store'])->name('ideas.store');
Route::get('/ideas/editar/{idea}', [IdeaController::class, 'edit'])->name('ideas.edit');
Route::put('/ideas/editar/{idea}', [IdeaController::class, 'update'])->name('ideas.update');
Route::get('/ideas/{idea}', [IdeaController::class, 'show'])->name('ideas.show');
Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy'])->name('ideas.destroy');
Route::put('/ideas/{idea}', [IdeaController::class, 'synLikes'])->name('ideas.likes');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
