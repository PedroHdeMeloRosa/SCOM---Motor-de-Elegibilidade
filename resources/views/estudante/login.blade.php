<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="scom-user-id" content="{{ auth()->id() ?? '' }}">
    <title>UNILEGI - Acesso</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('assets/img/UNIELEGI logo.jpg') }}">

    {{-- Vite antes do styles.css para preservar a identidade visual --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">

    <style>
        body.pagina-auth {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 24px 16px;
            background: linear-gradient(180deg, #f4f7fb 0%, #e9f0f8 100%);
        }

        .auth-card {
            background: var(--branco);
            padding: 36px 34px 30px 34px;
            border-radius: var(--raio-card);
            border: 1px solid var(--borda-suave);
            border-top: 5px solid var(--azul-primario);
            box-shadow: 0 14px 36px rgba(10, 25, 47, 0.08);
            width: 100%;
            max-width: 430px;
        }

        .auth-logo {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--azul-escuro);
            margin: 0 auto 8px auto;
        }

        .auth-topo {
            text-align: center;
            margin-bottom: 24px;
        }

        .auth-logo img {
            height: 44px;
            width: auto;
            display: block;
        }

        .auth-logo span {
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: 0.05em;
        }

        .auth-subtitulo {
            color: var(--texto-mutado);
            font-size: 0.93rem;
            margin-top: 4px;
        }

        .auth-card .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        .auth-card label {
            display: block;
            font-weight: 700;
            font-size: 0.88rem;
            color: var(--azul-escuro);
            margin-bottom: 6px;
        }

        .auth-card input[type="email"],
        .auth-card input[type="password"],
        .auth-card input[type="text"] {
            width: 100%;
            padding: 11px 13px;
            border: 1.5px solid var(--borda-suave);
            border-radius: 8px;
            font-size: 0.95rem;
            color: var(--texto-escuro);
            background-color: #fbfdff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .auth-card input:focus {
            outline: none;
            border-color: var(--azul-primario);
            background-color: var(--branco);
            box-shadow: 0 0 0 3px rgba(0, 68, 136, 0.14);
        }

        .campo-senha-wrapper {
            position: relative;
        }

        .campo-senha-wrapper input {
            padding-right: 46px !important;
        }

        .btn-toggle-senha {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            padding: 0;
        }

        .btn-toggle-senha:hover {
            background-color: var(--azul-claro);
        }

        .btn-toggle-senha img {
            width: 22px;
            height: 22px;
            opacity: 0.72;
            transition: opacity 0.2s ease;
            display: block;
        }

        .btn-toggle-senha:hover img {
            opacity: 1;
        }

        .opcoes-login {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            font-size: 0.87rem;
        }

        .checkbox-lembrar {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600 !important;
            color: var(--texto-escuro) !important;
            margin-bottom: 0 !important;
            cursor: pointer;
        }

        .checkbox-lembrar input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--azul-primario);
            cursor: pointer;
        }

        .btn-link-recuperar {
            background: none;
            border: none;
            color: var(--azul-primario);
            font: inherit;
            font-size: 0.86rem;
            font-weight: 600;
            cursor: pointer;
            padding: 0;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .btn-link-recuperar:hover {
            color: var(--azul-escuro);
        }

        .btn-auth-submit {
            width: 100%;
            background-color: var(--azul-primario);
            color: var(--branco);
            padding: 12px 20px;
            border-radius: 8px;
            border: none;
            font-size: 0.98rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .btn-auth-submit:hover:not(:disabled) {
            background-color: var(--azul-primario-hover);
            transform: translateY(-1px);
        }

        .btn-auth-submit:disabled {
            opacity: 0.72;
            cursor: wait;
        }

        .alerta-erro {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #dc2626;
            padding: 11px 13px;
            border-radius: 8px;
            font-size: 0.88rem;
            margin-bottom: 18px;
            text-align: left;
        }

        .auth-rodape {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--borda-suave);
            display: flex;
            flex-direction: column;
            gap: 10px;
            text-align: center;
            font-size: 0.9rem;
            color: var(--texto-mutado);
        }

        .auth-rodape a {
            color: var(--azul-primario);
            font-weight: 700;
            text-decoration: none;
        }

        .auth-rodape a:hover {
            text-decoration: underline;
        }

        .link-voltar-home {
            font-weight: 600 !important;
            color: var(--texto-mutado) !important;
            font-size: 0.86rem;
        }

        .link-voltar-home:hover {
            color: var(--azul-primario) !important;
        }
    </style>
</head>

<body class="pagina-auth">

    <main class="auth-card">
        <div class="auth-topo">
            <a href="{{ route('home') }}" class="auth-logo" aria-label="UNILEGI - Voltar à página inicial">
                <img src="{{ asset('assets/img/UNIELEGI LOGO 2026.svg') }}" alt="Logo UNILEGI">
                <span>UNILEGI</span>
            </a>
            <p class="auth-subtitulo">Acesse sua conta para consultar editais e acompanhar seu painel.</p>
        </div>

        @if ($errors->any())
            <div class="alerta-erro" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.autenticar') }}" id="form-login-laravel">
            @csrf

            <div class="form-group">
                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    maxlength="150"
                    autocomplete="email"
                    autofocus
                    placeholder="seuemail@exemplo.com"
                >
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <div class="campo-senha-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••••••"
                    >
                    <button
                        type="button"
                        class="btn-toggle-senha"
                        onclick="toggleSenha('password', 'icone_senha', this)"
                        aria-label="Mostrar senha"
                        aria-pressed="false"
                    >
                        <img
                            src="{{ asset('assets/img/login/ver_senha.svg') }}"
                            id="icone_senha"
                            alt=""
                        >
                    </button>
                </div>
            </div>

            <div class="opcoes-login">
                <label for="remember" class="checkbox-lembrar">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <span>Manter conectado</span>
                </label>

                <button
                    type="button"
                    class="btn-link-recuperar"
                    id="btnAbrirRecuperacao"
                >
                    Esqueci minha senha
                </button>
            </div>

            <button type="submit" id="btn-entrar" class="btn-auth-submit">
                Acessar Plataforma
            </button>
        </form>

        <div class="auth-rodape">
            <p>Ainda não tem conta? <a href="{{ route('cadastro') }}">Criar conta gratuita</a></p>
            <a href="{{ route('home') }}" class="link-voltar-home">← Voltar à página inicial</a>
        </div>
    </main>

    <!-- Modal informativo de recuperação de senha (transparente sobre o estado atual) -->
    <dialog id="modalRecuperacao" class="modal-legal" aria-labelledby="tituloModalRecuperacao">
        <div class="modal-legal-header">
            <h2 id="tituloModalRecuperacao">Recuperação de Senha</h2>
            <button type="button" class="modal-fechar" data-modal-close aria-label="Fechar aviso">&times;</button>
        </div>
        <div class="modal-legal-body">
            <p>A redefinição automática de senha por e-mail ainda está em implementação nesta versão da plataforma.</p>
            <p><strong>O que fazer se perdeu o acesso:</strong> confira se digitou o e-mail corretamente (sem espaços extras). Caso continue sem conseguir entrar, entre em contato com a equipe de coordenação/administração do UNILEGI para orientações sobre a sua conta.</p>
        </div>
        <div class="modal-legal-footer">
            <button type="button" class="btn-primario btn-cta-azul" data-modal-close>Entendi</button>
        </div>
    </dialog>

    <script>
        const ICONE_VER = "{{ asset('assets/img/login/ver_senha.webp') }}";
        const ICONE_OCULTAR = "{{ asset('assets/img/login/ocultar_senha.webp') }}";

        function toggleSenha(inputId, iconeId, botao) {
            const input = document.getElementById(inputId);
            const icone = document.getElementById(iconeId);

            if (input.type === 'password') {
                input.type = 'text';
                icone.src = ICONE_OCULTAR;
                if (botao) {
                    botao.setAttribute('aria-label', 'Ocultar senha');
                    botao.setAttribute('aria-pressed', 'true');
                }
            } else {
                input.type = 'password';
                icone.src = ICONE_VER;
                if (botao) {
                    botao.setAttribute('aria-label', 'Mostrar senha');
                    botao.setAttribute('aria-pressed', 'false');
                }
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('form-login-laravel');
            form?.addEventListener('submit', () => {
                const btn = document.getElementById('btn-entrar');
                btn.textContent = 'Autenticando...';
                btn.disabled = true;
            });

            const modal = document.getElementById('modalRecuperacao');
            const btnAbrir = document.getElementById('btnAbrirRecuperacao');

            btnAbrir?.addEventListener('click', () => {
                if (modal && typeof modal.showModal === 'function') {
                    modal.showModal();
                }
            });

            modal?.querySelectorAll('[data-modal-close]').forEach((btn) => {
                btn.addEventListener('click', () => modal.close());
            });

            modal?.addEventListener('click', (evento) => {
                if (evento.target === modal) {
                    modal.close();
                }
            });
        });
    </script>
</body>
</html>