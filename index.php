<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tutor;
use App\Models\Animal;
use App\Models\Consulta;
use Illuminate\Http\RedirectResponse;

class VetAmigoController extends Controller
{
    /**
     * Exibe todas as consultas cadastradas
     */
    public function index()
    {
        $consultas = Consulta::with(['animal', 'veterinario'])->get();
        return view('consultas.index', compact('consultas'));
    }

    /**
     * Mostra o formulário de criação de uma nova consulta
     */
    public function create()
    {
        $animais = Animal::all();
        $veterinarios = \App\Models\User::where('cargo', 'veterinario')->get();
        return view('consultas.create', compact('animais', 'veterinarios'));
    }

    /**
     * Armazena uma nova consulta no banco de dados
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'animal_id' => 'required|exists:animals,id',
            'veterinario_id' => 'required|exists:users,id',
            'data_consulta' => 'required|date',
            'descricao' => 'required',
            'tratamento' => 'nullable|string',
        ]);

        Consulta::create($request->all());

        return redirect()->route('consultas.index')
            ->with('success', 'Consulta criada com sucesso!');
    }

    /**
     * Mostra os detalhes de uma consulta específica
     */
    public function show(string $id)
    {
        $consulta = Consulta::with(['animal', 'veterinario'])->findOrFail($id);
        return view('consultas.show', compact('consulta'));
    }

    /**
     * Mostra o formulário de edição de uma consulta
     */
    public function edit(string $id)
    {
        $consulta = Consulta::findOrFail($id);
        $animais = Animal::all();
        $veterinarios = \App\Models\User::where('cargo', 'veterinario')->get();
        return view('consultas.edit', compact('consulta', 'animais', 'veterinarios'));
    }

    /**
     * Atualiza uma consulta existente
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'animal_id' => 'required|exists:animals,id',
            'veterinario_id' => 'required|exists:users,id',
            'data_consulta' => 'required|date',
            'descricao' => 'required',
            'tratamento' => 'nullable|string',
        ]);

        $consulta = Consulta::findOrFail($id);
        $consulta->update($request->all());

        return redirect()->route('consultas.index')
            ->with('success', 'Consulta atualizada com sucesso!');
    }

    /**
     * Exclui uma consulta do sistema
     */
    public function destroy(string $id): RedirectResponse
    {
        $consulta = Consulta::findOrFail($id);
        $consulta->delete();

        return redirect()->route('consultas.index')
            ->with('success', 'Consulta excluída com sucesso!');
    }
}
