@extends('layouts.layouts')

@section('content')
<div class="container">
    <h1 class="mb-4">Agendamentos</h1>
    <a href="{{ route('agendamentos.create') }}" class="btn btn-primary mb-3">Novo Agendamento</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Doador</th>
                <th>Centro</th>
                <th>Data</th>
                <th>Hora</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($agendamentos as $agendamento)
                <tr>
                    <td>{{ $agendamento->doador->name }}</td>
                    <td>{{ $agendamento->centro->nome_centro }}</td>
                    <td>{{ $agendamento->data_agendamento }}</td>
                    <td>{{ $agendamento->hora_agendamento }}</td>
                    <td>{{ ucfirst($agendamento->status) }}</td>
                    <td>
                        <a href="{{ route('agendamentos.edit', $agendamento->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('agendamentos.destroy', $agendamento->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Deseja excluir?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
