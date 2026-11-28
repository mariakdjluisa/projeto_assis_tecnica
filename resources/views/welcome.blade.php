<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        {{-- CABEÇALHO DO HTML: codificação, tamanho da tela no celular e título da aba do navegador --}}
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>AssisTec - Gestão de Assistência Técnica</title>

        {{-- ÍCONE DA ABA (favicon): mantido do arquivo original do Laravel --}}
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        {{-- FONTES: diretiva do Laravel que carrega as fontes do projeto (mantida do original) --}}
        @fonts

        {{-- ESTILO DA PÁGINA: o CSS fica no arquivo separado public/css/welcome.css.
             asset() gera a URL do arquivo a partir da pasta public. --}}
        <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    </head>
    <body>

        {{-- MENU DO TOPO: logo à esquerda e botões à direita --}}
        <header class="topo">
            {{-- LOGO: desenho em SVG (monitor com um sinal de "ok"), feito direto no HTML, sem arquivo de imagem --}}
            <div class="logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="2" y="3" width="20" height="14" rx="2" />
                    <path d="M8 21h8M12 17v4" />
                    <path d="M8 10l3 3 5-5" />
                </svg>
                <span>Assis<strong>Tec</strong></span>
            </div>

            {{-- BOTÕES: mostra o botão certo conforme o usuário está logado ou não.
                 Route::has() confere se a rota existe antes de criar o link, evitando erro. --}}
            @if (Route::has('login'))
                <nav class="menu">
                    {{-- @auth: aparece só para usuário logado. Serve para ir ao painel (rota: dashboard) --}}
                    @auth
                        <a href="{{ route('dashboard') }}" class="botao botao-principal">Acessar painel</a>
                    {{-- @else: aparece para quem não está logado. Serve para entrar ou criar conta --}}
                    @else
                        <a href="{{ route('login') }}" class="botao">Entrar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="botao botao-principal">Criar conta</a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <main>
            {{-- DESTAQUE: apresentação à esquerda e "Como funciona" à direita, lado a lado,
                 para a página caber na tela sem precisar rolar --}}
            <div class="destaque">
                {{-- APRESENTAÇÃO: título, explicação do sistema e botão de ação --}}
                <section class="apresentacao">
                    <p class="etiqueta">Sistema de gestão para assistências técnicas</p>
                    <h1>Organize os atendimentos da sua assistência técnica em um só lugar</h1>
                    <p class="descricao">
                        Registre clientes e equipamentos, abra ordens de serviço e acompanhe cada conserto,
                        da entrada do aparelho até a entrega, sem perder nenhuma informação.
                    </p>

                    {{-- Botão de ação: leva ao painel se estiver logado, ou ao login se não estiver --}}
                    <div class="acoes">
                        @auth
                            <a href="{{ route('dashboard') }}" class="botao botao-principal botao-grande">Acessar painel</a>
                        @else
                            <a href="{{ route('login') }}" class="botao botao-principal botao-grande">Entrar no sistema</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="botao botao-grande">Criar uma conta</a>
                            @endif
                        @endauth
                    </div>
                </section>

                {{-- COMO FUNCIONA: passo a passo do uso do sistema (fica ao lado da apresentação) --}}
                <section class="passos">
                    <h2>Como funciona</h2>
                    <ol>
                        <li><span>1</span> Cadastre o cliente e o tipo de equipamento.</li>
                        <li><span>2</span> Abra a ordem de serviço com o defeito relatado.</li>
                        <li><span>3</span> Acompanhe o status até a entrega ao cliente.</li>
                    </ol>
                </section>
            </div>

            {{-- BENEFÍCIOS: o que o sistema ajuda a fazer (só informação, sem links) --}}
            <section class="beneficios">
                <article class="beneficio">
                    {{-- Ícone de prancheta (ordens de serviço) --}}
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="5" y="4" width="14" height="17" rx="2" />
                        <path d="M9 4V3h6v1M9 10h6M9 14h6M9 18h3" />
                    </svg>
                    <h2>Ordens de serviço organizadas</h2>
                    <p>Cada atendimento com status, datas, defeito relatado e valores, fácil de consultar.</p>
                </article>

                <article class="beneficio">
                    {{-- Ícone de pessoas (clientes) --}}
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="8" r="3" />
                        <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                        <circle cx="17" cy="9" r="2.5" />
                        <path d="M16 14.2c2.9.4 5 2.8 5 5.8" />
                    </svg>
                    <h2>Clientes e equipamentos</h2>
                    <p>Os dados de contato e os aparelhos atendidos ficam guardados e à mão.</p>
                </article>

                <article class="beneficio">
                    {{-- Ícone de escudo com "ok" (segurança e controle) --}}
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z" />
                        <path d="M9 12l2 2 4-4" />
                    </svg>
                    <h2>Acesso seguro</h2>
                    <p>Somente usuários com login entram no sistema e veem as informações da assistência.</p>
                </article>
            </section>
        </main>

        {{-- RODAPÉ: identificação do trabalho --}}
        <footer>AssisTec · Trabalho de Tópicos Especiais em Desenvolvimento de Software — Laravel</footer>
    </body>
</html>
