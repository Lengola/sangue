<?php


namespace App\Http\Controllers;

use App\Models\Sangue;
use App\Models\Doacao;
use Illuminate\Http\Request;

class SangueController extends Controller
{
   
       public function index()
{
    $sangues = Sangue::with('doacao')->latest()->paginate(10); // ✅ agora funciona com links()
    return view('sangues.index', compact('sangues'));
}
       

    public function create()
    {
        $doacoes = Doacao::where('status', 'PENDENTE')->get();
        return view('sangues.create', compact('doacoes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo_bolsa' => 'required|string|max:255',
            'doacao_id' => 'required|exists:doacoes,id',
            'hemoglobina' => 'required|string',
            'hepatite' => 'required|string',
            'hiv' => 'required|string',
            'sifilis' => 'required|string',
            'malaria' => 'required|string',
            'observacoes' => 'nullable|string'

        ]);

        $sangue = Sangue::create($validated);

        $validated = $request->validate([
    'codigo_bolsa' => 'required|string|max:255',
    'doacao_id' => 'required|exists:doacoes,id',
    'hiv' => 'required|boolean',
    'hepatite_b' => 'required|boolean',
    'hepatite_c' => 'required|boolean',
    'sifilis' => 'required|boolean',
    'malaria' => 'required|boolean',
    'observacoes' => 'nullable|string'
]);

// Ajustar regra para todos positivos
$todosPositivos = $validated['hiv'] && $validated['hepatite_b'] && $validated['hepatite_c'] && $validated['sifilis'] && $validated['malaria'];


        // Verificar se todos exames são positivos
        /*$todosPositivos = $validated['hemoglobina'] === 'positivo'
            && $validated['hepatite'] === 'positivo'
            && $validated['hiv'] === 'positivo'
            && $validated['sifilis'] === 'positivo'
            && $validated['malaria'] === 'positivo';*/

        // Atualizar status da doação
        $doacao = Doacao::find($validated['doacao_id']);
        $doacao->status = $todosPositivos ? 'CONCLUIDA' : 'CANCELADA';
        $doacao->save();

        return redirect()->route('sangues.index')->with('success', 'Registro de sangue criado com sucesso!');
    }

    public function show($id)
    {
        $sangue = Sangue::with('doacao')->findOrFail($id);
        return view('sangues.show', compact('sangue'));
    }

    public function edit($id)
    {
        $sangue = Sangue::findOrFail($id);
        $doacoes = Doacao::all();
        return view('sangues.edit', compact('sangue', 'doacoes'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'doacao_id' => 'required|exists:doacoes,id',
            'hemoglobina' => 'required|string',
            'hepatite' => 'required|string',
            'hiv' => 'required|string',
            'sifilis' => 'required|string',
            'malaria' => 'required|string',
            'observacoes' => 'nullable|string'
        ]);

        $sangue = Sangue::findOrFail($id);
        $sangue->update($validated);

        // Verificar exames novamente
        $todosPositivos = $validated['hemoglobina'] === 'positivo'
            && $validated['hepatite'] === 'positivo'
            && $validated['hiv'] === 'positivo'
            && $validated['sifilis'] === 'positivo'
            && $validated['malaria'] === 'positivo';

        $doacao = Doacao::find($validated['doacao_id']);
        $doacao->status = $todosPositivos ? 'CONCLUIDA' : 'CANCELADA';
        $doacao->save();

        return redirect()->route('sangues.index')->with('success', 'Registro de sangue atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $sangue = Sangue::findOrFail($id);
        $sangue->delete();
        return redirect()->route('sangues.index')->with('success', 'Registro de sangue excluído com sucesso!');
    }
}
