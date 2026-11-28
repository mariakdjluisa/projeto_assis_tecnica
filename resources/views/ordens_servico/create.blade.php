{{-- FORMULÁRIO DE CADASTRO DE ORDEM DE SERVIÇO: serve para abrir uma nova ordem de serviço.
     Rota: ordem-servico.create (exibe) e ordem-servico.store (salva) -> OrdemServicoController | Tabela: ordens_servico
     Estilo: public/css/ordens_servico.css --}}
<x-layouts::app title="Nova Ordem de Serviço">
    {{-- Manda o ordens_servico.css para o <head> do layout (lá tem o @stack('styles')) --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/ordens_servico.css') }}">
    @endpush

    {{-- class="ordens-servico": liga esta tela ao estilo do ordens_servico.css --}}
    <section class="ordens-servico" lang="pt-BR">
        <h1>Nova Ordem de Serviço</h1>

        {{-- Mostra os erros de validação, se houver (caixa vermelha no CSS) --}}
        @if ($errors->any())
            <div class="erros" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- O formulário envia os dados por POST para a rota ordem-servico.store (método store do Controller) --}}
        <form action="{{ route('ordem-servico.store') }}" method="POST">
            {{-- @csrf = token de segurança obrigatório em formulários Laravel --}}
            @csrf

            {{-- CHAVES ESTRANGEIRAS (FKs): cada select lista os registros vindos do Controller
                 e envia o id escolhido (cliente_id, tipo_equipamento_id, tipo_servico_id).
                 @selected marca a opção que já tinha sido escolhida, caso o formulário volte com erro --}}
            <div class="campo">
                <label for="cliente_id">Cliente</label>
                <select name="cliente_id" id="cliente_id" required>
                    <option value="">Selecione...</option>
                    @foreach ($clientes as $cliente)
                        <option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>{{ $cliente->nome }}</option>
                    @endforeach
                </select>
            </div>

            <div class="campo">
                <label for="tipo_equipamento_id">Tipo de Equipamento</label>
                <select name="tipo_equipamento_id" id="tipo_equipamento_id" required>
                    <option value="">Selecione...</option>
                    @foreach ($tiposEquipamento as $tipoEquipamento)
                        <option value="{{ $tipoEquipamento->id }}" @selected(old('tipo_equipamento_id') == $tipoEquipamento->id)>{{ $tipoEquipamento->nome }}</option>
                    @endforeach
                </select>
            </div>

            <div class="campo">
                <label for="tipo_servico_id">Tipo de Serviço</label>
                <select name="tipo_servico_id" id="tipo_servico_id" required>
                    <option value="">Selecione...</option>
                    @foreach ($tiposServico as $tipoServico)
                        <option value="{{ $tipoServico->id }}" @selected(old('tipo_servico_id') == $tipoServico->id)>{{ $tipoServico->nome }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Cada .campo agrupa label + input (um embaixo do outro).
                 old() devolve o que a pessoa já tinha digitado, caso o formulário volte com erro --}}
            <div class="campo">
                <label for="marca_modelo">Marca/Modelo</label>
                <input type="text" name="marca_modelo" id="marca_modelo" value="{{ old('marca_modelo') }}" required>
            </div>

            <div class="campo">
                <label for="numero_serie">Número de série</label>
                <input type="text" name="numero_serie" id="numero_serie" value="{{ old('numero_serie') }}" required>
            </div>

            <div class="campo">
                <label for="defeito_relatado">Defeito relatado</label>
                <textarea name="defeito_relatado" id="defeito_relatado" required>{{ old('defeito_relatado') }}</textarea>
            </div>

            {{-- Status: as opções ficam numa lista fixa; ucfirst() deixa a primeira letra maiúscula --}}
            <div class="campo">
                <label for="status">Status</label>
                <select name="status" id="status" required>
                    @foreach (['recebido', 'em analise', 'aguardando peca', 'em conserto', 'pronto', 'entregue', 'cancelado'] as $opcao)
                        <option value="{{ $opcao }}" @selected(old('status') == $opcao)>{{ ucfirst($opcao) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="campo">
                <label for="data_entrada">Data de entrada</label>
                <input type="date" name="data_entrada" id="data_entrada" value="{{ old('data_entrada') }}" required>
            </div>

            {{-- Previsão, conclusão, valores e observações são opcionais (as colunas são nullable), por isso não têm "required" --}}
            <div class="campo">
                <label for="data_previsao">Data de previsão</label>
                <input type="date" name="data_previsao" id="data_previsao" value="{{ old('data_previsao') }}">
            </div>

            <div class="campo">
                <label for="data_conclusao">Data de conclusão</label>
                <input type="date" name="data_conclusao" id="data_conclusao" value="{{ old('data_conclusao') }}">
            </div>

            {{-- VALORES: class="moeda" liga a máscara do public/js/moeda.js (formata 1.234,56 enquanto digita).
                 É type="text" porque o type="number" não aceita vírgula nem ponto de milhar --}}
            <div class="campo">
                <label for="valor_orcado">Valor orçado (R$)</label>
                <input type="text" name="valor_orcado" id="valor_orcado" value="{{ old('valor_orcado') }}" class="moeda" inputmode="numeric" placeholder="0,00" maxlength="10">
            </div>

            <div class="campo">
                <label for="valor_final">Valor final (R$)</label>
                <input type="text" name="valor_final" id="valor_final" value="{{ old('valor_final') }}" class="moeda" inputmode="numeric" placeholder="0,00" maxlength="10">
            </div>

            <div class="campo">
                <label for="observacoes">Observações</label>
                <textarea name="observacoes" id="observacoes">{{ old('observacoes') }}</textarea>
            </div>

            {{-- Salvar (botão principal) e Cancelar (volta para a listagem, rota ordem-servico.index) --}}
            <div class="botoes-form">
                <button type="submit" class="btn btn-principal">Salvar</button>
                <a href="{{ route('ordem-servico.index') }}" class="btn">Cancelar</a>
            </div>
        </form>
    </section>
</x-layouts::app>
