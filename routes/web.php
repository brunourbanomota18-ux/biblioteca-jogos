<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JogoController; // <--- SÓ UMA VEZ AQUI

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// --- ROTAS DE JOGOS ---
Route::get('/jogos/create', [JogoController::class, 'create'])->name('jogos.create');
Route::post('/jogos', [JogoController::class, 'store'])->name('jogos.store');
Route::get('/jogos', [JogoController::class, 'index'])->name('jogos.index');

// Rota para apagar um jogo específico (precisa do ID)
Route::delete('/jogos/{id}', [JogoController::class, 'destroy'])->name('jogos.destroy');

// Rota para abrir o formulário de edição
Route::get('/jogos/{id}/edit', [JogoController::class, 'edit'])->name('jogos.edit');

// Rota para salvar as alterações
Route::put('/jogos/{id}', [JogoController::class, 'update'])->name('jogos.update');