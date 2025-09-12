@extends('layouts.layouts')

@section('content')
<div class="container">
    <h1 class="mb-4">Detalhes da Doação</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $doacao->id }}</p>
            <p><strong>Agendamento:</strong> 
    {{ optional($doacao->agendamento)->data_agendamento ?? 'Não informado' }} 
    ({{ optional($doacao->agendamento)->hora_agendamento ?? '-' }})
</p>

            <p><strong>Data da Doação:</strong> {{ $doacao->data_doacao }}</p>
            <p><strong>Tipo de Doação:</strong> {{ $doacao->tipo_doacao }}</p>
            <p><strong>Status:</strong>
                @if($doacao->status == 'Concluída')
                    <span class="badge bg-success">{{ $doacao->status }}</span>
                @elseif($doacao->status == 'Pendente')
                    <span class="badge bg-warning">{{ $doacao->status }}</span>
                @else
                    <span class="badge bg-danger">{{ $doacao->status }}</span>
                @endif
            </p>
            <p><strong>Observações:</strong> {{ $doacao->observacao ?? 'Nenhuma' }}</p>
        </div>
    </div>

    <a href="{{ route('doacoes.index') }}" class="btn btn-secondary mt-3">Voltar</a>
    <a href="{{ route('doacoes.edit', $doacao->id) }}" class="btn btn-primary">Editar</a>

</div>
@endsection
