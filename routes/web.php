<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/tasks');
    }
    return redirect('/register'); 
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::resource('tasks', TaskController::class);
Route::get('/', function () {
    return auth()->check() ? redirect('/tasks') : redirect('/register');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('tasks', TaskController::class)->except(['show', 'edit', 'create']);
    Route::patch('tasks/{task}/done', [TaskController::class, 'done'])->name('tasks.done');
});

require __DIR__.'/auth.php';
require __DIR__.'/auth.php';
