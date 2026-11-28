{{-- LISTAGEM DE CLIENTES: tabela com todos os clientes cadastrados.
     Rota: cliente.index -> ClientesController@index | Tabela: clientes
     Estilo: public/css/clientes.css (as classes "clientes", "btn", etc. vêm de lá) --}}
<x-layouts::app title="Clientes">
    {{-- Manda o clientes.css para o <head> do layout (lá tem o @stack('styles')) --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/clientes.css') }}">
    @endpush

    {{-- class="clientes": liga esta tela ao estilo do clientes.css --}}
    <section class="clientes" lang="pt-BR">
        <h1>Clientes</h1>

        {{-- Mensagem de sucesso, se existir (faixa verde no CSS) --}}
        @if (session('sucesso'))
            <p class="sucesso" role="status">{{ session('sucesso') }}</p>
        @endif

        {{-- Mensagem de erro, se existir (faixa vermelha no CSS). Ex.: tentar excluir um registro que tem vínculos --}}
        @if (session('erro'))
            <p class="aviso-erro" role="alert">{{ session('erro') }}</p>
        @endif

        {{-- Link para o formulário de cadastro (rota cliente.create), com cara de botão --}}
        <div class="acoes-topo">
            <a href="{{ route('cliente.create') }}" class="btn btn-principal">+ Novo cliente</a>
        </div>

        <table>
            <caption>Lista de clientes cadastrados</caption>
            <thead>
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Contato</th>
                    <th scope="col">E-mail</th>
                    <th scope="col">Endereço</th>
                    <th scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                {{-- @forelse percorre os clientes vindos do Controller; o @empty trata a lista vazia --}}
                @forelse ($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->id }}</td>
                        <td>{{ $cliente->nome }}</td>
                        <td>{{ $cliente->contato }}</td>
                        <td>{{ $cliente->email ?? 'Não informado' }}</td>
                        <td>{{ $cliente->endereco ?? 'Não informado' }}</td>
                        <td class="col-acoes">
                            <a href="{{ route('cliente.show', $cliente) }}" class="btn">Ver</a>
                            <a href="{{ route('cliente.edit', $cliente) }}" class="btn">Editar</a>
                            {{-- @csrf = token de segurança; @method('DELETE') simula o DELETE no formulário --}}
                            <form action="{{ route('cliente.destroy', $cliente) }}" method="POST"
                                onsubmit="return confirm('Deseja excluir este cliente?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-perigo">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="vazio">Nenhum cliente cadastrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-layouts::app>
