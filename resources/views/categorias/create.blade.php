{{-- FORMULÁRIO DE CADASTRO DE CATEGORIA: serve para cadastrar uma nova categoria.
     Rota: categorias.create (exibe) e categorias.store (salva) -> CategoriaController | Tabela: categoria
     Os campos ficam no arquivo categorias/form.blade.php (o mesmo usado no edit)
     Estilo: public/css/categorias.css --}}
<x-layouts::app title="Nova Categoria">
    {{-- Manda o categorias.css para o <head> do layout (lá tem o @stack('styles')) --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/categorias.css') }}">
    @endpush

    {{-- class="categorias": liga esta tela ao estilo do categorias.css --}}
    <section class="categorias" lang="pt-BR">
        <h1>Nova Categoria</h1>

        {{-- O formulário envia os dados por POST para a rota categorias.store (método store do Controller) --}}
        <form action="{{ route('categorias.store') }}" method="POST">
            {{-- @include traz os campos do form.blade.php (o @csrf também está lá) --}}
            @include('categorias.form')
        </form>
    </section>
</x-layouts::app>
