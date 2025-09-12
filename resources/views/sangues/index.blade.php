@extends('layouts.layouts')

@section('content')
<div class="container">
    <h1 class="mb-4">Lista de Registros de Sangue</h1>
    <a href="{{ route('sangues.create') }}" class="btn btn-primary mb-3">+ Registrar Exame de Sangue</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Doação</th>
                <th>Status da Doação</th>
                <th>Hemoglobina</th>
                <th>Hepatite</th>
                <th>HIV</th>
                <th>Sífilis</th>
                <th>Malária</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sangues as $sangue)
                <tr>
                    <td>{{ $sangue->id }}</td>
                    <td>#{{ $sangue->doacao_id }}</td>
                    <td>
                        @if($sangue->doacao->status == 'CONCLUIDA')
                            <span class="badge bg-success">Concluída</span>
                        @elseif($sangue->doacao->status == 'PENDENTE')
                            <span class="badge bg-warning">Pendente</span>
                        @else
                            <span class="badge bg-danger">Cancelada</span>
                        @endif
                    </td>
                    <td>{{ ucfirst($sangue->hemoglobina) }}</td>
                    <td>{{ ucfirst($sangue->hepatite) }}</td>
                    <td>{{ ucfirst($sangue->hiv) }}</td>
                    <td>{{ ucfirst($sangue->sifilis) }}</td>
                    <td>{{ ucfirst($sangue->malaria) }}</td>
                    <td>
                        <a href="{{ route('sangues.show', $sangue->id) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('sangues.edit', $sangue->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('sangues.destroy', $sangue->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este registro?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Nenhum registro encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $sangues->links() }}
    </div>
</div>
@endsection
