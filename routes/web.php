<?php

use App\Http\Controllers\NotificacaoController;
use Illuminate\Support\Facades\Route;
 use App\Http\Controllers\CadastroController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\DoacaoController;
use App\Http\Controllers\SangueController;
use App\Http\Controllers\RequisitosController;
use App\Http\Controllers\TriagemController;

Route::put('/triagens/{triagem}', [TriagemController::class, 'update'])->name('triagens.update1');

Route::get('/', function () {
    return view('welcome');
});
//------------------------------------------------------------------
Route::get('/1', function () {
        return view('dashboard');
    })->name('dashboard1');
//------------------------------------------------------------------


Route::get('/cadastro', [CadastroController::class, 'showForm'])->name('cadastro.form');
Route::post('/cadastro', [CadastroController::class, 'store'])->name('cadastro.store');
//------------------------------------------------------------------



Route::resource('medicos', MedicoController::class);
//------------------------------------------------------------------
Route::resource('agendamentos',AgendamentoController::class);
//------------------------------------------------------------------
Route::resource('doacoes', DoacaoController::class)->parameters([
    'doacoes' => 'doacao'
]);
//------------------------------------------------------------------
Route::resource('sangues', SangueController::class);
//------------------------------------------------------------------


Route::get('/requisitos', [RequisitosController::class, 'index'])->name('requisitos.index');
//------------------------------------------------------------------
use App\Http\Controllers\CampanhaController;

Route::middleware(['auth'])->group(function () {
    Route::resource('campanhas', CampanhaController::class);
});



Route::resource('triagens', TriagemController::class);//triagem


Route::resource('notificacoes', NotificacaoController::class);



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard',[CadastroController::class, 'index'])->name('dashboard');
});
//------------------------------------------------------------------
