<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Doador;
use App\Models\Centro;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class CadastroController extends Controller
{
    //

    /**
     * Exibe o formulário de cadastro.
     */
    public function showForm()
    {
        return view('cadastro'); // Blade com o HTML que você forneceu
    }

    /**
     * Processa o cadastro do usuário (doador ou centro).
     */
    public function store(Request $request)
    {
        // Validação básica dos campos principais
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:doador,centro'
        ]);

        DB::beginTransaction();

        try {
            // 1. Criar usuário
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role // role indica o tipo de conta
            ]);

            // 2. Se for doador, criar registro na tabela doadores
            if ($request->role === 'doador') {
                $request->validate([
                    'data_nascimento' => 'nullable|date',
                    'sexo' => 'nullable|in:M,F,O',
                    'tipo_sanguineo' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
                    'telefone' => 'nullable|string|max:20',
                    'endereco' => 'nullable|string|max:255',
                    'peso_kg' => 'nullable|numeric|min:40'
                ]);

                Doador::create([
                    'user_id' => $user->id,
                    'data_nascimento' => $request->data_nascimento,
                    'sexo' => $request->sexo,
                    'tipo_sanguineo' => $request->tipo_sanguineo,
                    'endereco' => $request->endereco,
                    'telefone' => $request->telefone,
                    'peso' => $request->peso_kg,
                    'ativo' => true
                ]);
            }

            // 3. Se for centro, criar registro na tabela centros
            if ($request->role === 'centro') {
                $request->validate([
                    'nome_centro' => 'required|string|max:255',
                    'endereco_centro' => 'nullable|string|max:255',
                    'telefone_centro' => 'required|string|max:20',
                    'email_centro' => 'nullable|email',
                    'responsavel' => 'nullable|string|max:255'
                ]);

                Centro::create([
                    'user_id' => $user->id,
                    'nome_centro' => $request->nome_centro,
                    'bairro' => $request->endereco_centro,
                    'provincia' => 'Indefinida', // você pode ajustar depois
                    'municipio' => null,
                    'latitude' => 0.0,
                    'longitude' => 0.0,
                    'telefone' => $request->telefone_centro,
                    'email' => $request->email_centro,
                    'responsavel' => $request->responsavel,
                    'ativo' => true
                ]);
            }

            DB::commit();

            return redirect()->route('dashboard')->with('success', 'Cadastro realizado com sucesso!\n Seja Bem vindo '.$request->name);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao cadastrar: ' . $e->getMessage());
        }
    }

    //
}
