@extends('layouts.layouts')

@section('content')
<div class="container">
    <h1 class="mb-4">Cadastrar Doação</h1>
    <form action="{{ route('doacoes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <select name="agendamento_id" class="form-control @error('agendamento_id') is-invalid @enderror" required>
                <option value="">Selecione um Agendamento</option>
                @foreach ($agendamentos as $agendamento)
                    <option value="{{ $agendamento->id }}" {{ old('agendamento_id') == $agendamento->id ? 'selected' : '' }}>
                        {{ $agendamento->id }} - {{ $agendamento->data_agendamento }} ({{ $agendamento->hora_agendamento }})
                    </option>
                @endforeach
            </select>
            @error('agendamento_id') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <input type="date" name="data_doacao" value="{{ old('data_doacao') }}" class="form-control @error('data_doacao') is-invalid @enderror" required>
            @error('data_doacao') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <input type="text" name="tipo_doacao" value="{{ old('tipo_doacao', 'Sangue') }}" class="form-control @error('tipo_doacao') is-invalid @enderror" placeholder="Ex: Sangue, Plasma" required>
            @error('tipo_doacao') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <select name="status" class="form-control">
                <option value="Pendente">Pendente</option>
                <option value="Concluída">Concluída</option>
                <option value="Cancelada">Cancelada</option>
            </select>
        </div>

        <div class="mb-3">
            <textarea name="observacao" class="form-control" placeholder="Observações">{{ old('observacao') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Salvar</button>
    </form>
</div>
@endsection
