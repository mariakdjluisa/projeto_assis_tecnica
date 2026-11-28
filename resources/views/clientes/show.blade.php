{{-- DETALHES DO CLIENTE: serve para exibir os dados de um cliente, sem formulário.
     Rota: cliente.show -> ClientesController@show | Tabela: clientes
     Estilo: public/css/clientes.css --}}
<x-layouts::app title="Detalhes do Cliente">
    {{-- Manda o clientes.css para o <head> do layout (lá tem o @stack('styles')) --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/clientes.css') }}">
    @endpush

    {{-- class="clientes": liga esta tela ao estilo do clientes.css --}}
    <section class="clientes" lang="pt-BR">
        <h1>Detalhes do Cliente</h1>

        {{-- Lista de descrição: cada <dt> é o nome do campo e o <dd> é o valor
             (no CSS ela vira duas colunas: rótulo à esquerda, valor à direita) --}}
        <dl>
            <dt>Código</dt>
            <dd>{{ $cliente->id }}</dd>

            <dt>Nome</dt>
            <dd>{{ $cliente->nome }}</dd>

            <dt>Contato</dt>
            <dd>{{ $cliente->contato }}</dd>

            <dt>E-mail</dt>
            {{-- ?? mostra o texto à direita quando o campo está vazio (a coluna é opcional) --}}
            <dd>{{ $cliente->email ?? 'Não informado' }}</dd>

            <dt>Endereço</dt>
            <dd>{{ $cliente->endereco ?? 'Não informado' }}</dd>
        </dl>

        {{-- Editar (rota cliente.edit) e Voltar (rota cliente.index), lado a lado --}}
        <div class="botoes-form">
            <a href="{{ route('cliente.edit', $cliente) }}" class="btn btn-principal">Editar</a>
            <a href="{{ route('cliente.index') }}" class="btn">Voltar</a>
        </div>
    </section>
</x-layouts::app>
