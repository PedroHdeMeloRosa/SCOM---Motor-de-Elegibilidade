# Evolução da Interface do Usuário (Camada de Cliente)

**Branch:** `feat/aprimoramento-interface-usuario`  
**Base:** `main` (v1.0.0)  
**Objetivo:** Profissionalizar a experiência pública e a área do estudante (vitrine, autenticação, página de edital e painel) preparando componentes, contratos de dados e usabilidade antes da integração definitiva com o back-end.

## Princípios adotados nesta branch
- **Zero impacto destrutivo no banco:** nenhuma alteração no esquema `motor_elegibilidade` nesta etapa.
- **Compatibilidade com testes existentes:** preservação dos fluxos, rotas e elementos validados por `HomePageTest` e `AuthAndStudentFlowTest`.
- **Contratos prontos para o back-end:** pontos de integração futura (como `$resumoHome` na página inicial, favoritos, comentários e reporte de erro) já definidos sem alterar o comportamento atual em produção.
- **Transparência e LGPD:** reforço contínuo do caráter preliminar da triagem e acesso direto aos Termos de Uso e Política de Privacidade.

## Plano sequencial de implementação

### Etapa 1 — Vitrine Pública e Acesso
- **Parte A — Página Inicial (`index.blade.php`, `styles.css` e assets em `public/assets/img/index/`)**
  - [x] Refinamento visual, tipográfico e responsivo da página inicial
  - [x] Reorganização de imagens em `public/assets/img/index/` e ilustrações transparentes em `.webp` em `public/assets/img/index/tutorial/em_uso/`
  - [x] Seção "Como o UNILEGI ajuda você." com 3 ilustrações transparentes em `.webp` (`public/assets/img/index/tutorial/em_uso/`), vitrine cíclica automática (3s), pausa sob foco/mouse, destaque suave (+15% no desktop) e conectores sólidos (`bi-arrow-right-circle-fill`)
  - [x] Texto de contexto ajustado para linguagem clara e acessível + aviso explícito de triagem preliminar
  - [x] Zona neutra de Oportunidades com Central de Avisos por perfil quando o usuário está autenticado (sem exigir logout para navegar entre Home e Painel)
  - [x] Rodapé institucional com modais nativos (`<dialog>`) de Termos de Uso e Política de Privacidade (LGPD)
  - [x] Isolamento de classe `.home-cabecalho-secao` para evitar conflito com `.cabecalho-secao` de `painel.css`
- **Parte B — Login, Cadastro e Navegação de Retorno** *(próxima etapa antes do PR)*
  - [ ] Atualizar caminhos dos ícones movidos para `public/assets/img/login/`
  - [ ] Adicionar opção "Manter conectado" (sessão persistente com `remember_token`) e ponto de entrada para recuperação de senha
  - [ ] Adicionar link de retorno para a página inicial nos painéis sem encerrar a sessão
  - [ ] Incluir aceite/links de Termos de Uso e Política de Privacidade no cadastro

### Etapa 2 — Página Pública do Edital e Interações *(futura)*
- [ ] Botão de favoritar edital
- [ ] Seção de comentários (postagem, respostas encadeadas, destaque oficial e denúncia)
- [ ] Modal "Reportar erro no edital"

### Etapa 3 — Painel do Estudante (Favoritos e Alertas) *(futura)*
- [ ] Filtro rápido "Meus Favoritos"
- [ ] Indicadores visuais de prazo próximo e selo de retificação (`RETIFICADO`)
- [ ] Central leve de alertas no cabeçalho do painel

## Registro de alterações por etapa

### Checkpoint 1 — Vitrine Pública (`index.blade.php`, `styles.css` e assets WebP)
- Corrigida a ordem de carregamento entre `@vite` e `styles.css` no `<head>` para impedir sobrescrita dos estilos da página inicial.
- Reorganizada a estrutura de imagens da Home (`public/assets/img/index/` e `tutorial/em_uso/passo_1.webp`, `passo_2.webp`, `passo_3.webp`).
- Implementados os modais legais (`Termos de Uso` e `Política de Privacidade`), o menu responsivo mobile e a Central de Avisos na zona neutra para contas autenticadas.
- Adicionada vitrine cíclica automática de 3 segundos nos 3 passos (com pausa imediata ao passar o mouse ou focar por teclado) e setas sólidas sincronizadas.