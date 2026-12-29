<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="scom-user-id" content="{{ auth()->id() ?? '' }}">
    <meta name="description" content="UNILEGI — Motor de Elegibilidade Universitária. Triagem preliminar e explicável de cotas, isenções e editais conforme o seu perfil.">
    <title>UNILEGI - Motor de Elegibilidade</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('assets/img/UNIELEGI logo.jpg') }}">

    {{-- Vite carregado antes para não sobrescrever os estilos dedicados da página inicial --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>

<body>
    @php
    $usuario = auth()->user();
    $perfilUsuario = $usuario
    ? strtoupper((string) ($usuario->tipo_perfil ?? $usuario->perfil ?? 'ESTUDANTE'))
    : null;
    $primeiroNome = $usuario
    ? explode(' ', trim((string) ($usuario->nome ?? $usuario->name ?? 'Usuário')))[0]
    : null;

    $rotaPainel = route('login');
    if ($usuario) {
    $candidatas = match ($perfilUsuario) {
    'DIRETOR' => ['diretor.painel', 'diretoria.dashboard', 'diretoria.painel', 'painel.diretor'],
    'COORDENADOR' => ['coordenador.painel', 'coordenacao.dashboard', 'coordenacao.painel', 'painel.coordenador'],
    default => ['estudante.painel', 'area.estudante', 'painel.estudante', 'painel'],
    };

    $encontrouRota = false;
    foreach ($candidatas as $nomeRota) {
    if (\Illuminate\Support\Facades\Route::has($nomeRota)) {
    $rotaPainel = route($nomeRota);
    $encontrouRota = true;
    break;
    }
    }

    if (!$encontrouRota) {
    $rotaPainel = match ($perfilUsuario) {
    'DIRETOR' => url('/diretoria/dashboard'),
    'COORDENADOR' => url('/coordenacao/dashboard'),
    default => url('/area-do-estudante'),
    };
    }
    }

    // Contrato preparado para o back-end injetar contagens reais na Home ($resumoHome)
    $resumoHome = $resumoHome ?? null;
    $qtdCompativeis = is_array($resumoHome) ? ($resumoHome['editais_compativeis'] ?? null) : null;
    $qtdPrazosProximos = is_array($resumoHome) ? ($resumoHome['prazos_proximos'] ?? null) : null;
    $qtdRetificacoes = is_array($resumoHome) ? ($resumoHome['retificacoes_pendentes'] ?? null) : null;
    $qtdRascunhos = is_array($resumoHome) ? ($resumoHome['rascunhos_pendentes'] ?? null) : null;
    $qtdReportes = is_array($resumoHome) ? ($resumoHome['reportes_abertos'] ?? null) : null;
    $qtdUsuariosAtivos = is_array($resumoHome) ? ($resumoHome['usuarios_ativos'] ?? null) : null;
    @endphp

    <!-- Barra de Navegação -->
    <header class="navbar">
        <a href="{{ url('/') }}" class="logo" aria-label="UNILEGI - Página inicial">
            <img src="{{ asset('assets/img/UNIELEGI LOGO 2026.svg') }}" alt="Logo UNILEGI" class="logo-img">
            <div class="logo-texto">
                <span>UNILEGI</span>
                <small>Motor de Elegibilidade</small>
            </div>
        </a>

        <button
            type="button"
            class="nav-toggle"
            id="navToggle"
            aria-label="Abrir menu de navegação"
            aria-expanded="false"
            aria-controls="navMenu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav id="navMenu" class="nav-menu" aria-label="Navegação principal">
            <ul>
                <li><a href="#inicio">Início</a></li>
                <li><a href="#como-funciona">Como Funciona</a></li>
                <li><a href="#sobre">Sobre o Projeto</a></li>
                <li><a href="#oportunidades">Oportunidades</a></li>
                <li>
                    @auth
                    <a href="{{ $rotaPainel }}" class="btn-nav">Meu Painel</a>
                    @else
                    <a href="{{ route('login') }}" class="btn-nav">Entrar</a>
                    @endauth
                </li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
        <section
            id="inicio"
            class="hero"
            style="background-image: linear-gradient(135deg, rgba(10, 25, 47, 0.76), rgba(0, 68, 136, 0.64)), url('{{ asset('assets/img/index/estudantes.webp') }}');">
            <div class="hero-content">
                <h1>UNILEGI</h1>
                <p class="slogan">Entenda em minutos quais editais, cotas e isenções combinam com a sua realidade.</p>
                <p class="sub-slogan">
                    Organizamos regras complexas de processos seletivos universitários em uma triagem clara,
                    explicável e pensada para estudantes do ensino médio, EJA e quem busca sua primeira vaga.
                </p>

                <div class="hero-acoes">
                    <a href="{{ auth()->check() ? $rotaPainel : route('login') }}" class="btn-primario">
                        Consulte Oportunidades
                    </a>
                    <a href="#como-funciona" class="btn-secundario">Ver como funciona</a>
                </div>

                <ul class="hero-pilares" aria-label="Diferenciais da plataforma">
                    <li>Critérios explicados passo a passo</li>
                    <li>Mapa geográfico de oportunidades</li>
                    <li>Dados sensíveis protegidos (LGPD)</li>
                </ul>
            </div>
        </section>

        <!-- Como Funciona (Vitrine Cíclica 3s + Seta Sólida Bootstrap Icons) -->
        <section id="como-funciona" class="secao-passos">
            <div class="container-secao">
                <div class="home-cabecalho-secao">
                    <h2>Como o UNILEGI ajuda você.</h2>
                    <p class="secao-subtitulo">Simples do começo ao fim.</p>
                </div>

                <div class="grid-passos" data-vitrine-passos>
                    <!-- Passo 1 -->
                    <article class="card-passo" tabindex="0">
                        <div class="card-passo-topo">
                            <span class="passo-numero" aria-hidden="true">1</span>
                            <h3>Preencha sua ficha uma única vez</h3>
                            <p>Informe renda familiar por pessoa, escolaridade, cidade e se pode mudar de município. Tudo fica salvo para novas consultas.</p>
                        </div>

                        <div class="passo-midia">
                            <video
                                class="img-tutorial video-tutorial"
                                muted
                                playsinline
                                preload="auto"
                                disablepictureinpicture
                                poster="{{ asset('assets/img/index/tutorial/em_uso/passo_1.webp') }}"
                                aria-label="Animação da ficha socioeconômica preenchida no UNILEGI"
                                data-video-passo>
                                <source src="{{ asset('assets/img/index/tutorial/em_uso_videos/passo_1.mp4') }}" type="video/webm">
                                <source src="{{ asset('assets/img/index/tutorial/em_uso_videos/passo_1.webm') }}" type="video/mp4">
                                <img
                                    src="{{ asset('assets/img/index/tutorial/em_uso/passo_1.webp') }}"
                                    alt="Ilustração da ficha socioeconômica preenchida no UNILEGI"
                                    class="img-tutorial">
                            </video>
                        </div>
                    </article>

                    <!-- Seta sólida (Bootstrap Icons: bi-arrow-right-circle-fill) -->
                    <div class="fluxo-seta-bi" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                            <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0M4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z" />
                        </svg>
                    </div>

                    <!-- Passo 2 -->
                    <article class="card-passo" tabindex="0">
                        <div class="card-passo-topo">
                            <span class="passo-numero" aria-hidden="true">2</span>
                            <h3>Receba a triagem explicável</h3>
                            <p>O sistema compara seus dados com as regras ativas de cada edital e organiza os resultados entre compatíveis, pendentes e incompatíveis.</p>
                        </div>

                        <div class="passo-midia">
                            <video
                                class="img-tutorial video-tutorial"
                                muted
                                playsinline
                                preload="auto"
                                disablepictureinpicture
                                poster="{{ asset('assets/img/index/tutorial/em_uso/passo_2.webp') }}"
                                aria-label="Animação da triagem de editais separando oportunidades compatíveis, pendentes e incompatíveis"
                                data-video-passo>
                                <source src="{{ asset('assets/img/index/tutorial/em_uso_videos/passo_2.mp4') }}" type="video/webm">
                                <source src="{{ asset('assets/img/index/tutorial/em_uso_videos/passo_2.webm') }}" type="video/mp4">
                                <img
                                    src="{{ asset('assets/img/index/tutorial/em_uso/passo_2.webp') }}"
                                    alt="Ilustração da triagem de editais separando oportunidades compatíveis, pendentes e incompatíveis"
                                    class="img-tutorial">
                            </video>
                        </div>
                    </article>

                    <!-- Seta sólida (Bootstrap Icons: bi-arrow-right-circle-fill) -->
                    <div class="fluxo-seta-bi" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                            <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0M4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z" />
                        </svg>
                    </div>

                    <!-- Passo 3 -->
                    <article class="card-passo" tabindex="0">
                        <div class="card-passo-topo">
                            <span class="passo-numero" aria-hidden="true">3</span>
                            <h3>Confira o edital oficial e prazos</h3>
                            <p>Veja os detalhes da oportunidade, consulte a distância aproximada no mapa e confirme as regras finais sempre no portal da instituição.</p>
                        </div>

                        <div class="passo-midia">
                            <video
                                class="img-tutorial video-tutorial"
                                muted
                                playsinline
                                preload="auto"
                                disablepictureinpicture
                                poster="{{ asset('assets/img/index/tutorial/em_uso/passo_3.webp') }}"
                                aria-label="Animação do mapa do Brasil mostrando rotas de distância aproximada até os campi"
                                data-video-passo>
                                <source src="{{ asset('assets/img/index/tutorial/em_uso_videos/passo_3.mp4') }}" type="video/webm">
                                <source src="{{ asset('assets/img/index/tutorial/em_uso_videos/passo_3.webm') }}" type="video/mp4">
                                <img
                                    src="{{ asset('assets/img/index/tutorial/em_uso/passo_3.webp') }}"
                                    alt="Ilustração do mapa do Brasil mostrando rotas de distância aproximada até os campi"
                                    class="img-tutorial">
                            </video>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Sobre o Projeto -->
        <section id="sobre" class="secao-contexto">
            <div class="contexto">
                <div class="bloco-texto">
                    <h2>O sonho da faculdade não pode parar na burocracia.</h2>
                    <p>Muita gente fica fora da universidade não por falta de vontade, mas porque entender editais é difícil. As regras costumam estar espalhadas em textos longos e cheios de termos complicados.</p>
                    <p>Por causa disso, milhares de estudantes perdem o prazo para pedir isenção da taxa ou deixam de concorrer a cotas a que já tinham direito, apenas por não saberem como comprovar a própria história.</p>
                </div>

                <div class="bloco-texto">
                    <h2>A gente traduz as regras para você.</h2>
                    <p>O UNILEGI organiza os critérios de cada processo seletivo e cruza tudo com a sua ficha. Em vez de soltar dezenas de links e PDFs de 50 páginas, o sistema mostra o que faz sentido para a sua realidade.</p>
                    <p>Assim, você descobre mais rápido por onde começar, quais documentos precisa separar e quais datas não pode perder.</p>
                </div>
            </div>

            <!-- Aviso de Transparência -->
            <div class="container-secao">
                <aside class="aviso-transparencia" role="note" aria-label="Aviso sobre a natureza preliminar da triagem">
                    <div class="aviso-icone" aria-hidden="true">i</div>
                    <div>
                        <h3>Triagem preliminar — não substitui o edital oficial</h3>
                        <p>
                            O UNILEGI é uma ferramenta de apoio educacional. O sistema <strong>não faz inscrições</strong>,
                            <strong>não garante aprovação</strong> e <strong>não substitui as universidades nem as bancas</strong>.
                            Sempre confirme prazos, documentos e retificações no documento oficial da instituição.
                        </p>
                    </div>
                </aside>
            </div>
        </section>

        <!-- Zona Neutra de Oportunidades / Central de Notificações por Perfil -->
        <section id="oportunidades" class="secao-resultados">
            <div class="container-resultados">
                <div class="home-cabecalho-secao">
                    @auth
                    <h2 class="titulo-resultados">Central de avisos e oportunidades.</h2>
                    <p class="secao-subtitulo">Um resumo rápido da sua conta antes de entrar no painel completo.</p>
                    @else
                    <h2 class="titulo-resultados">Suas Oportunidades.</h2>
                    <p class="secao-subtitulo">Acesse sua conta para consultar editais compatíveis com o seu perfil.</p>
                    @endauth
                </div>

                <div id="resultados" class="grid-cards">
                    @auth
                    <div class="central-notificacoes" data-perfil-central="{{ $perfilUsuario }}">
                        <div class="central-topo">
                            <div>
                                <span class="central-perfil-tag">
                                    @if ($perfilUsuario === 'DIRETOR')
                                    Perfil Diretoria
                                    @elseif ($perfilUsuario === 'COORDENADOR')
                                    Perfil Coordenação
                                    @else
                                    Perfil Estudante
                                    @endif
                                </span>
                                <h3>Olá, {{ $primeiroNome }}. Sua sessão está ativa.</h3>
                            </div>
                            <a href="{{ $rotaPainel }}" class="btn-primario btn-cta-azul">Abrir meu painel</a>
                        </div>

                        <ul class="lista-notificacoes">
                            @if ($perfilUsuario === 'ESTUDANTE')
                            <li class="item-notificacao destaque-principal">
                                <span class="notif-ponto ponto-azul" aria-hidden="true"></span>
                                <div>
                                    @if (!is_null($qtdCompativeis))
                                    <strong>
                                        {{ $qtdCompativeis === 1 ? 'Existe 1 edital publicado que combina com o seu perfil.' : "Existem {$qtdCompativeis} editais publicados que combinam com o seu perfil." }}
                                    </strong>
                                    <p>Abra o painel para ver os critérios atendidos, documentos sugeridos e localização no mapa.</p>
                                    @else
                                    <strong>Sua triagem personalizada está disponível no painel.</strong>
                                    <p>Confira quantos editais publicados combinam com a sua ficha socioeconômica atualizada.</p>
                                    @endif
                                </div>
                            </li>

                            <li class="item-notificacao">
                                <span class="notif-ponto ponto-alerta" aria-hidden="true"></span>
                                <div>
                                    @if (!is_null($qtdPrazosProximos) && $qtdPrazosProximos > 0)
                                    <strong>{{ $qtdPrazosProximos }} {{ $qtdPrazosProximos === 1 ? 'edital com prazo próximo do encerramento' : 'editais com prazo próximo do encerramento' }}.</strong>
                                    <p>Verifique as datas limite para não perder a janela de inscrição ou isenção.</p>
                                    @else
                                    <strong>Acompanhamento de prazos e favoritos.</strong>
                                    <p id="homeFavoritosResumo">Você ainda não favoritou editais neste navegador. Salve seus preferidos para acompanhar mudanças com facilidade.</p>
                                    @endif
                                </div>
                            </li>

                            @if (!is_null($qtdRetificacoes) && $qtdRetificacoes > 0)
                            <li class="item-notificacao">
                                <span class="notif-ponto ponto-verde" aria-hidden="true"></span>
                                <div>
                                    <strong>{{ $qtdRetificacoes }} {{ $qtdRetificacoes === 1 ? 'edital salvo recebeu retificação' : 'editais salvos receberam retificações' }}.</strong>
                                    <p>Confira no painel o que mudou nas regras ou no cronograma.</p>
                                </div>
                            </li>
                            @endif
                            @elseif ($perfilUsuario === 'COORDENADOR')
                            <li class="item-notificacao destaque-principal">
                                <span class="notif-ponto ponto-azul" aria-hidden="true"></span>
                                <div>
                                    @if (!is_null($qtdRascunhos))
                                    <strong>{{ $qtdRascunhos }} {{ $qtdRascunhos === 1 ? 'edital em rascunho aguardando revisão' : 'editais em rascunho aguardando revisão' }}.</strong>
                                    @else
                                    <strong>Gestão de editais e regras ativa no seu painel.</strong>
                                    @endif
                                    <p>Cadastre, revise extrações assistidas, publique novos processos ou registre retificações versionadas.</p>
                                </div>
                            </li>

                            <li class="item-notificacao">
                                <span class="notif-ponto ponto-alerta" aria-hidden="true"></span>
                                <div>
                                    @if (!is_null($qtdReportes) && $qtdReportes > 0)
                                    <strong>{{ $qtdReportes }} {{ $qtdReportes === 1 ? 'reporte da comunidade pendente' : 'reportes da comunidade pendentes' }}.</strong>
                                    <p>Revise avisos de estudantes sobre links, datas ou possíveis atualizações.</p>
                                    @else
                                    <strong>Revisão humana sempre garantida.</strong>
                                    <p>Nenhuma regra entra no ar sem validação da coordenação e registro no histórico.</p>
                                    @endif
                                </div>
                            </li>
                            @else
                            <li class="item-notificacao destaque-principal">
                                <span class="notif-ponto ponto-azul" aria-hidden="true"></span>
                                <div>
                                    @if (!is_null($qtdUsuariosAtivos))
                                    <strong>{{ $qtdUsuariosAtivos }} contas registradas na plataforma.</strong>
                                    @else
                                    <strong>Painel da Diretoria pronto para consulta.</strong>
                                    @endif
                                    <p>Gerencie perfis de coordenação, status de contas e acompanhe a trilha completa de auditoria.</p>
                                </div>
                            </li>
                            @endif
                        </ul>

                        <div class="central-rodape">
                            <span>Você pode navegar livremente entre esta página e o seu painel sem sair da conta.</span>
                        </div>
                    </div>
                    @else
                    <div class="estado-vazio card-cta-oportunidades">
                        <h3>Descubra quais editais publicados combinam com você</h3>
                        <p>
                            Entre na sua conta ou faça seu cadastro para liberar a triagem personalizada,
                            consultar alertas de documentos e visualizar as oportunidades no mapa.
                        </p>

                        <ul class="lista-beneficios-cta">
                            <li>Compatibilidade explicada critério por critério</li>
                            <li>Alertas de distância e moradia separados da elegibilidade</li>
                            <li>Acesso rápido aos detalhes e PDFs dos editais cadastrados</li>
                        </ul>

                        <a href="{{ route('login') }}" class="btn-primario btn-cta-azul">Acessar Sistema</a>
                    </div>
                    @endauth
                </div>
            </div>
        </section>
    </main>

    <!-- Rodapé Institucional e LGPD -->
    <footer class="rodape">
        <div class="rodape-conteudo">
            <div class="rodape-marca">
                <strong>UNILEGI — Motor de Elegibilidade Universitária</strong>
                <p>Plataforma de apoio informacional ao acesso ao ensino superior. Uso gratuito para estudantes.</p>
            </div>

            <div class="rodape-links" aria-label="Links institucionais e legais">
                <button type="button" class="link-modal" data-modal-open="modalTermos">Termos de Uso</button>
                <button type="button" class="link-modal" data-modal-open="modalPrivacidade">Política de Privacidade (LGPD)</button>
                <a href="{{ auth()->check() ? $rotaPainel : route('login') }}">
                    {{ auth()->check() ? 'Meu Painel' : 'Acesso ao Sistema' }}
                </a>
            </div>
        </div>

        <div class="rodape-base">
            <p>UNILEGI © {{ date('Y') }}. Desenvolvido para a disciplina de SCOM por Pedro H. Rosa e Roberta R. Pompeu.</p>
        </div>
    </footer>

    <!-- Modal: Termos de Uso -->
    <dialog id="modalTermos" class="modal-legal" aria-labelledby="tituloModalTermos">
        <div class="modal-legal-header">
            <h2 id="tituloModalTermos">Termos de Uso — UNILEGI</h2>
            <button type="button" class="modal-fechar" data-modal-close aria-label="Fechar Termos de Uso">&times;</button>
        </div>
        <div class="modal-legal-body">
            <p><strong>1. Finalidade informativa:</strong> O UNILEGI tem caráter estritamente educacional e de apoio à organização de critérios presentes em editais universitários cadastrados.</p>
            <p><strong>2. Sem vínculo institucional ou garantia de vaga:</strong> A indicação de compatibilidade baseia-se exclusivamente nos dados declarados pelo estudante e nas regras registradas na plataforma. Ela não substitui a leitura integral do edital oficial, não efetua inscrição e não garante aprovação ou concessão de benefício.</p>
            <p><strong>3. Responsabilidade do usuário:</strong> O estudante é responsável pela veracidade das informações preenchidas na ficha e pela conferência final de prazos, retificações e documentação junto à instituição promotora do processo seletivo.</p>
            <p><strong>4. Uso adequado:</strong> Contas utilizadas para tentativa de fraude, abuso automatizado ou violação das regras da comunidade podem ser suspensas pela administração.</p>
        </div>
        <div class="modal-legal-footer">
            <button type="button" class="btn-primario btn-cta-azul" data-modal-close>Entendi</button>
        </div>
    </dialog>

    <!-- Modal: Política de Privacidade (LGPD) -->
    <dialog id="modalPrivacidade" class="modal-legal" aria-labelledby="tituloModalPrivacidade">
        <div class="modal-legal-header">
            <h2 id="tituloModalPrivacidade">Política de Privacidade (LGPD)</h2>
            <button type="button" class="modal-fechar" data-modal-close aria-label="Fechar Política de Privacidade">&times;</button>
        </div>
        <div class="modal-legal-body">
            <p><strong>1. Dados coletados:</strong> Coletamos apenas dados necessários para autenticação (nome e e-mail) e para a triagem de elegibilidade preenchida voluntariamente na ficha socioeconômica (como renda per capita, escolaridade, localização e informações opcionais de cotas).</p>
            <p><strong>2. Proteção de dados sensíveis:</strong> Em conformidade com a Lei Geral de Proteção de Dados Pessoais (Lei nº 13.709/2018), informações sensíveis como autodeclaração de raça/cor são armazenadas de forma criptografada em repouso e usadas apenas para avaliar critérios de cotas cadastrados.</p>
            <p><strong>3. Finalidade e compartilhamento:</strong> Seus dados não são vendidos nem compartilhados com terceiros para fins comerciais. A exibição a perfis administrativos respeita o controle de acesso por perfil e trilhas de auditoria.</p>
            <p><strong>4. Controle do titular:</strong> Você pode revisar e atualizar os dados da sua ficha a qualquer momento na Área do Estudante.</p>
        </div>
        <div class="modal-legal-footer">
            <button type="button" class="btn-primario btn-cta-azul" data-modal-close>Entendi</button>
        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Menu responsivo mobile
            const navToggle = document.getElementById('navToggle');
            const navMenu = document.getElementById('navMenu');

            if (navToggle && navMenu) {
                navToggle.addEventListener('click', () => {
                    const aberto = navMenu.classList.toggle('is-open');
                    navToggle.setAttribute('aria-expanded', String(aberto));
                    navToggle.setAttribute('aria-label', aberto ? 'Fechar menu de navegação' : 'Abrir menu de navegação');
                });

                navMenu.querySelectorAll('a').forEach((link) => {
                    link.addEventListener('click', () => {
                        navMenu.classList.remove('is-open');
                        navToggle.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            // 2. Vitrine cíclica automática dos 3 passos (3s) + controle de vídeo por card
            const gridPassos = document.querySelector('[data-vitrine-passos]');
            if (gridPassos) {
                const cards = Array.from(gridPassos.querySelectorAll('.card-passo'));
                const setas = Array.from(gridPassos.querySelectorAll('.fluxo-seta-bi'));
                let indiceAtual = 0;
                let indiceExpandido = null;
                let timerVitrine = null;
                let pausadoPorInteracao = false;
                const INTERVALO_MS = 6000; // Tempo que cada card fica expandido na vitrine (antes: 3000)
                const DURACAO_VIDEO_MS = 6000; // Tempo até o vídeo pausar após expandir (antes: 3000)

                // Garante silêncio absoluto em todos os vídeos desde o carregamento
                cards.forEach((card) => {
                    const video = card.querySelector('[data-video-passo]');
                    if (video) {
                        video.muted = true;
                        video.defaultMuted = true;
                        video.volume = 0;
                    }
                });

                const cancelarTimerVideo = (video) => {
                    if (video._pauseTimer) {
                        window.clearTimeout(video._pauseTimer);
                        video._pauseTimer = null;
                    }
                };

                const pausarVideoCard = (card) => {
                    const video = card.querySelector('[data-video-passo]');
                    if (!video) return;

                    cancelarTimerVideo(video);
                    video.dataset.playToken = String(Number(video.dataset.playToken || 0) + 1);
                    video.pause();
                };

                const reiniciarVideoCard = (card) => {
                    const video = card.querySelector('[data-video-passo]');
                    if (!video) return;

                    cancelarTimerVideo(video);
                    video.muted = true;
                    video.defaultMuted = true;
                    video.volume = 0;

                    const token = Number(video.dataset.playToken || 0) + 1;
                    video.dataset.playToken = String(token);

                    try {
                        video.currentTime = 0;
                    } catch (e) {
                        // Caso os metadados ainda estejam carregando
                    }

                    const agendarPausa = () => {
                        if (video.dataset.playToken !== String(token)) return;
                        video._pauseTimer = window.setTimeout(() => {
                            if (video.dataset.playToken === String(token)) {
                                video.pause();
                            }
                        }, DURACAO_VIDEO_MS);
                    };

                    const promessaPlay = video.play();
                    if (promessaPlay && typeof promessaPlay.then === 'function') {
                        promessaPlay.then(agendarPausa).catch(() => {
                            // Fallback silencioso se o navegador bloquear reprodução automática
                        });
                    } else {
                        agendarPausa();
                    }
                };

                const sincronizarVideos = (novoIndice) => {
                    if (novoIndice === indiceExpandido) return;

                    cards.forEach((card, i) => {
                        if (i === novoIndice) {
                            reiniciarVideoCard(card);
                        } else {
                            pausarVideoCard(card);
                        }
                    });

                    indiceExpandido = novoIndice;
                };

                const atualizarSetas = (indice) => {
                    setas.forEach((seta, i) => {
                        seta.classList.toggle('is-ativa', i === indice);
                    });
                };

                const aplicarDestaqueVitrine = (indice) => {
                    cards.forEach((card, i) => {
                        card.classList.toggle('is-destaque', i === indice);
                    });
                    atualizarSetas(indice);
                    sincronizarVideos(indice);
                };

                const limparDestaqueVitrine = () => {
                    cards.forEach((card) => card.classList.remove('is-destaque'));
                };

                const pararCiclo = () => {
                    if (timerVitrine) {
                        window.clearInterval(timerVitrine);
                        timerVitrine = null;
                    }
                };

                const iniciarCiclo = () => {
                    if (pausadoPorInteracao || document.hidden || cards.length === 0) return;

                    gridPassos.classList.remove('hover-ativo');
                    gridPassos.classList.add('modo-vitrine');
                    aplicarDestaqueVitrine(indiceAtual);

                    pararCiclo();
                    timerVitrine = window.setInterval(() => {
                        indiceAtual = (indiceAtual + 1) % cards.length;
                        aplicarDestaqueVitrine(indiceAtual);
                    }, INTERVALO_MS);
                };

                cards.forEach((card, indice) => {
                    card.addEventListener('mouseenter', () => {
                        pausadoPorInteracao = true;
                        indiceAtual = indice;
                        pararCiclo();
                        gridPassos.classList.remove('modo-vitrine');
                        gridPassos.classList.add('hover-ativo');
                        limparDestaqueVitrine();
                        atualizarSetas(indice);
                        sincronizarVideos(indice);
                    });

                    card.addEventListener('mouseleave', (evento) => {
                        const proximoCard = evento.relatedTarget?.closest?.('.card-passo');
                        const foiParaOutroCard = Boolean(proximoCard && cards.includes(proximoCard));
                        const temCardFocado = cards.some((c) => c === document.activeElement);

                        if (!foiParaOutroCard && !temCardFocado) {
                            pausadoPorInteracao = false;
                            iniciarCiclo();
                        }
                    });

                    card.addEventListener('focusin', () => {
                        pausadoPorInteracao = true;
                        indiceAtual = indice;
                        pararCiclo();
                        gridPassos.classList.remove('modo-vitrine');
                        gridPassos.classList.add('hover-ativo');
                        limparDestaqueVitrine();
                        atualizarSetas(indice);
                        sincronizarVideos(indice);
                    });

                    card.addEventListener('focusout', (evento) => {
                        const proximoCard = evento.relatedTarget?.closest?.('.card-passo');
                        const focoEmOutroCard = Boolean(proximoCard && cards.includes(proximoCard));
                        const algumCardEmHover = cards.some((c) => c.matches(':hover'));

                        if (!focoEmOutroCard && !algumCardEmHover) {
                            pausadoPorInteracao = false;
                            iniciarCiclo();
                        }
                    });
                });

                document.addEventListener('visibilitychange', () => {
                    if (document.hidden) {
                        pararCiclo();
                        cards.forEach(pausarVideoCard);
                        indiceExpandido = null;
                    } else if (!pausadoPorInteracao) {
                        iniciarCiclo();
                    }
                });

                const indiceJaEmHover = cards.findIndex((c) => c.matches(':hover'));
                if (indiceJaEmHover >= 0) {
                    pausadoPorInteracao = true;
                    indiceAtual = indiceJaEmHover;
                    gridPassos.classList.add('hover-ativo');
                    atualizarSetas(indiceJaEmHover);
                    sincronizarVideos(indiceJaEmHover);
                } else {
                    iniciarCiclo();
                }
            }

            // 3. Resumo local temporário de favoritos na Central (enquanto o back-end não injeta contagens)
            const resumoFavoritos = document.getElementById('homeFavoritosResumo');
            const userIdMeta = document.querySelector('meta[name="scom-user-id"]')?.content?.trim();
            if (resumoFavoritos && userIdMeta) {
                try {
                    const chave = `unilegi_favoritos_${userIdMeta}`;
                    const salvos = JSON.parse(localStorage.getItem(chave) || '[]');
                    if (Array.isArray(salvos) && salvos.length > 0) {
                        resumoFavoritos.textContent = salvos.length === 1 ?
                            'Você tem 1 edital favoritado para acompanhar de perto no seu painel.' :
                            `Você tem ${salvos.length} editais favoritados para acompanhar de perto no seu painel.`;
                    }
                } catch (e) {
                    // Ignora falha de leitura do localStorage
                }
            }

            // 4. Modais institucionais (Termos e Privacidade)
            document.querySelectorAll('[data-modal-open]').forEach((botao) => {
                botao.addEventListener('click', () => {
                    const modal = document.getElementById(botao.dataset.modalOpen);
                    if (modal && typeof modal.showModal === 'function') {
                        modal.showModal();
                    }
                });
            });

            document.querySelectorAll('dialog.modal-legal').forEach((modal) => {
                modal.querySelectorAll('[data-modal-close]').forEach((btnFechar) => {
                    btnFechar.addEventListener('click', () => modal.close());
                });

                modal.addEventListener('click', (evento) => {
                    if (evento.target === modal) {
                        modal.close();
                    }
                });
            });
        });
    </script>

</body>

</html>