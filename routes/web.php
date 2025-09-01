<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\TarefaController;

Route::resource('tarefas', TarefaController::class);

Route::post('/tarefas/{id}/toggle-concluida', [TarefaController::class, 'toggleConcluida'])->name('tarefas.toggleConcluida');