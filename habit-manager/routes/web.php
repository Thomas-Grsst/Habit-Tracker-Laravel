<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\HabitLogController;

// Habits
Route::get('/', [HabitController::class, 'index'])->name('habits.index');
Route::get('/habit/create', [HabitController::class, 'create'])->name('habits.create');
Route::post('/habit', [HabitController::class, 'store'])->name('habits.store');
Route::get('/habit/{habit}/edit', [HabitController::class, 'edit'])->name('habits.edit');
Route::put('/habit/{habit}', [HabitController::class, 'update'])->name('habits.update');
Route::delete('/habit/{habit}', [HabitController::class, 'destroy'])->name('habits.destroy');

// Habit Logs (slots)
Route::post('/habit/{habit}/done', [HabitLogController::class, 'markDone'])->name('habit_logs.markDone');
Route::post('/habit/{habit}/undone', [HabitLogController::class, 'markUndone'])->name('habit_logs.markUndone');