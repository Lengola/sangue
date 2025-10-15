<?php

namespace App\Http\Controllers;

use App\Models\Doacao;
use App\Models\Agendamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoacaoController extends Controller
{
    /**
     * 🔹 Exibir todas as doações
     */
    public function index()
    {
        $user = Auth::user();

        // Se for médico, mostra apenas as doações do seu centro
        if ($user->medico) {
            $doacoes = Doacao::where('centro_id', $user->medico->centro_id)
                ->with(['medico.user', 'centro', 'agendamento.doador.user'])
                ->latest()
                ->get();
        } else {
            $doacoes = Doacao::with(['medico.user', 'centro', 'agendamento.doador.user'])
                ->latest()
                ->get();
        }

        return view('doacoes.index', compact('doacoes'));
    }

    /**
     * 🔹 Formulário de criação
     */
    public function create()
    {
        $user = Auth::user();

        if (!$user->medico) {
            return redirect()->back()->with('error', '⚠️ Apenas médicos podem registrar doações.');
        }

        $agendamentos = Agendamento::with(['doador.user'])->get();

        return view('doacoes.create', compact('agendamentos'));
    }

    /**
     * 🔹 Armazenar nova doação
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::user();

            if (!$user->medico) {
                return redirect()->back()->with('error', '🚫 Apenas médicos podem registrar doações.');
            }

            $validated = $request->validate([
                'agendamento_id' => 'required|exists:agendamentos,id',
                'data_doacao'    => 'required|date',
                'tipo_doacao'    => 'required|string|max:50',
                'status'         => 'nullable|in:Concluída,Pendente,Cancelada',
                'observacao'     => 'nullable|string|max:1000',
                'volume_ml'      => 'nullable|integer|min:0',
                'estado'         => 'nullable|in:coletada,em_teste,aprovada,rejeitada,processada',
            ]);

            // Preenche campos automáticos
            $validated['medico_id'] = $user->medico->id;
            $validated['centro_id'] = $user->medico->centro_id;

            Doacao::create($validated);

            return redirect()->route('doacoes.index')
                ->with('success', '✅ Doação registrada com sucesso!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', '⚠️ Corrija os erros e tente novamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', '💥 Erro ao registrar doação: ' . $e->getMessage());
        }
    }

    /**
     * 🔹 Exibir detalhes da doação
     */
    public function show(Doacao $doacao)
    {
        $doacao->load(['medico.user', 'centro', 'agendamento.doador.user']);
        return view('doacoes.show', compact('doacao'));
    }

    /**
     * 🔹 Formulário de edição
     */
    public function edit(Doacao $doacao)
    {
        $user = Auth::user();

        if (!$user->medico) {
            return redirect()->back()->with('error', '⚠️ Apenas médicos podem editar doações.');
        }

        if ($doacao->centro_id != $user->medico->centro_id) {
            return redirect()->back()->with('error', '🚫 Você não pode editar doações de outro centro.');
        }

        return view('doacoes.edit', compact('doacao'));
    }

    /**
     * 🔹 Atualizar doação
     */
    public function update(Request $request, Doacao $doacao)
    {
        try {
            $user = Auth::user();

            if (!$user->medico) {
                return redirect()->back()->with('error', '⚠️ Apenas médicos podem atualizar doações.');
            }

            if ($doacao->centro_id != $user->medico->centro_id) {
                return redirect()->back()->with('error', '🚫 Você não pode editar doações de outro centro.');
            }

            $validated = $request->validate([
                'status'     => 'required|in:Concluída,Pendente,Cancelada',
                'estado'     => 'required|in:coletada,em_teste,aprovada,rejeitada,processada',
                'observacao' => 'nullable|string|max:1000',
            ]);

            $doacao->update($validated);

            return redirect()->route('doacoes.index')
                ->with('success', '✅ Doação atualizada com sucesso!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', '⚠️ Corrija os erros e tente novamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', '💥 Erro ao atualizar doação: ' . $e->getMessage());
        }
    }

    /**
     * 🔹 Excluir doação
     */
    public function destroy(Doacao $doacao)
    {
        try {
            $user = Auth::user();

            if (!$user->medico) {
                return redirect()->back()->with('error', '⚠️ Apenas médicos podem excluir doações.');
            }

            if ($doacao->centro_id != $user->medico->centro_id) {
                return redirect()->back()->with('error', '🚫 Você não pode excluir doações de outro centro.');
            }

            $doacao->delete();

            return redirect()->route('doacoes.index')
                ->with('success', '🗑️ Doação removida com sucesso!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', '💥 Erro ao excluir: ' . $e->getMessage());
        }
    }
}
