<?php

use Illuminate\Support\Facades\Route;
 use App\Http\Controllers\CadastroController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\DoacaoController;
use App\Http\Controllers\SangueController;
use App\Http\Controllers\RequisitosController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/1', function () {
        return view('dashboard');
    })->name('dashboard1');



Route::get('/cadastro', [CadastroController::class, 'showForm'])->name('cadastro.form');
Route::post('/cadastro', [CadastroController::class, 'store'])->name('cadastro.store');




Route::resource('medicos', MedicoController::class);

Route::resource('agendamentos',AgendamentoController::class);

Route::resource('doacoes', DoacaoController::class)->parameters([
    'doacoes' => 'doacao'
]);

Route::resource('sangues', SangueController::class);



Route::get('/requisitos', [RequisitosController::class, 'index'])->name('requisitos.index');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
