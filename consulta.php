<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consulta;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class ConsultaController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'animal_id' => 'required|exists:animals,id',
            'veterinario_id' => 'required|exists:users,id',
            'data_consulta' => 'required|date',
            'descricao' => 'required',
        ]);

        Consulta::create($request->all());

        return redirect()->route('consultas.index')
            ->with('success', 'Consulta registrada com sucesso!');
    }
}
