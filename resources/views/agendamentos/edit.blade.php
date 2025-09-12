@extends('layouts.layouts')

@section('content')
<div class="container">
    <h2>Editar Agendamento e Triagem</h2>

    <form action="{{ route('agendamentos.update', $agendamento->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Data</label>
            <input type="date" name="data" class="form-control" value="{{ $agendamento->data }}">
        </div>

        <div class="form-group">
            <label>Hora</label>
            <input type="time" name="hora" class="form-control" value="{{ $agendamento->hora }}">
        </div>

        <hr>
        <h4>Dados da Triagem</h4>

        <div class="form-group">
            <label>Pressão Arterial</label>
            <input type="text" name="pressao_arterial" class="form-control" value="{{ $agendamento->triagem->pressao_arterial ?? '' }}">
        </div>

        <div class="form-group">
            <label>Temperatura</label>
            <input type="text" name="temperatura" class="form-control" value="{{ $agendamento->triagem->temperatura ?? '' }}">
        </div>

        <div class="form-group">
            <label>Frequência Cardíaca</label>
            <input type="text" name="frequencia_cardiaca" class="form-control" value="{{ $agendamento->triagem->frequencia_cardiaca ?? '' }}">
        </div>

        <div class="form-group">
            <label>Peso</label>
            <input type="text" name="peso" class="form-control" value="{{ $agendamento->triagem->peso ?? '' }}">
        </div>

        <div class="form-group">
            <label>Altura</label>
            <input type="text" name="altura" class="form-control" value="{{ $agendamento->triagem->altura ?? '' }}">
        </div>

        <div class="form-group">
            <label>Observações</label>
            <textarea name="observacoes" class="form-control">{{ $agendamento->triagem->observacoes ?? '' }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Salvar</button>
    </form>
</div>
@endsection
