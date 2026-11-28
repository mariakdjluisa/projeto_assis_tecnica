<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrdemServico;
use App\Models\Cliente;
use App\Models\TipoEquipamento;
use App\Models\TipoServico;

class OrdemServicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ordensServico = OrdemServico::all();
        return view('ordens_servico.index', compact('ordensServico'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::all();
        $tiposEquipamento = TipoEquipamento::all();
        $tiposServico = TipoServico::all();
        return view('ordens_servico.create', compact('clientes', 'tiposEquipamento', 'tiposServico'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->converterValores($request);
        OrdemServico::create($request->all());
        return redirect()->route('ordem-servico.index')
            ->with('sucesso', 'Ordem de serviço cadastrada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ordemServico = OrdemServico::findOrFail($id);
        return view('ordens_servico.show', compact('ordemServico'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $ordemServico = OrdemServico::findOrFail($id);
        $clientes = Cliente::all();
        $tiposEquipamento = TipoEquipamento::all();
        $tiposServico = TipoServico::all();
        return view('ordens_servico.edit', compact('ordemServico', 'clientes', 'tiposEquipamento', 'tiposServico'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->converterValores($request);
        $ordemServico = OrdemServico::findOrFail($id);
        $ordemServico->update($request->all());
        return redirect()->route('ordem-servico.index')
            ->with('sucesso', 'Ordem de serviço atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ordemServico = OrdemServico::findOrFail($id);
        $ordemServico->delete();
        return redirect()->route('ordem-servico.index')
            ->with('sucesso', 'Ordem de serviço excluída com sucesso!');
    }

    // Converte os valores digitados no formato brasileiro (1.234,56) para o formato do banco (1234.56):
    // tira o ponto do milhar e troca a vírgula por ponto. Depois confere se ficou um número válido.
    // Os dois valores são opcionais (as colunas são nullable) e vão até 999.999,99 (colunas decimal(8,2))
    // Também valida todos os campos obrigatórios: se faltar algo, o formulário volta com a mensagem
    // na caixa vermelha (em vez de dar erro do banco).
    private function converterValores(Request $request)
    {
        foreach (['valor_orcado', 'valor_final'] as $campo) {
            $valor = $request->input($campo);
            if ($valor !== null && str_contains($valor, ',')) {
                $request->merge([$campo => str_replace(['.', ','], ['', '.'], $valor)]);
            }
        }

        $request->validate([
            // exists: confere se o registro escolhido existe na tabela da FK
            'cliente_id' => ['required', 'exists:clientes,id'],
            'tipo_equipamento_id' => ['required', 'exists:tipos_equipamento,id'],
            'tipo_servico_id' => ['required', 'exists:tipos_servico,id'],
            'marca_modelo' => ['required', 'string', 'max:255'],
            'numero_serie' => ['required', 'string', 'max:255'],
            'defeito_relatado' => ['required', 'string'],
            // in: só aceita as opções da lista do formulário
            'status' => ['required', 'in:recebido,em analise,aguardando peca,em conserto,pronto,entregue,cancelado'],
            'data_entrada' => ['required', 'date'],
            // after_or_equal: a previsão e a conclusão não podem ser antes da data de entrada
            'data_previsao' => ['nullable', 'date', 'after_or_equal:data_entrada'],
            'data_conclusao' => ['nullable', 'date', 'after_or_equal:data_entrada'],
            'valor_orcado' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'valor_final' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'observacoes' => ['nullable', 'string'],
        ], [
            'cliente_id.required' => 'Selecione o cliente.',
            'cliente_id.exists' => 'O cliente selecionado não existe.',
            'tipo_equipamento_id.required' => 'Selecione o tipo de equipamento.',
            'tipo_equipamento_id.exists' => 'O tipo de equipamento selecionado não existe.',
            'tipo_servico_id.required' => 'Selecione o tipo de serviço.',
            'tipo_servico_id.exists' => 'O tipo de serviço selecionado não existe.',
            'marca_modelo.required' => 'Informe a marca/modelo do equipamento.',
            'marca_modelo.max' => 'A marca/modelo pode ter no máximo 255 caracteres.',
            'numero_serie.required' => 'Informe o número de série.',
            'numero_serie.max' => 'O número de série pode ter no máximo 255 caracteres.',
            'defeito_relatado.required' => 'Descreva o defeito relatado.',
            'status.required' => 'Selecione o status.',
            'status.in' => 'Status inválido.',
            'data_entrada.required' => 'Informe a data de entrada.',
            'data_entrada.date' => 'Data de entrada inválida.',
            'data_previsao.date' => 'Data de previsão inválida.',
            'data_previsao.after_or_equal' => 'A data de previsão não pode ser antes da data de entrada.',
            'data_conclusao.date' => 'Data de conclusão inválida.',
            'data_conclusao.after_or_equal' => 'A data de conclusão não pode ser antes da data de entrada.',
            'valor_orcado.numeric' => 'Valor orçado inválido. Use o formato 1.234,56',
            'valor_final.numeric' => 'Valor final inválido. Use o formato 1.234,56',
            'valor_orcado.min' => 'O valor orçado não pode ser negativo.',
            'valor_final.min' => 'O valor final não pode ser negativo.',
            'valor_orcado.max' => 'O valor orçado pode ser no máximo 999.999,99',
            'valor_final.max' => 'O valor final pode ser no máximo 999.999,99',
        ]);
    }
}