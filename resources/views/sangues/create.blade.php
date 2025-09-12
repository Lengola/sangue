@extends('layouts.layouts')

@section('content')
<div class="container">
    <h1 class="mb-4">Registrar Exame de Sangue</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Ops!</strong> Existem alguns erros no formulário:
            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sangues.store') }}" method="POST">
        @csrf

        <div class="mb-3">
    <label for="codigo_bolsa" class="form-label">Código da Bolsa</label>
    <input type="text" name="codigo_bolsa" id="codigo_bolsa" class="form-control" required>
</div>

        <div class="mb-3">
            <label for="doacao_id" class="form-label">Doação</label>
            <select name="doacao_id" id="doacao_id" class="form-control" required>
                <option value="">Selecione uma Doação</option>
                @foreach($doacoes as $doacao)
                    <option value="{{ $doacao->id }}" {{ old('doacao_id') == $doacao->id ? 'selected' : '' }}>
                        Doação #{{ $doacao->id }} - Status: {{ $doacao->status }}
                    </option>
                @endforeach
            </select>
        </div>

        @foreach(['hiv', 'hepatite_b', 'hepatite_c', 'sifilis', 'malaria'] as $campo)

            <div class="mb-3">
                <label for="{{ $campo }}" class="form-label">{{ ucfirst(str_replace('_',' ', $campo)) }}</label>
                <select name="{{ $campo }}" class="form-control" required>
                    <option value="1" {{ old($campo) == '1' ? 'selected' : '' }}>Positivo</option>
                    <option value="0" {{ old($campo) == '0' ? 'selected' : '' }}>Negativo</option>
                </select>
            </div>
        @endforeach

        <div class="mb-3">
            <label for="observacoes" class="form-label">Observações</label>
            <textarea name="observacoes" class="form-control">{{ old('observacoes') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('sangues.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
