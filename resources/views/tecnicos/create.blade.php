{{-- FORMULÁRIO DE CADASTRO DE TÉCNICO: serve para cadastrar um novo técnico.
     Rota: tecnico.create (exibe) e tecnico.store (salva) -> TecnicoController | Tabela: tecnicos
     Estilo: public/css/crud.css --}}
<x-layouts::app title="Novo Técnico">
    {{-- class="crud": liga esta tela ao estilo do crud.css --}}
    <section class="crud" lang="pt-BR">
        <h1>Novo Técnico</h1>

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

        {{-- O formulário envia os dados por POST para a rota tecnico.store (método store do Controller) --}}
        <form action="{{ route('tecnico.store') }}" method="POST">
            {{-- @csrf = token de segurança obrigatório em formulários Laravel --}}
            @csrf

            {{-- Cada .campo agrupa label + input (um embaixo do outro).
                 old() devolve o que a pessoa já tinha digitado, caso o formulário volte com erro --}}
            <div class="campo">
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome') }}" required>
            </div>

            <div class="campo">
                {{-- type="tel" + pattern: o navegador só aceita telefone com DDD e 10 ou 11 números,
                     ex.: (11) 91234-5678 ou 11912345678. maxlength="15" impede digitar números a mais --}}
                <label for="telefone">Telefone</label>
                <input type="tel" name="telefone" id="telefone" value="{{ old('telefone') }}" required placeholder="(11) 91234-5678" maxlength="15" pattern="\(?[0-9]{2}\)? ?9?[0-9]{4}-?[0-9]{4}" title="Informe o telefone com DDD, ex.: (11) 91234-5678">
            </div>

            {{-- Especialidade é opcional (a coluna é nullable), por isso não tem "required" --}}
            <div class="campo">
                <label for="especialidade">Especialidade</label>
                <input type="text" name="especialidade" id="especialidade" value="{{ old('especialidade') }}">
            </div>

            {{-- Salvar (botão principal) e Cancelar (volta para a listagem, rota tecnico.index) --}}
            <div class="botoes-form">
                <button type="submit" class="btn btn-principal">Salvar</button>
                <a href="{{ route('tecnico.index') }}" class="btn">Cancelar</a>
            </div>
        </form>
    </section>
</x-layouts::app>