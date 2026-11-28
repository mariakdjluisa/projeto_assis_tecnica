{{-- LISTAGEM DE CATEGORIAS: tabela com todas as categorias cadastradas.
     Rota: categorias.index -> CategoriaController@index | Tabela: categoria
     Estilo: public/css/categorias.css (as classes "categorias", "btn", etc. vêm de lá) --}}
<x-layouts::app title="Categorias">
    {{-- Manda o categorias.css para o <head> do layout (lá tem o @stack('styles')) --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/categorias.css') }}">
    @endpush

    {{-- class="categorias": liga esta tela ao estilo do categorias.css --}}
    <section class="categorias" lang="pt-BR">
        <h1>Categorias</h1>

        {{-- Mensagem de sucesso, se existir (faixa verde no CSS) --}}
        @if (session('sucesso'))
            <p class="sucesso" role="status">{{ session('sucesso') }}</p>
        @endif

        {{-- Mensagem de erro, se existir (faixa vermelha no CSS). Ex.: tentar excluir um registro que tem vínculos --}}
        @if (session('erro'))
            <p class="aviso-erro" role="alert">{{ session('erro') }}</p>
        @endif

        {{-- Link para o formulário de cadastro (rota categorias.create), com cara de botão --}}
        <div class="acoes-topo">
            <a href="{{ route('categorias.create') }}" class="btn btn-principal">+ Nova categoria</a>
        </div>

        <table>
            <caption>Lista de categorias cadastradas</caption>
            <thead>
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Descrição</th>
                    <th scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                {{-- @forelse percorre as categorias vindas do Controller; o @empty trata a lista vazia --}}
                @forelse ($categorias as $categoria)
                    <tr>
                        <td>{{ $categoria->id }}</td>
                        <td>{{ $categoria->nome }}</td>
                        <td>{{ $categoria->descricao ?? 'Sem descrição' }}</td>
                        <td class="col-acoes">
                            <a href="{{ route('categorias.show', $categoria) }}" class="btn">Ver</a>
                            <a href="{{ route('categorias.edit', $categoria) }}" class="btn">Editar</a>
                            {{-- @csrf = token de segurança; @method('DELETE') simula o DELETE no formulário --}}
                            <form action="{{ route('categorias.destroy', $categoria) }}" method="POST"
                                onsubmit="return confirm('Deseja excluir esta categoria?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-perigo">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="vazio">Nenhuma categoria cadastrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-layouts::app>
