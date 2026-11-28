<?php

use App\Http\Controllers\CategoriaController;
// Route::view('cliente', 'clientes.index')->name('clientes.index');
// tipo: view (só exibe, sem lógica)
// URI: 'cliente' -> aparece como /cliente na URL
// view: 'clientes.index' -> carrega resources/views/clientes/index.blade.php
// name: 'clientes.index' -> apelido interno da rota

use App\Http\Controllers\ClientesController;
use App\Http\Controllers\OrdemServicoController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\TipoEquipamentoController;
use App\Http\Controllers\TipoServicoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
// URI parametro que eu passo após URL
// Todas as operações dos cadastros exigem o login do starter kit.
Route::middleware('auth')->group(function () {
    Route::resource('tecnico', TecnicoController::class);
    Route::resource('tipo-servico', TipoServicoController::class);
    Route::resource('ordem-servico', OrdemServicoController::class);
    Route::resource('tipo-equipamento', TipoEquipamentoController::class);
    Route::resource('categorias', CategoriaController::class);
    Route::resource('cliente', ClientesController::class);
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Antes era Route::view('dashboard', 'dashboard'), que só exibia a view.
    // Agora usa Route::get com uma função, porque o painel precisa contar os registros de cada cadastro
    // (count() pergunta ao banco quantas linhas a tabela tem) e mandar esses números para a view.
    // Ele segue em ordem, então primeiro precisa estar logado para ter acesso ao dashboard
    Route::get('dashboard', function () {
        return view('dashboard', [
            'totalClientes' => \App\Models\Cliente::count(),
            'totalCategorias' => \App\Models\Categoria::count(),
            'totalTiposServico' => \App\Models\TipoServico::count(),
            'totalTiposEquipamento' => \App\Models\TipoEquipamento::count(),
            'totalOrdensServico' => \App\Models\OrdemServico::count(),
            'totalTecnicos' => \App\Models\Tecnico::count(),
        ]);
    })->name('dashboard');
});

require __DIR__.'/settings.php';
