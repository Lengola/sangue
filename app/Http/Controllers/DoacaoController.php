<?php

namespace App\Http\Controllers;

use App\Models\Doacao;
use App\Models\Agendamento;
use Illuminate\Http\Request;

class DoacaoController extends Controller
{
    public function index()
    {
        $doacoes = Doacao::with('agendamento')->latest()->paginate(10);
        return view('doacoes.index', compact('doacoes'));
    }

    public function create()
    {
        $agendamentos = Agendamento::where('status', 'Confirmado')->get();
        return view('doacoes.create', compact('agendamentos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'agendamento_id' => 'required|exists:agendamentos,id',
            'data_doacao' => 'required|date',
            'tipo_doacao' => 'required|string|max:50',
            'status' => 'required|in:Concluída,Pendente,Cancelada',
            'observacao' => 'nullable|string',
        ]);

        Doacao::create($request->all());

        return redirect()->route('doacoes.index')->with('success', 'Doação cadastrada com sucesso!');
    }

    public function show(Doacao $doacao)
    {   $doacao->load('agendamento'); // Carrega relacionamento
        return view('doacoes.show', compact('doacao'));
    }

    public function edit(Doacao $doacao)
    {
        $agendamentos = Agendamento::where('status', 'Confirmado')->get();
        return view('doacoes.edit', compact('doacao', 'agendamentos'));
    }

    public function update(Request $request, Doacao $doacao)
    {
        $request->validate([
            'agendamento_id' => 'required|exists:agendamentos,id',
            'data_doacao' => 'required|date',
            'tipo_doacao' => 'required|string|max:50',
            'status' => 'required|in:Concluída,Pendente,Cancelada',
            'observacao' => 'nullable|string',
        ]);

        $doacao->update($request->all());

        return redirect()->route('doacoes.index')->with('success', 'Doação atualizada com sucesso!');
    }

    public function destroy(Doacao $doacao)
    {
        $doacao->delete();
        return redirect()->route('doacoes.index')->with('success', 'Doação excluída com sucesso!');
    }
}
