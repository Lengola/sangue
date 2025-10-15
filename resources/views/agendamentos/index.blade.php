@extends('layouts.layouts')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">
            <i class="bi bi-calendar-check"></i> Gestão de Agendamentos
        </h3>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#createAgendamentoModal">
            <i class="bi bi-plus-circle me-1"></i> Novo Agendamento
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-hover table-bordered">
                    <thead class="table-primary">
                        <tr class="text-center">
                            <th>#</th>
                            <th>Usuário</th>
                            <th>Centro</th>
                            <th>Campanha</th>
                            <th>Data</th>
                            <th>Hora</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agendamentos as $agendamento)
                            <tr class="text-center">
                                <td>{{ $agendamento->id }}</td>
                                <td>{{ $agendamento->user->name ?? '—' }}</td>
                                <td>{{ $agendamento->centro->nome_centro ?? '—' }}</td>
                                <td>{{ $agendamento->campanha->titulo ?? '—' }}</td>
                                <td>{{ \Carbon\Carbon::parse($agendamento->data_agendamento)->format('d/m/Y') }}</td>
                                <td>{{ $agendamento->hora_agendada ?? '—' }}</td>
                                <td>
                                    <span class="badge
                                        @if($agendamento->status == 'confirmado') bg-success
                                        @elseif($agendamento->status == 'pendente') bg-warning text-dark
                                        @elseif($agendamento->status == 'cancelado') bg-danger
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst($agendamento->status) }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-warning me-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editAgendamentoModal{{ $agendamento->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <form action="{{ route('agendamentos.destroy', $agendamento) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Deseja realmente eliminar este agendamento?')">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            {{-- Modal de Edição --}}
                            @include('agendamentos.edit_modal', ['agendamento' => $agendamento])
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>
                                    Nenhum agendamento encontrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal de Criação --}}
@include('agendamentos.create_modal')
@endsection
