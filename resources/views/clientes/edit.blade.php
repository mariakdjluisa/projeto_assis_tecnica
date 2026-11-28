{{-- FORMULÁRIO DE EDIÇÃO DE CLIENTE: serve para alterar os dados de um cliente já cadastrado.
     Rota: cliente.edit (exibe) e cliente.update (salva) -> ClientesController | Tabela: clientes
     Estilo: public/css/clientes.css --}}
<x-layouts::app title="Editar Cliente">
    {{-- Manda o clientes.css para o <head> do layout (lá tem o @stack('styles')) --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/clientes.css') }}">
    @endpush

    {{-- class="clientes": liga esta tela ao estilo do clientes.css --}}
    <section class="clientes" lang="pt-BR">
        <h1>Editar Cliente</h1>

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

        {{-- O formulário envia para a rota cliente.update, passando o cliente que está sendo editado --}}
        <form action="{{ route('cliente.update', $cliente) }}" method="POST">
            @csrf
            {{-- @method('PUT') simula o PUT, pois formulário HTML só envia GET ou POST --}}
            @method('PUT')

            {{-- Cada .campo agrupa label + input (um embaixo do outro).
                 old('campo', valor_do_banco): usa o que foi digitado, ou o dado atual do cliente se for a primeira vez --}}
            <div class="campo">
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome', $cliente->nome) }}" required>
            </div>

            <div class="campo">
                {{-- type="tel" + pattern: o navegador só aceita telefone com DDD e 10 ou 11 números,
                     ex.: (11) 91234-5678 ou 11912345678. maxlength="15" impede digitar números a mais --}}
                <label for="contato">Contato</label>
                <input type="tel" name="contato" id="contato" value="{{ old('contato', $cliente->contato) }}" required placeholder="(11) 91234-5678" maxlength="15" pattern="\(?[0-9]{2}\)? ?9?[0-9]{4}-?[0-9]{4}" title="Informe o telefone com DDD, ex.: (11) 91234-5678">
            </div>

            <div class="campo">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" value="{{ old('email', $cliente->email) }}">
            </div>

            <div class="campo">
                <label for="endereco">Endereço</label>
                <input type="text" name="endereco" id="endereco" value="{{ old('endereco', $cliente->endereco) }}">
            </div>

            {{-- Salvar (botão principal) e Cancelar (volta para a listagem, rota cliente.index) --}}
            <div class="botoes-form">
                <button type="submit" class="btn btn-principal">Salvar</button>
                <a href="{{ route('cliente.index') }}" class="btn">Cancelar</a>
            </div>
        </form>
    </section>
</x-layouts::app>
