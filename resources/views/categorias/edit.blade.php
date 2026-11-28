{{-- FORMULÁRIO DE EDIÇÃO DE CATEGORIA: serve para alterar os dados de uma categoria já cadastrada.
     Rota: categorias.edit (exibe) e categorias.update (salva) -> CategoriaController | Tabela: categoria
     Os campos ficam no arquivo categorias/form.blade.php (o mesmo usado no create)
     Estilo: public/css/categorias.css --}}
<x-layouts::app title="Editar Categoria">
    {{-- Manda o categorias.css para o <head> do layout (lá tem o @stack('styles')) --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/categorias.css') }}">
    @endpush

    {{-- class="categorias": liga esta tela ao estilo do categorias.css --}}
    <section class="categorias" lang="pt-BR">
        <h1>Editar Categoria</h1>

        {{-- O formulário envia para a rota categorias.update, passando a categoria que está sendo editada --}}
        <form action="{{ route('categorias.update', $categoria) }}" method="POST">
            {{-- @method('PUT') simula o PUT, pois formulário HTML só envia GET ou POST --}}
            @method('PUT')
            {{-- @include traz os campos do form.blade.php (o @csrf também está lá) --}}
            @include('categorias.form')
        </form>
    </section>
</x-layouts::app>
