@extends('layouts.layouts')

@section('content')
<div class="container mt-4">
    <h2>➕ Registrar Nova Doação</h2>

    <form action="{{ route('doacoes.store') }}" method="POST" class="mt-3">
        @csrf

        <div class="mb-3">
            <label class="form-label">Agendamento</label>
            <select name="agendamento_id" class="form-select" required>
                <option value="">-- Selecione --</option>
                @foreach ($agendamentos as $agendamento)
                    <option value="{{ $agendamento->id }}">
                        {{ $agendamento->id }} - {{ $agendamento->doador->user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Data da Doação</label>
                <input type="date" name="data_doacao" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Tipo de Doação</label>
                <select name="tipo_doacao" class="form-select">
                    <option value="Sangue">Sangue</option>
                    <option value="Plaquetas">Plaquetas</option>
                    <option value="Plasma">Plasma</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Volume (ml)</label>
                <input type="number" name="volume_ml" class="form-control" placeholder="Ex: 450">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Observações</label>
            <textarea name="observacao" class="form-control" rows="3" placeholder="Informações adicionais..."></textarea>
        </div>

        <div class="text-end">
            <a href="{{ route('doacoes.index') }}" class="btn btn-secondary">⬅ Voltar</a>
            <button type="submit" class="btn btn-success">💾 Salvar</button>
        </div>
    </form>
</div>
@endsection
