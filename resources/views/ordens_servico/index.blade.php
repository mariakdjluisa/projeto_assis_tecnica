{{-- LISTAGEM DE ORDENS DE SERVIÇO: tabela com todas as ordens de serviço cadastradas.
     Rota: ordem-servico.index -> OrdemServicoController@index | Tabela: ordens_servico
     Estilo: public/css/ordens_servico.css (as classes "ordens-servico", "btn", etc. vêm de lá) --}}
<x-layouts::app title="Ordens de Serviço">
    {{-- Manda o ordens_servico.css para o <head> do layout (lá tem o @stack('styles')) --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/ordens_servico.css') }}">
    @endpush

    {{-- class="ordens-servico": liga esta tela ao estilo do ordens_servico.css --}}
    <section class="ordens-servico" lang="pt-BR">
        <h1>Ordens de Serviço</h1>

        {{-- Mensagem de sucesso, se existir (faixa verde no CSS) --}}
        @if (session('sucesso'))
            <p class="sucesso" role="status">{{ session('sucesso') }}</p>
        @endif

        {{-- Link para o formulário de cadastro (rota ordem-servico.create), com cara de botão --}}
        <div class="acoes-topo">
            <a href="{{ route('ordem-servico.create') }}" class="btn btn-principal">+ Nova ordem de serviço</a>
        </div>

        <table>
            <caption>Lista de ordens de serviço cadastradas</caption>
            <thead>
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Cliente</th>
                    <th scope="col">Equipamento</th>
                    <th scope="col">Serviço</th>
                    <th scope="col">Status</th>
                    <th scope="col">Data entrada</th>
                    <th scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                {{-- @forelse percorre as ordens vindas do Controller; o @empty trata a lista vazia.
                     cliente, tipoEquipamento e tipoServico são os relacionamentos (FKs) do model OrdemServico --}}
                @forelse ($ordensServico as $ordemServico)
                    <tr>
                        <td>{{ $ordemServico->id }}</td>
                        <td>{{ $ordemServico->cliente->nome ?? '-' }}</td>
                        <td>{{ $ordemServico->tipoEquipamento->nome ?? '-' }}</td>
                        <td>{{ $ordemServico->tipoServico->nome ?? '-' }}</td>
                        <td>{{ ucfirst($ordemServico->status) }}</td>
                        <td>{{ $ordemServico->data_entrada }}</td>
                        <td class="col-acoes">
                            <a href="{{ route('ordem-servico.show', $ordemServico) }}" class="btn">Ver</a>
                            <a href="{{ route('ordem-servico.edit', $ordemServico) }}" class="btn">Editar</a>
                            {{-- @csrf = token de segurança; @method('DELETE') simula o DELETE no formulário --}}
                            <form action="{{ route('ordem-servico.destroy', $ordemServico) }}" method="POST"
                                onsubmit="return confirm('Deseja excluir esta ordem de serviço?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-perigo">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="vazio">Nenhuma ordem de serviço cadastrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-layouts::app>
