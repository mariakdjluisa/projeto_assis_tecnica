{{-- DETALHES DA ORDEM DE SERVIÇO: serve para exibir os dados de uma ordem de serviço, sem formulário.
     Rota: ordem-servico.show -> OrdemServicoController@show | Tabela: ordens_servico
     Estilo: public/css/ordens_servico.css --}}
<x-layouts::app title="Detalhes da Ordem de Serviço">
    {{-- Manda o ordens_servico.css para o <head> do layout (lá tem o @stack('styles')) --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/ordens_servico.css') }}">
    @endpush

    {{-- class="ordens-servico": liga esta tela ao estilo do ordens_servico.css --}}
    <section class="ordens-servico" lang="pt-BR">
        <h1>Detalhes da Ordem de Serviço</h1>

        {{-- Lista de descrição: cada <dt> é o nome do campo e o <dd> é o valor
             (no CSS ela vira duas colunas: rótulo à esquerda, valor à direita).
             ?? '-' mostra um traço quando o campo está vazio --}}
        <dl>
            <dt>Código</dt>
            <dd>{{ $ordemServico->id }}</dd>

            {{-- Cliente, Tipo de Equipamento e Tipo de Serviço vêm pelas FKs (relacionamentos do model) --}}
            <dt>Cliente</dt>
            <dd>{{ $ordemServico->cliente->nome ?? '-' }}</dd>

            <dt>Tipo de Equipamento</dt>
            <dd>{{ $ordemServico->tipoEquipamento->nome ?? '-' }}</dd>

            <dt>Tipo de Serviço</dt>
            <dd>{{ $ordemServico->tipoServico->nome ?? '-' }}</dd>

            <dt>Marca/Modelo</dt>
            <dd>{{ $ordemServico->marca_modelo }}</dd>

            <dt>Número de série</dt>
            <dd>{{ $ordemServico->numero_serie }}</dd>

            <dt>Defeito relatado</dt>
            <dd>{{ $ordemServico->defeito_relatado }}</dd>

            <dt>Status</dt>
            <dd>{{ ucfirst($ordemServico->status) }}</dd>

            <dt>Data de entrada</dt>
            <dd>{{ $ordemServico->data_entrada }}</dd>

            <dt>Data de previsão</dt>
            <dd>{{ $ordemServico->data_previsao ?? '-' }}</dd>

            <dt>Data de conclusão</dt>
            <dd>{{ $ordemServico->data_conclusao ?? '-' }}</dd>

            <dt>Valor orçado</dt>
            {{-- number_format: 2 casas depois da vírgula e ponto no milhar (ex.: R$ 1.234,56); vazio mostra "-" --}}
            <dd>{{ $ordemServico->valor_orcado !== null ? 'R$ ' . number_format($ordemServico->valor_orcado, 2, ',', '.') : '-' }}</dd>

            <dt>Valor final</dt>
            <dd>{{ $ordemServico->valor_final !== null ? 'R$ ' . number_format($ordemServico->valor_final, 2, ',', '.') : '-' }}</dd>

            <dt>Observações</dt>
            <dd>{{ $ordemServico->observacoes ?? '-' }}</dd>
        </dl>

        {{-- Editar (rota ordem-servico.edit) e Voltar (rota ordem-servico.index), lado a lado --}}
        <div class="botoes-form">
            <a href="{{ route('ordem-servico.edit', $ordemServico) }}" class="btn btn-principal">Editar</a>
            <a href="{{ route('ordem-servico.index') }}" class="btn">Voltar</a>
        </div>
    </section>
</x-layouts::app>
