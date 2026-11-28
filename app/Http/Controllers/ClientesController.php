<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClientesController extends Controller
{
    // Lista todos os clientes (tabela clientes)
    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }

    // Mostra o formulário de cadastro (sem FK, então não precisa buscar nada extra)
    public function create()
    {
        return view('clientes.create');
    }

    // Salva o cliente enviado pelo formulário e volta para a listagem
    public function store(Request $request)
    {
        $this->validarTelefone($request);
        Cliente::create($request->all());
        return redirect()->route('cliente.index')
            ->with('sucesso', 'Cliente cadastrado com sucesso!');
    }

    // Mostra os detalhes de um cliente
    public function show(string $id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.show', compact('cliente'));
    }

    // Mostra o formulário de edição, já preenchido com os dados atuais
    public function edit(string $id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.edit', compact('cliente'));
    }

    // Atualiza o cliente com os dados do formulário de edição
    public function update(Request $request, string $id)
    {
        $this->validarTelefone($request);
        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->all());
        return redirect()->route('cliente.index')
            ->with('sucesso', 'Cliente atualizado com sucesso!');
    }

    // Confere se o telefone (campo contato) tem DDD + 10 ou 11 números, ex.: (11) 91234-5678 ou 11912345678.
    // Se estiver errado, volta para o formulário mostrando a mensagem na caixa vermelha
    private function validarTelefone(Request $request)
    {
        $request->validate([
            'contato' => ['required', 'regex:/^\(?\d{2}\)? ?9?\d{4}-?\d{4}$/'],
        ], [
            'contato.required' => 'Informe o telefone',
            'contato.regex' => 'Telefone inválido. Use DDD + número, ex.: (11) 91234-5678',
        ]);
    }

    // Exclui o cliente
    public function destroy(string $id)
    {
        $cliente = Cliente::findOrFail($id);

        // Não deixa excluir se o cliente tiver ordens de serviço (o banco bloquearia por causa da FK)
        if ($cliente->ordensServico()->exists()) {
            return redirect()->route('cliente.index')
                ->with('erro', 'Não é possível excluir o cliente "' . $cliente->nome . '", pois existem ordens de serviço vinculadas a ele.');
        }

        $cliente->delete();
        return redirect()->route('cliente.index')
            ->with('sucesso', 'Cliente excluído com sucesso!');
    }
}
