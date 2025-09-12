@extends('layouts.layouts')

@section('content')
<div class="container">
    <h1 class="mb-4">Agendar Doação</h1>
    <form action="{{ route('agendamentos.store') }}" method="POST" class="user">
        @csrf
        <div class="mb-3">
            <select name="centro_id" class="form-control @error('centro_id') is-invalid @enderror" required>
                <option value="">Selecione um Centro</option>
                @foreach ($centros as $centro)
                    <option value="{{ $centro->id }}" {{ old('centro_id') == $centro->id ? 'selected' : '' }}>
                        {{ $centro->nome_centro }}
                    </option>
                @endforeach
            </select>
            @error('centro_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <input type="date" name="data_agendamento" value="{{ old('data_agendamento') }}" class="form-control @error('data_agendamento') is-invalid @enderror" required>
            @error('data_agendamento')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <input type="time" name="hora_agendamento" value="{{ old('hora_agendamento') }}" class="form-control @error('hora_agendamento') is-invalid @enderror" required>
            @error('hora_agendamento')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block">Agendar</button>
    </form>
</div>
@endsection
