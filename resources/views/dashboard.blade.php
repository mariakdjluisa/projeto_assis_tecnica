{{-- PAINEL (DASHBOARD): primeira tela depois do login. Mostra um card para cada cadastro do sistema,
     com o ícone do menu lateral e quantos registros existem em cada um.
     Rota: dashboard -> função no routes/web.php (faz os count() e manda os totais para cá)
     Estilo: public/css/dashboard.css (as classes "painel", "card", etc. vêm de lá) --}}
<x-layouts::app :title="__('Dashboard')">
    {{-- Manda o dashboard.css para o <head> do layout (lá tem o @stack('styles')) --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @endpush

    {{-- class="painel": liga esta tela ao estilo do dashboard.css --}}
    <section class="painel" lang="pt-BR">
        {{-- auth()->user()->name pega o nome de quem está logado --}}
        <h1>Painel</h1>
        <p class="descricao">Olá, {{ auth()->user()->name }}! Escolha um cadastro para começar.</p>

        {{-- CARDS DOS CRUDs: cada card é um link para a listagem de um cadastro (igual à welcome).
             <flux:icon.nome /> desenha o mesmo ícone usado no menu lateral.
             Os números ($totalClientes etc.) vêm da rota dashboard no web.php --}}
        <div class="cards">

            {{-- CLIENTES | Rota: cliente.index | Tabela: clientes --}}
            <a href="{{ route('cliente.index') }}" class="card">
                <div class="card-topo">
                    <flux:icon.users />
                    <span class="total">{{ $totalClientes }}</span>
                </div>
                <h2>Clientes</h2>
                <p>Cadastro das pessoas que trazem equipamentos.</p>
            </a>

            {{-- CATEGORIAS | Rota: categorias.index | Tabela: categoria --}}
            <a href="{{ route('categorias.index') }}" class="card">
                <div class="card-topo">
                    <flux:icon.tag />
                    <span class="total">{{ $totalCategorias }}</span>
                </div>
                <h2>Categorias</h2>
                <p>Classificação dos tipos de serviço.</p>
            </a>

            {{-- TIPOS DE SERVIÇO | Rota: tipo-servico.index | Tabela: tipos_servico --}}
            <a href="{{ route('tipo-servico.index') }}" class="card">
                <div class="card-topo">
                    <flux:icon.wrench />
                    <span class="total">{{ $totalTiposServico }}</span>
                </div>
                <h2>Tipos de Serviço</h2>
                <p>Serviços oferecidos e seus valores base.</p>
            </a>

            {{-- TIPOS DE EQUIPAMENTO | Rota: tipo-equipamento.index | Tabela: tipos_equipamento --}}
            <a href="{{ route('tipo-equipamento.index') }}" class="card">
                <div class="card-topo">
                    <flux:icon.computer-desktop />
                    <span class="total">{{ $totalTiposEquipamento }}</span>
                </div>
                <h2>Tipos de Equipamento</h2>
                <p>Notebook, desktop, impressora e outros.</p>
            </a>

            {{-- ORDENS DE SERVIÇO | Rota: ordem-servico.index | Tabela: ordens_servico --}}
            <a href="{{ route('ordem-servico.index') }}" class="card">
                <div class="card-topo">
                    <flux:icon.clipboard-document-list />
                    <span class="total">{{ $totalOrdensServico }}</span>
                </div>
                <h2>Ordens de Serviço</h2>
                <p>Registro e acompanhamento de cada atendimento.</p>
            </a>

            {{-- TÉCNICOS | Rota: tecnico.index | Tabela: tecnicos --}}
            <a href="{{ route('tecnico.index') }}" class="card">
                <div class="card-topo">
                    <flux:icon.user-circle />
                    <span class="total">{{ $totalTecnicos }}</span>
                </div>
                <h2>Técnicos</h2>
                <p>Cadastro dos técnicos que realizam os atendimentos.</p>
            </a>
        </div>
    </section>
</x-layouts::app>
