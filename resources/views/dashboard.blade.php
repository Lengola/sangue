@extends('layouts.layouts')
@section('content')


doa dor<br>
<a href="{{ route("agendamentos.index") }}">Agendar Doação</a><br>
<a href="">Minhas Doações Ver historicos</a><br>
<a href="">Ver centros de saudes associados</a><br>
<a href=""></a>
<a href=""></a>
<a href=""></a>
<br>
centro de saude<br>
📌 Agendamentos<br>
<a href="">Ver Agendamentos</a><br>
<a href="">Confirmar Agendamento</a><br>
📌 Estoque de Sangue<br>
<a href="">- Consultar Estoque</a><br>
<a href=""> - Atualizar Estoque</a><br>
📌 Doações<br>
<a href="">- Registrar Coleta</a><br>
<a href="">- Histórico de Coletas</a><br>
<br>

Medico <br>
📌Agendamentos
<a href="">Lista de Agendamentos</a><br>
<a href="{{ route("sangues.index") }}">sangue exame</a><br>
<a href="">Confirmar Agendamento</a><br>
📌 Doações <br>
<a href="{{ route("doacoes.index") }}">Registrar Doação</a><br>
<a href="">Histórico de Doações</a><br>
📌Doadores <br>
<a href="">Lista de Doadores</a><br>
<a href="">Detalhes do Doador</a><br>


@endsection