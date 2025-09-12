@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Registro de Sangue</h1>

    <form action="{{ route('sangues.update', $sangue->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="doacao_id" class="form-label">Doação</label>
            <select name="doacao_id" id="doacao_id" class="form-control" required>
                @foreach($doacoes as $doacao)
                    <option value="{{ $doacao->id }}" {{ $sangue->doacao_id == $doacao->id ? 'selected' : '' }}>
                        Doação #{{ $doacao->id }} - Status: {{ $doacao->status }}
                    </option>
                @endforeach
            </select>
        </div>

        @foreach(['hemoglobina', 'hepatite', 'hiv', 'sifilis', 'malaria'] as $campo)
            <div class="mb-3">
                <label for="{{ $campo }}" class="form-label">{{ ucfirst($campo) }}</label>
                <select name="{{ $campo }}" class="form-control" required>
                    <option value="positivo" {{ $sangue->$campo == 'positivo' ? 'selected' : '' }}>Positivo</option>
                    <option value="negativo" {{ $sangue->$campo == 'negativo' ? 'selected' : '' }}>Negativo</option>
                </select>
            </div>
        @endforeach

        <div class="mb-3">
            <label for="observacoes" class="form-label">Observações</label>
            <textarea name="observacoes" class="form-control">{{ $sangue->observacoes }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>
</div>
@endsection
