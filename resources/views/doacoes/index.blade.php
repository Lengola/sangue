@extends('layouts.layouts')

@section('content')
<div class="container">
    <h1 class="mb-4">Lista de Doações</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('doacoes.create') }}" class="btn btn-primary mb-3">+ Nova Doação</a>

    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Agendamento</th>
                <th>Data Doação</th>
                <th>Tipo</th>
                <th>Status</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($doacoes as $doacao)
                <tr>
                    <td>{{ $doacao->id }}</td>
                    <td>{{ $doacao->agendamento->data_agendamento }} ({{ $doacao->agendamento->hora_agendamento }})</td>
                    <td>{{ $doacao->data_doacao }}</td>
                    <td>{{ $doacao->tipo_doacao }}</td>
                    <td>
                        @if($doacao->status == 'Concluída')
                            <span class="badge bg-success">{{ $doacao->status }}</span>
                        @elseif($doacao->status == 'Pendente')
                            <span class="badge bg-warning">{{ $doacao->status }}</span>
                        @else
                            <span class="badge bg-danger">{{ $doacao->status }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('doacoes.show', $doacao->id) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('doacoes.edit', $doacao->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('doacoes.destroy', $doacao->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir esta doação?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Nenhuma doação cadastrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $doacoes->links() }}
    </div>
</div>
@endsection
