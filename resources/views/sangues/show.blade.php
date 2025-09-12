@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalhes do Sangue</h1>

    <p><strong>ID:</strong> {{ $sangue->id }}</p>
    <p><strong>Doação ID:</strong> {{ $sangue->doacao_id }}</p>
    <p><strong>Status da Doação:</strong> {{ $sangue->doacao->status }}</p>

    <h4>Resultados dos Exames:</h4>
    <ul>
        <li>Hemoglobina: {{ $sangue->hemoglobina }}</li>
        <li>Hepatite: {{ $sangue->hepatite }}</li>
        <li>HIV: {{ $sangue->hiv }}</li>
        <li>Sífilis: {{ $sangue->sifilis }}</li>
        <li>Malária: {{ $sangue->malaria }}</li>
    </ul>

    <p><strong>Observações:</strong> {{ $sangue->observacoes }}</p>

    <a href="{{ route('sangues.edit', $sangue->id) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('sangues.index') }}" class="btn btn-secondary">Voltar</a>
</div>
@endsection
