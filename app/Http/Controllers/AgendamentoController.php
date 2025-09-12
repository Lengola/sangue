<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\User;
use App\Models\Triagem;
use App\Models\Centro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;


class AgendamentoController extends Controller
{
    public function index()
    {
        $agendamentos = Agendamento::with('centro', 'doador')->get();
        return view('agendamentos.index', compact('agendamentos'));
    }

    public function create()
    {
        $centros = Centro::all();
        return view('agendamentos.create', compact('centros'));
    }

    public function store(Request $request) 
{
    $request->validate([
        'centro_id' => 'required|exists:centros,id',
        'data_agendamento' => 'required|date|after_or_equal:today',
        'hora_agendamento' => 'required|date_format:H:i',
    ]);

    // Impedir agendamento duplicado no mesmo dia para o mesmo usuário
    $existeAgendamento = Agendamento::where('user_id', Auth::id())
        ->where('data_agendamento', $request->data_agendamento)
        ->where('centro_id', $request->centro_id)
        ->whereIn('status', ['pendente', 'confirmado'])
        ->exists();

    if ($existeAgendamento) {
        throw ValidationException::withMessages([
            'data_agendamento' => 'Você já possui um agendamento para esta data neste centro.'
        ]);
    }

    Agendamento::create([
        'user_id' => Auth::id(),
        'centro_id' => $request->centro_id,
        'data_agendamento' => $request->data_agendamento,
        'hora_agendamento' => $request->hora_agendamento,
        'status' => 'pendente',
    ]);

    return redirect()->route('agendamentos.index')->with('success', 'Agendamento criado com sucesso!');
}

    public function edit($id)
    {
         $agendamento = Agendamento::with('triagem')->findOrFail($id);
        $centros = Centro::all();
        return view('agendamentos.edit', compact('agendamento', 'centros'));
    }

    public function update(Request $request, $id)
{
    $agendamento = Agendamento::findOrFail($id);
    $agendamento->update($request->only(['data', 'hora', 'status']));

    // Atualizar ou criar triagem
    if ($request->filled(['pressao_arterial', 'temperatura', 'frequencia_cardiaca'])) {
        Triagem::updateOrCreate(
            ['agendamento_id' => $agendamento->id],
            [
                'medico_id' => auth()->user()->medico->id,
                'observacoes' => $request->observacoes,
                'pressao_arterial' => $request->pressao_arterial,
                'temperatura' => $request->temperatura,
                'frequencia_cardiaca' => $request->frequencia_cardiaca,
                'peso' => $request->peso,
                'altura' => $request->altura
            ]
        );
    }

    return redirect()->route('agendamentos.index')->with('success', 'Agendamento atualizado com triagem.');
}

    public function destroy($id)
    {
        Agendamento::destroy($id);
        return redirect()->route('agendamentos.index')->with('success', 'Agendamento removido!');
    }
}
