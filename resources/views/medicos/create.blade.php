@extends('layouts.layouts')

@section('content')
<div class="container">
    <h1 class="mb-4">Cadastrar Médico</h1>
    <form action="{{ route('medicos.store') }}" method="POST" class="user">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <input type="text" name="name" class="form-control" placeholder="Nome completo" required>
            </div>
            <div class="col-md-6 mb-3">
                <input type="email" name="email" class="form-control" placeholder="E-mail" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <input type="password" name="password" class="form-control" placeholder="Senha" required>
            </div>
            <div class="col-md-6 mb-3">
                <input type="text" name="numero_ordem" class="form-control" placeholder="Número de Ordem" required>
            </div>
        </div>

        <div class="mb-3">
            <input type="text" name="especialidade" class="form-control" placeholder="Especialidade" required>
        </div>

        <div class="mb-3">
            <input type="text" name="telefone" class="form-control" placeholder="Telefone">
        </div>

        <div class="mb-3">
            <input type="text" name="bi" class="form-control" placeholder="Bilhete de Identidade">
        </div>

        <button type="submit" class="btn btn-primary btn-block">Salvar</button>
    </form>
</div>
@endsection
