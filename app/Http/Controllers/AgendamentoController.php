<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\User;
use App\Models\Centro;
use App\Models\Campanha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendamentoController extends Controller
{
    public function index()
    {
        $agendamentos = Agendamento::with(['user', 'centro', 'campanha'])
            ->orderBy('data_agendamento', 'desc')
            ->get();

        $usuarios = User::all();
        $centros = Centro::all();
        $campanhas = Campanha::all();

        return view('agendamentos.index', compact('agendamentos', 'usuarios', 'centros', 'campanhas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'           => 'required|exists:users,id',
            'centro_id'         => 'required|exists:centros,id',
            'campanha_id'       => 'nullable|exists:campanhas,id',
            'data_agendamento'  => 'required|date',
            'hora_agendada'     => 'nullable|date_format:H:i',
            'status'            => 'required|in:pendente,confirmado,concluido,cancelado',
            'motivo_cancelamento' => 'nullable|string|max:255',
        ]);

        Agendamento::create($validated);

        return redirect()->route('agendamentos.index')
            ->with('success', '✅ Agendamento criado com sucesso!');
    }

   public function update(Request $request, $id)
{
    $agendamento = Agendamento::findOrFail($id);

    $request->validate([
        'data_agendamento' => 'required|date',
        'hora_agendada' => 'nullable',
        'status' => 'required|in:pendente,confirmado,concluido,cancelado',
        'motivo_cancelamento' => 'nullable|string|max:255',
    ]);

    $agendamento->update([
        'data_agendamento' => $request->data_agendamento,
        'hora_agendada' => $request->hora_agendada,
        'status' => $request->status,
        'motivo_cancelamento' => $request->motivo_cancelamento,
    ]);

    return redirect()->back()->with('success', '✅ Agendamento atualizado com sucesso!');
}


    public function destroy(Agendamento $agendamento)
    {
        $agendamento->delete();

        return redirect()->route('agendamentos.index')
            ->with('success', '🗑️ Agendamento removido com sucesso!');
    }
}
