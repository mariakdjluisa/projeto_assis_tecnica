{{-- DETALHES DA CATEGORIA: serve para exibir os dados de uma categoria, sem formulário.
     Rota: categorias.show -> CategoriaController@show | Tabela: categoria
     Estilo: public/css/categorias.css --}}
<x-layouts::app title="Detalhes da Categoria">
    {{-- Manda o categorias.css para o <head> do layout (lá tem o @stack('styles')) --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/categorias.css') }}">
    @endpush

    {{-- class="categorias": liga esta tela ao estilo do categorias.css --}}
    <section class="categorias" lang="pt-BR">
        <h1>Detalhes da Categoria</h1>

        {{-- Lista de descrição: cada <dt> é o nome do campo e o <dd> é o valor
             (no CSS ela vira duas colunas: rótulo à esquerda, valor à direita) --}}
        <dl>
            <dt>Código</dt>
            <dd>{{ $categoria->id }}</dd>

            <dt>Nome</dt>
            <dd>{{ $categoria->nome }}</dd>

            <dt>Descrição</dt>
            {{-- ?? mostra o texto à direita quando o campo está vazio (a coluna é opcional) --}}
            <dd>{{ $categoria->descricao ?? 'Sem descrição' }}</dd>
        </dl>

        {{-- Editar (rota categorias.edit) e Voltar (rota categorias.index), lado a lado --}}
        <div class="botoes-form">
            <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-principal">Editar</a>
            <a href="{{ route('categorias.index') }}" class="btn">Voltar</a>
        </div>
    </section>
</x-layouts::app>
