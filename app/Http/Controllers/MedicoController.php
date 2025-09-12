<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class MedicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicos = Medico::with('user')->paginate(10);
        return view('medicos.index', compact('medicos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('medicos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'especialidade' => 'required|string|max:100',
            'numero_ordem' => 'required|string|max:50|unique:medicos,numero_ordem',
            'telefone' => 'nullable|string|max:20',
            'bi' => 'nullable|string|max:20'
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make("m12345678"),
                'role' => 'medico'
            ]);

            Medico::create([
                'user_id' => $user->id,
                'especialidade' => $request->especialidade,
                'numero_ordem' => $request->numero_ordem,
                'telefone' => $request->telefone,
                'bi' => $request->bi,
                'provincia' => $request->provincia,
                'municipio' => $request->municipio,
               
            ]);

            DB::commit();

            return redirect()->route('medicos.index')->with('success', 'Médico cadastrado com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Medico $medico)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medico $medico)
    {
        return view('medicos.edit', compact('medico'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medico $medico)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $medico->user_id,
            'especialidade' => 'required|string|max:100',
            'numero_ordem' => 'required|string|max:50|unique:medicos,numero_ordem,' . $medico->id,
            'telefone' => 'nullable|string|max:20',
            'bi' => 'nullable|string|max:20'
        ]);

        DB::beginTransaction();

        try {
            $medico->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $medico->update([
                'especialidade' => $request->especialidade,
                'numero_ordem' => $request->numero_ordem,
                'telefone' => $request->telefone,
                'bi' => $request->bi,
                'provincia' => $request->provincia,
                'municipio' => $request->municipio,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            DB::commit();

            return redirect()->route('medicos.index')->with('success', 'Dados atualizados com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medico $medico)
    {
        $medico->user->delete(); // Exclui também o usuário
        $medico->delete();
        return redirect()->route('medicos.index')->with('success', 'Médico removido!');
    }
}
