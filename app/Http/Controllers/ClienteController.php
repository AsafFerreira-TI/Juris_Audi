<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Processos;

class ClienteController extends Controller
{

    public function index()
    {
        //
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
        'nome_cli' => 'required|string|max:255',
        'cpf_cnpj_cli' => 'required|string|max:14',
        'email_cli' => 'nullable|email',
        'telefone_cli' => 'required|string|max:20',
        'nasc_cli' => 'nullable|date',
        'endereco_cli' => 'nullable|string|max:255',
    ]);

    Cliente::create($dados);

    return redirect()
        ->route('processos.index')
        ->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
