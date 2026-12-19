<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="scom-user-id" content="{{ auth()->id() ?? '' }}">
    <title>UNILEGI - Criar Conta</title>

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
            max-width: 450px;
        }

        .auth-topo {
            text-align: center;
            margin-bottom: 22px;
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
            font-size: 0.92rem;
            margin-top: 4px;
        }

        .auth-card .form-group {
            text-align: left;
            margin-bottom: 16px;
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

        .dica-campo {
            display: block;
            margin-top: 5px;
            font-size: 0.8rem;
            color: var(--texto-mutado);
        }

        .dica-campo.ok {
            color: #15803d;
            font-weight: 600;
        }

        .dica-campo.erro {
            color: #b91c1c;
            font-weight: 600;
        }

        .bloco-checkboxes {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 18px 0 20px 0;
            text-align: left;
        }

        .checkbox-auth {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-size: 0.85rem;
            font-weight: 500 !important;
            color: var(--texto-escuro) !important;
            line-height: 1.45;
            margin-bottom: 0 !important;
            cursor: pointer;
        }

        .checkbox-auth input[type="checkbox"] {
            width: 16px;
            height: 16px;
            margin-top: 2px;
            flex-shrink: 0;
            accent-color: var(--azul-primario);
            cursor: pointer;
        }

        .link-inline-modal {
            background: none;
            border: none;
            color: var(--azul-primario);
            font: inherit;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 2px;
            cursor: pointer;
            padding: 0;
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
            <p class="auth-subtitulo">Crie sua conta gratuita de estudante para iniciar sua triagem preliminar.</p>
        </div>

        @if ($errors->any())
        <div class="alerta-erro" role="alert">
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('cadastro.registrar') }}" id="form-cadastro-laravel">
            @csrf

            <div class="form-group">
                <label for="nome">Nome Completo</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="{{ old('nome') }}"
                    required
                    maxlength="100"
                    autocomplete="name"
                    autofocus
                    placeholder="Ex: João da Silva">
            </div>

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
                    placeholder="seuemail@exemplo.com">
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <div class="campo-senha-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="12"
                        maxlength="72"
                        autocomplete="new-password"
                        aria-describedby="dica-senha"
                        placeholder="Mínimo de 12 caracteres">
                    <button
                        type="button"
                        class="btn-toggle-senha"
                        onclick="toggleSenha('password', 'icone_senha_1', this)"
                        aria-label="Mostrar senha"
                        aria-pressed="false">
                        <img
                            src="{{ asset('assets/img/login/ver_senha.webp') }}"
                            id="icone_senha_1"
                            alt="">
                    </button>
                </div>
                <small id="dica-senha" class="dica-campo">Use pelo menos 12 caracteres (ex.: uma frase curta fácil de lembrar).</small>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar Senha</label>
                <div class="campo-senha-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        minlength="12"
                        maxlength="72"
                        autocomplete="new-password"
                        aria-describedby="dica-confirmacao"
                        placeholder="Repita sua senha">
                    <button
                        type="button"
                        class="btn-toggle-senha"
                        onclick="toggleSenha('password_confirmation', 'icone_senha_2', this)"
                        aria-label="Mostrar confirmação de senha"
                        aria-pressed="false">
                        <img
                            src="{{ asset('assets/img/login/ver_senha.webp') }}"
                            id="icone_senha_2"
                            alt="">
                    </button>
                </div>
                <small id="dica-confirmacao" class="dica-campo"></small>
            </div>

            <div class="bloco-checkboxes">
                <label for="remember" class="checkbox-auth">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}>
                    <span>Manter minha conta conectada neste dispositivo</span>
                </label>

                <label for="aceite_termos" class="checkbox-auth">
                    <input
                        type="checkbox"
                        id="aceite_termos"
                        name="aceite_termos"
                        value="1"
                        required
                        {{ old('aceite_termos') ? 'checked' : '' }}>
                    <span>
                        Li e concordo com os
                        <button type="button" class="link-inline-modal" data-modal-open="modalTermos">Termos de Uso</button>
                        e a
                        <button type="button" class="link-inline-modal" data-modal-open="modalPrivacidade">Política de Privacidade (LGPD)</button>,
                        ciente de que a triagem é preliminar.
                    </span>
                </label>
            </div>

            <button type="submit" id="btn-registrar" class="btn-auth-submit">
                Criar Minha Conta
            </button>
        </form>

        <div class="auth-rodape">
            <p>Já tem uma conta? <a href="{{ route('login') }}">Faça login aqui</a></p>
            <a href="{{ route('home') }}" class="link-voltar-home">← Voltar à página inicial</a>
        </div>
    </main>

    <!-- Modal: Termos de Uso -->
    <dialog id="modalTermos" class="modal-legal" aria-labelledby="tituloModalTermos">
        <div class="modal-legal-header">
            <h2 id="tituloModalTermos">Termos de Uso — UNILEGI</h2>
            <button type="button" class="modal-fechar" data-modal-close aria-label="Fechar Termos de Uso">&times;</button>
        </div>
        <div class="modal-legal-body">
            <p><strong>1. Finalidade informativa:</strong> O UNILEGI tem caráter estritamente educacional e de apoio à organização de critérios presentes em editais universitários cadastrados.</p>
            <p><strong>2. Sem vínculo institucional ou garantia de vaga:</strong> A indicação de compatibilidade baseia-se exclusivamente nos dados declarados pelo estudante e nas regras registradas na plataforma. Ela não substitui a leitura integral do edital oficial, não efetua inscrição e não garante aprovação.</p>
            <p><strong>3. Responsabilidade do usuário:</strong> O estudante é responsável pela veracidade das informações da ficha e pela conferência final de prazos, documentos e retificações junto à instituição promotora.</p>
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
            <p><strong>1. Dados coletados:</strong> Coletamos apenas nome, e-mail e os dados preenchidos voluntariamente na ficha socioeconômica para realizar a triagem de elegibilidade.</p>
            <p><strong>2. Proteção de dados sensíveis:</strong> Informações sensíveis como autodeclaração de raça/cor são armazenadas de forma criptografada em repouso, conforme a LGPD (Lei nº 13.709/2018).</p>
            <p><strong>3. Controle do titular:</strong> Seus dados não são vendidos nem compartilhados comercialmente e podem ser atualizados a qualquer momento na Área do Estudante.</p>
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
            const inputSenha = document.getElementById('password');
            const inputConfirmacao = document.getElementById('password_confirmation');
            const dicaSenha = document.getElementById('dica-senha');
            const dicaConfirmacao = document.getElementById('dica-confirmacao');

            const atualizarFeedbackSenha = () => {
                const tamanho = inputSenha.value.length;
                if (tamanho === 0) {
                    dicaSenha.textContent = 'Use pelo menos 12 caracteres (ex.: uma frase curta fácil de lembrar).';
                    dicaSenha.className = 'dica-campo';
                } else if (tamanho < 12) {
                    const faltam = 12 - tamanho;
                    dicaSenha.textContent = `Faltam ${faltam} ${faltam === 1 ? 'caractere' : 'caracteres'} para o mínimo de 12.`;
                    dicaSenha.className = 'dica-campo erro';
                } else {
                    dicaSenha.textContent = '✓ Tamanho mínimo de 12 caracteres atendido.';
                    dicaSenha.className = 'dica-campo ok';
                }

                if (inputConfirmacao.value.length === 0) {
                    dicaConfirmacao.textContent = '';
                    dicaConfirmacao.className = 'dica-campo';
                } else if (inputConfirmacao.value === inputSenha.value) {
                    dicaConfirmacao.textContent = '✓ As senhas conferem.';
                    dicaConfirmacao.className = 'dica-campo ok';
                } else {
                    dicaConfirmacao.textContent = 'As senhas ainda não são iguais.';
                    dicaConfirmacao.className = 'dica-campo erro';
                }
            };

            inputSenha?.addEventListener('input', atualizarFeedbackSenha);
            inputConfirmacao?.addEventListener('input', atualizarFeedbackSenha);

            document.getElementById('form-cadastro-laravel')?.addEventListener('submit', () => {
                const btn = document.getElementById('btn-registrar');
                btn.textContent = 'Criando conta...';
                btn.disabled = true;
            });

            // Modais de Termos e LGPD
            document.querySelectorAll('[data-modal-open]').forEach((botao) => {
                botao.addEventListener('click', (evento) => {
                    evento.preventDefault();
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