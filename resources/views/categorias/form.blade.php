{{-- CAMPOS DO FORMULÁRIO DE CATEGORIA: usado pelo create e pelo edit (via @include).
     $categoria->nome ?? '': no edit preenche com o dado atual; no create a variável não existe e fica vazio.
     O estilo vem do categorias.css da tela que incluiu este arquivo --}}

{{-- @csrf = token de segurança obrigatório em formulários Laravel --}}
@csrf

{{-- Cada .campo agrupa label + input (um embaixo do outro).
     old() devolve o que a pessoa já tinha digitado, caso o formulário volte com erro --}}
<div class="campo">
    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" value="{{ old('nome', $categoria->nome ?? '') }}" required maxlength="100">
    {{-- @error mostra a mensagem de validação do Controller embaixo do campo (texto vermelho no CSS) --}}
    @error('nome')
        <span class="erro" role="alert">{{ $message }}</span>
    @enderror
</div>

{{-- Descrição é opcional (a coluna é nullable), por isso não tem "required" --}}
<div class="campo">
    <label for="descricao">Descrição (opcional)</label>
    <textarea id="descricao" name="descricao" rows="4" maxlength="1000">{{ old('descricao', $categoria->descricao ?? '') }}</textarea>
    @error('descricao')
        <span class="erro" role="alert">{{ $message }}</span>
    @enderror
</div>

{{-- Salvar (botão principal) e Cancelar (volta para a listagem, rota categorias.index) --}}
<div class="botoes-form">
    <button type="submit" class="btn btn-principal">Salvar</button>
    <a href="{{ route('categorias.index') }}" class="btn">Cancelar</a>
</div>
