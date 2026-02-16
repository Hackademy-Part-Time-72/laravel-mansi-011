<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodoController::class, 'index'])->name('todo.index');

Route::get('/crea', [TodoController::class, 'create'])->name('todo.create');
Route::post('/salva', [TodoController::class, 'store'])->name('todo.store');

Route::get('/modifica/{todo}', [TodoController::class, 'edit'])->name('todo.edit');
Route::put('/aggiorna/{todo}', [TodoController::class, 'update'])->name('todo.update');

Route::delete('/elimina/{todo}', [TodoController::class, 'destroy'])->name('todo.destroy');
