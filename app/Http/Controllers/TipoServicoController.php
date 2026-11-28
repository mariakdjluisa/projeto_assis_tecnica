<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Models\TipoServico;


class TipoServicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tiposServico = TipoServico::all();
        return view('tipos_servico.index', compact('tiposServico'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias= Categoria::all();
        return view('tipos_servico.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->converterValor($request);
        TipoServico::create($request->all());
        return redirect()->route('tipo-servico.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tipoServico = TipoServico::findOrFail($id);
        return view('tipos_servico.show', compact('tipoServico'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tipoServico = TipoServico::findOrFail($id);
        $categorias = Categoria::all();
        return view('tipos_servico.edit', compact('tipoServico', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->converterValor($request);
        $tipoServico = TipoServico::findOrFail($id);
        $tipoServico->update($request->all());
        return redirect()->route('tipo-servico.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tipoServico = TipoServico::findOrFail($id);

        // Não deixa excluir se o tipo de serviço estiver em ordens de serviço (o banco bloquearia por causa da FK)
        if ($tipoServico->ordensServico()->exists()) {
            return redirect()->route('tipo-servico.index')
                ->with('erro', 'Não é possível excluir o tipo de serviço "' . $tipoServico->nome . '", pois existem ordens de serviço vinculadas a ele.');
        }

        $tipoServico->delete();
        return redirect()->route('tipo-servico.index')
            ->with('sucesso', 'Tipo de serviço excluído com sucesso!');
    }

    // Converte o valor base digitado no formato brasileiro (1.234,56) para o formato do banco (1234.56):
    // tira o ponto do milhar e troca a vírgula por ponto. Depois confere se ficou um número válido.
    // O valor base é obrigatório (a coluna valor_base não aceita vazio) e vai até 999.999,99 (coluna decimal(8,2))
    private function converterValor(Request $request)
    {
        $valor = $request->input('valor_base');
        if ($valor !== null && str_contains($valor, ',')) {
            $request->merge(['valor_base' => str_replace(['.', ','], ['', '.'], $valor)]);
        }

        $request->validate([
            'valor_base' => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ], [
            'valor_base.required' => 'Informe o valor base',
            'valor_base.numeric' => 'Valor base inválido. Use o formato 1.234,56',
            'valor_base.max' => 'O valor base pode ser no máximo 999.999,99',
        ]);
    }
}
