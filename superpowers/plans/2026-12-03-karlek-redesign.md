# Novo site Kärlek — Plano de implementação

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Transformar o site Kärlek num site PHP + MySQL com o estilo "Editorial Champanhe" e um painel de administração seguro para gerir coleções, peças e fotos.

**Architecture:** Uma página PHP por ecrã (público na raiz, gestão em `/admin`), com partes partilhadas em `includes/` e `admin/includes/`. Ligação única via PDO a MySQL (XAMPP). Ficheiros enviados vão para `uploads/`, convertidos para WebP com GD.

**Tech Stack:** PHP 8 (o do XAMPP, com GD e pdo_mysql), MySQL/MariaDB, HTML, CSS (variáveis CSS), JavaScript sem bibliotecas. Sem Composer/npm/frameworks.

**Spec:** `docs/superpowers/specs/2026-12-03-karlek-redesign-design.md` (ler antes de qualquer tarefa). Mockups: `.superpowers/mockups/estilos.html` (opção A), `paginas-estilo-a.html`, `admin.html`. Onde mockup e spec divergem, vale a spec.

## Global Constraints

- Código, nomes, tabelas, classes CSS, comentários e textos em **português de Portugal**.
- Sem frameworks, bibliotecas, Composer, npm ou CDNs. Fontes servidas de `assets/fonts/`.
- Toda a saída de dados passa por `e()`; todo o SQL com valores usa `prepare`/`execute`.
- Todos os links/imagens via `url()` / `foto_url()` (funciona em `http://localhost/<qualquer-pasta>/`).
- Paleta: `--marfim #f6f1ea`, `--marfim-escuro #ece4d8`, `--texto #2b2622`, `--suave #6f655c`, `--dourado #9a7b4f`, `--dourado-claro #e5d3b3`. Títulos Cormorant Garamond 300; texto Jost.
- Upload: ≤ 5 MB, só JPG/PNG/WebP (verificado com `finfo` + `getimagesize`), reconvertido para WebP, largura máx. 1600 px, qualidade 80, nome aleatório.
- Login: bloqueio após **5** falhas do mesmo IP em **15** min; sessão expira após **30** min sem atividade.
- **Aprendizagem:** cada tarefa cria `docs/aprendizagem-rascunhos/TNN.md` com uma entrada (modelo do topo de `APRENDIZAGEM.md`) para cada técnica/ferramenta nova que introduziu. (Ficheiros separados para agentes em paralelo não colidirem; a Tarefa 12 junta tudo em `APRENDIZAGEM.md`.) Tarefa sem rascunho = tarefa por terminar.
- **Commits:** em português, imperativo, curtos (estilo `Otimizar imagens do website para WebP`), no branch `redesign`. O aluno autoriza os commits por tarefa ao aprovar este plano para execução; nunca fazer push nem merge para `main` sem pedido.
- PHP de linha de comandos para verificação: `C:\xampp\php\php.exe` (tem GD; o PHP do WinGet não tem). Site em `http://localhost/karlek/`.

## Review Focus

1. **Envio que excede `post_max_size`** (ex.: 12 fotos de 5 MB): o PHP esvazia `$_POST`/`$_FILES` em silêncio → o formulário deve mostrar "Os ficheiros são demasiado grandes no total" em vez de falhar o CSRF ou não fazer nada. (Tarefa 10)
2. **Peça sem fotos / coleção sem peças:** grelhas, página da peça, início e dashboard não podem dar erro nem imagem partida — mostram um marcador neutro. (Tarefas 5, 6, 8)
3. **Apagar a foto que é capa:** outra foto da peça passa a capa automaticamente. (Tarefa 10)
4. **Peça de uma coleção em rascunho acedida por `peca.php?id=`:** 404, não a mostra. (Tarefa 6)
5. **Nomes com acentos e caracteres especiais** (`Kärlek`, `Coleção "Verão"`, `<b>`): guardados e mostrados corretamente (utf8mb4 + `e()`). (Tarefas 1, 9)

## Ondas de execução (paralelismo)

| Onda | Tarefas (em paralelo dentro da onda) | Depende de |
|---|---|---|
| 0 | **Pré-requisito do aluno:** instalar XAMPP, ligar Apache+MySQL, criar junção (Tarefa 1, passo 1) | — |
| 1 | T1 Fundação | onda 0 |
| 2 | T2 Base de dados · T3 Estilo e fontes · T7 Upload | T1 |
| 3 | T4 Segurança do admin · T5 Topo/rodapé + páginas estáticas | T2, T3 |
| 4 | T6 Páginas de coleções · T8 Login e dashboard | T4, T5, T7 |
| 5 | T9 Admin coleções | T8 |
| 6 | T10 Admin peças e fotos | T9 |
| 7 | T11 Limpeza e README | tudo |
| 8 | T12 Documentação final e verificação | T11 |

Agentes em paralelo só tocam nos ficheiros da sua tarefa.

## Estrutura de ficheiros (resumo de responsabilidades)

| Ficheiro | Responsabilidade |
|---|---|
| `includes/config.exemplo.php` → `config.php` | constantes de configuração |
| `includes/ligacao.php` | cria `$pdo` |
| `includes/funcoes.php` | utilitários comuns (escape, URLs, flash, 404, atividade) |
| `includes/topo.php`, `rodape.php` | layout público |
| `admin/includes/sessao.php` | sessão segura + timeout |
| `admin/includes/so-admin.php` | porteiro das páginas admin |
| `admin/includes/csrf.php` | tokens CSRF |
| `admin/includes/autenticacao.php` | credenciais e limite de tentativas |
| `admin/includes/upload.php` | validar/converter/apagar imagens |
| `admin/includes/topo-admin.php`, `rodape-admin.php` | layout admin |
| `tests/verificar.php` + `tests/teste-*.php` | testes em PHP puro, sem dependências |

---

### Task 1: Fundação (branch, pastas, config, ligação, funções, testes)

**Files:**
- Create: `.gitignore`, `includes/config.exemplo.php`, `includes/ligacao.php`, `includes/funcoes.php`, `tests/verificar.php`, `tests/teste-funcoes.php`, `docs/aprendizagem-rascunhos/T01.md`
- Move: `Imagens/logo-karlek.png`, `Imagens/karlek-nome.png`, `Imagens/instagram.svg` → `assets/img/` (copiar; os originais saem na T11)
- Modify: `CLAUDE.md` (secção 1: regra dos rascunhos; secção 3/4: MySQL/XAMPP, `http://localhost/karlek/`)

**Interfaces:**
- Produces:
  - Constantes (config): `DB_HOST='localhost'`, `DB_NOME='karlek'`, `DB_UTILIZADOR='root'`, `DB_PALAVRA_PASSE=''`, `EMAIL_CONTACTO=''`, `INSTAGRAM_URL='https://www.instagram.com/karlek.pt/'`, `MODO_DEBUG=false`
  - `includes/ligacao.php` define `$pdo` (DSN `mysql:host=…;dbname=…;charset=utf8mb4`, `ERRMODE_EXCEPTION`, `DEFAULT_FETCH_MODE=FETCH_ASSOC`). Em erro: mensagem genérica (detalhe só se `MODO_DEBUG`).
  - `e(?string $texto): string`
  - `url(string $caminho = ''): string` — base = `dirname($_SERVER['SCRIPT_NAME'])` sem barra final e sem o sufixo `/admin`; devolve `base . '/' . ltrim($caminho, '/')`
  - `foto_url(?string $ficheiro, string $pasta = 'pecas'): string` — `null`/vazio → `url('assets/img/sem-foto.svg')`
  - `id_da_query(string $nome = 'id'): ?int` — `filter_input(INPUT_GET, …, FILTER_VALIDATE_INT)`, `null` se inválido ou ≤ 0
  - `redirecionar(string $caminho): never` — `header('Location: ' . url($caminho)); exit;`
  - `mostrar_404(): never` — `http_response_code(404); require __DIR__ . '/../404.php'; exit;`
  - `definir_flash(string $tipo, string $mensagem): void` / `obter_flash(): ?array` (`['tipo'=>…, 'mensagem'=>…]`, apaga da sessão ao ler; `$tipo` ∈ `sucesso|erro`)
  - `registar_atividade(PDO $pdo, string $descricao): void`
  - `tests/verificar.php`: `verificar(bool $condicao, string $descricao): void` (imprime `OK`/`FALHOU`, conta falhas) e `terminar_testes(): never` (exit 1 se houve falhas)

- [ ] **Step 1 (aluno):** Instalar XAMPP, arrancar Apache e MySQL no painel, e criar a junção (PowerShell como administrador):
  `cmd /c mklink /J C:\xampp\htdocs\karlek "C:\Users\psdma\Desktop\Karlek PHP - Cópia"`
  Expected: `http://localhost/karlek/index.html` abre o site antigo.
- [ ] **Step 2:** `git switch -c redesign`; criar `.gitignore` com `includes/config.php`, `.superpowers/`, `*.db`, `Thumbs.db`, `desktop.ini`.
- [ ] **Step 3: Escrever o teste** `tests/teste-funcoes.php`:
  - `e('<b>"Kärlek"</b>') === '&lt;b&gt;&quot;Kärlek&quot;&lt;/b&gt;'`; `e(null) === ''`
  - com `$_SERVER['SCRIPT_NAME']='/karlek/peca.php'`: `url('assets/css/site.css') === '/karlek/assets/css/site.css'`
  - com `'/karlek/admin/dashboard.php'`: `url('uploads/pecas/a.webp') === '/karlek/uploads/pecas/a.webp'`
  - com `'/index.php'` (raiz): `url('sobre.php') === '/sobre.php'`
  - `foto_url(null)` termina em `assets/img/sem-foto.svg`; `foto_url('x.webp','colecoes')` termina em `uploads/colecoes/x.webp`
- [ ] **Step 4:** `C:\xampp\php\php.exe tests\teste-funcoes.php` → FALHOU (funções não existem).
- [ ] **Step 5:** Implementar `config.exemplo.php`, `ligacao.php`, `funcoes.php`, `verificar.php`, criar `assets/img/sem-foto.svg` (retângulo `#ece4d8` com o "ä" do logo em `#9a7b4f`), copiar logos. Copiar `config.exemplo.php` para `config.php`.
- [ ] **Step 6:** Correr o teste → todas `OK`, exit 0. `php -l` em cada ficheiro novo → `No syntax errors`.
- [ ] **Step 7:** Escrever `T01.md` (include/require, constantes `define`, `.gitignore`, junção `mklink /J`, PDO com MySQL e utf8mb4, testes sem framework) e atualizar `CLAUDE.md`.
- [ ] **Step 8: Commit** `Criar fundação do projeto PHP com MySQL`

---

### Task 2: Base de dados e migração dos dados

**Files:**
- Create: `database/esquema.sql`, `database/ferramentas/gerar-dados.php`, `database/karlek.sql` (gerado), `database/criar-admin.php`, `uploads/pecas/*.webp`, `uploads/colecoes/aura-urbana.webp`, `docs/aprendizagem-rascunhos/T02.md`

**Interfaces:**
- Consumes: `includes/ligacao.php` (T1)
- Produces: tabelas exatamente como abaixo (todas `ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`):
  ```
  administradores(id INT AI PK, email VARCHAR(190) UNIQUE NOT NULL, palavra_passe_hash VARCHAR(255) NOT NULL, criado_em DATETIME DEFAULT CURRENT_TIMESTAMP)
  colecoes(id INT AI PK, nome VARCHAR(120) NOT NULL, estacao VARCHAR(80) NOT NULL DEFAULT '', descricao TEXT, foto_capa VARCHAR(255) NULL,
           estado ENUM('rascunho','publicada') NOT NULL DEFAULT 'rascunho', ordem INT NOT NULL DEFAULT 0,
           criado_em DATETIME DEFAULT CURRENT_TIMESTAMP, atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)
  pecas(id INT AI PK, colecao_id INT NOT NULL FK→colecoes(id) ON DELETE CASCADE, nome VARCHAR(120) NOT NULL, descricao TEXT,
        ordem INT NOT NULL DEFAULT 0, criado_em …, atualizado_em … ON UPDATE …)
  fotos(id INT AI PK, peca_id INT NOT NULL FK→pecas(id) ON DELETE CASCADE, ficheiro VARCHAR(255) NOT NULL, e_capa TINYINT(1) NOT NULL DEFAULT 0, ordem INT NOT NULL DEFAULT 0)
  atividade(id INT AI PK, descricao VARCHAR(255) NOT NULL, criado_em DATETIME DEFAULT CURRENT_TIMESTAMP)
  tentativas_login(id INT AI PK, ip VARCHAR(45) NOT NULL, email VARCHAR(190) NOT NULL DEFAULT '', criado_em DATETIME DEFAULT CURRENT_TIMESTAMP, INDEX(ip, criado_em))
  ```
- `karlek.sql` começa com `CREATE DATABASE IF NOT EXISTS karlek …; USE karlek;` e `DROP TABLE IF EXISTS` (ordem inversa das FK), para se poder importar de novo.
- Administrador de demonstração: email `admin@karlek.pt`, palavra-passe `Karlek-Demo-2027` (só o hash `password_hash(..., PASSWORD_DEFAULT)` vai para o SQL; a palavra-passe aparece só no README da T11).

- [ ] **Step 1:** Escrever `esquema.sql` com as tabelas acima.
- [ ] **Step 2:** Escrever `gerar-dados.php` (CLI, lê `karlek.db` com `pdo_sqlite` — usar o `php` do WinGet, que tem sqlite): cria coleção id 1 "Aura Urbana", estação "Primavera / Verão 2027", publicada, descrição atual de `colecoes.php`, `foto_capa='aura-urbana.webp'` (cópia de `Imagens/DSC01810.webp`); 26 peças (nome/descrição de `vestidos`, `ordem` = id); para cada linha de `imagens_vestido` copia o ficheiro para `uploads/pecas/p{peca_id}-{n}.webp` (**uma cópia por linha**, mesmo que o original se repita) e `e_capa=1` na foto igual a `vestidos.imagem` (se nenhuma igualar, a primeira); escreve `karlek.sql` = `esquema.sql` + INSERTs + admin demo.
- [ ] **Step 3:** Correr `php database\ferramentas\gerar-dados.php` → "26 peças, 126 fotos". Verificar: `ls uploads/pecas | wc -l` = 126.
- [ ] **Step 4:** Importar: `C:\xampp\mysql\bin\mysql.exe -u root < database\karlek.sql`. Verificar com `mysql -u root karlek -e "SELECT COUNT(*) FROM pecas; SELECT COUNT(*) FROM fotos; SELECT peca_id, SUM(e_capa) s FROM fotos GROUP BY peca_id HAVING s<>1;"` → 26, 126, zero linhas.
- [ ] **Step 5:** Verificar cascade numa cópia: criar BD `karlek_teste` com o mesmo SQL (substituir o nome), `DELETE FROM colecoes WHERE id=1` → `SELECT COUNT(*) FROM fotos` = 0; apagar `karlek_teste`.
- [ ] **Step 6:** Escrever `criar-admin.php` (CLI: `php criar-admin.php email palavra-passe`; recusa se executado via browser com `PHP_SAPI !== 'cli'`; insere ou atualiza o hash).
- [ ] **Step 7:** `T02.md` (MySQL vs SQLite, InnoDB, utf8mb4, FK + ON DELETE CASCADE, ENUM, índices, migração, phpMyAdmin import).
- [ ] **Step 8: Commit** `Criar base de dados MySQL e migrar coleção Aura Urbana`

---

### Task 3: Sistema visual (fontes, CSS do site, DESIGN.md)

**Files:**
- Create: `assets/fonts/*.woff2`, `assets/css/site.css`, `docs/aprendizagem-rascunhos/T03.md`
- Modify: `DESIGN.md` (reescrever com a identidade nova)

**Interfaces:**
- Produces classes que as tarefas 5 e 6 usam (fiéis a `paginas-estilo-a.html` e opção A de `estilos.html`): `.topo`, `.topo--transparente`, `.menu`, `.menu a.ativo`, `.botao-menu` (hambúrguer), `.heroi`, `.heroi__texto`, `.botao`, `.botao--escuro`, `.botao--linha`, `.titulo-seccao`, `.etiqueta` (texto pequeno maiúsculo dourado), `.grelha-destaque`, `.lista-colecoes`, `.cartao-colecao`, `.cab-colecao`, `.grelha-pecas`, `.peca`, `.peca__foto`, `.peca__foto img.segunda`, `.detalhe-peca`, `.miniaturas`, `.foto-grande`, `.info-peca`, `.navegacao-pecas`, `.texto-pagina` (Sobre/Contactos), `.lightbox`, `.lightbox.aberta`, `.rodape`, `.vazio` (mensagem de lista vazia).

- [ ] **Step 1 (pedir autorização ao aluno antes de descarregar):** descarregar para `assets/fonts/` (licença OFL) de `https://cdn.jsdelivr.net/fontsource/fonts/<familia>@latest/latin-<peso>-<estilo>.woff2`: `cormorant-garamond` 300 normal, 300 italic, 400 normal, 400 italic; `jost` 300, 400, 500 normal.
- [ ] **Step 2:** `site.css`: `@font-face` (com `font-display: swap`), variáveis da paleta em `:root`, reset leve, todas as classes acima; breakpoints 1024px (grelha de peças 3 col), 768px (1–2 col, menu hambúrguer, herói com altura 70vh), 480px. `img { max-width:100% }`.
- [ ] **Step 3:** Verificar com uma página de teste temporária `tests/vitrine-css.html` com um exemplo de cada componente; abrir no browser em 1280px e 375px — sem scroll horizontal, fontes carregadas (DevTools → Network sem pedidos externos). Apagar a vitrine no fim.
- [ ] **Step 4:** Reescrever `DESIGN.md` (paleta, tipografia, componentes com nomes de classe, breakpoints, regras de imagem).
- [ ] **Step 5:** `T03.md` (variáveis CSS, `@font-face`/woff2/fontes locais e porquê, BEM simples, `aspect-ratio`, transições, media queries mobile).
- [ ] **Step 6: Commit** `Criar sistema visual Editorial Champanhe`

---

### Task 4: Segurança do admin (sessão, CSRF, autenticação)

**Files:**
- Create: `admin/includes/sessao.php`, `admin/includes/csrf.php`, `admin/includes/autenticacao.php`, `admin/includes/so-admin.php`, `tests/teste-csrf.php`, `docs/aprendizagem-rascunhos/T04.md`

**Interfaces:**
- Consumes: `funcoes.php`, `$pdo`
- Produces:
  - `iniciar_sessao_segura(): void` — `session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','path'=>'/'])`, `session_start()` se ainda não iniciada
  - `csrf_token(): string` (32 bytes `random_bytes` → hex, guardado em `$_SESSION['csrf']`), `csrf_campo(): string` (`<input type="hidden" name="csrf" value="…">`), `csrf_valido(?string $enviado): bool` (`hash_equals`), `csrf_verificar(): void` (POST sem token válido → `http_response_code(400)`, mensagem, `exit`)
  - `login_bloqueado(PDO $pdo, string $ip): bool` (≥ 5 tentativas nos últimos 15 min), `registar_tentativa_falhada(PDO $pdo, string $ip, string $email): void`, `limpar_tentativas(PDO $pdo, string $ip): void`, `verificar_credenciais(PDO $pdo, string $email, string $palavra_passe): ?int` (id do admin)
  - `so-admin.php`: chama `iniciar_sessao_segura()`; sem `$_SESSION['admin_id']` → `redirecionar('admin/entrar.php')`; `time() - $_SESSION['ultima_atividade'] > 1800` → destrói sessão e `redirecionar('admin/entrar.php?expirou=1')`; senão atualiza `ultima_atividade`. Inclui `csrf.php` e `ligacao.php`/`funcoes.php`.

- [ ] **Step 1: Teste** `tests/teste-csrf.php`: com `$_SESSION = []`: `csrf_token()` tem 64 caracteres; chamado duas vezes devolve o mesmo; `csrf_valido($token)` true; `csrf_valido('x')` false; `csrf_valido(null)` false; `csrf_campo()` contém `name="csrf"` e o token.
- [ ] **Step 2:** Correr → FALHOU. **Step 3:** implementar `csrf.php` e `sessao.php`. **Step 4:** Correr → OK.
- [ ] **Step 5:** Implementar `autenticacao.php` e `so-admin.php`. Verificar na BD (com T2 feita): script temporário que chama `registar_tentativa_falhada` 5× com IP `203.0.113.9` → `login_bloqueado` true; IP `203.0.113.10` → false; `limpar_tentativas` → false. `verificar_credenciais($pdo,'admin@karlek.pt','Karlek-Demo-2027')` devolve 1; com palavra-passe errada `null`. Apagar o script.
- [ ] **Step 6:** `T04.md` (sessões e cookies HttpOnly/SameSite, CSRF e `hash_equals`, `random_bytes`, força bruta e rate limiting, timeout de inatividade, porquê mensagens de erro genéricas).
- [ ] **Step 7: Commit** `Adicionar sessão segura, CSRF e limite de tentativas de login`

---

### Task 5: Topo, rodapé e páginas estáticas

**Files:**
- Create: `includes/topo.php`, `includes/rodape.php`, `assets/js/site.js` (só o menu móvel nesta tarefa), `sobre.php`, `contactos.php`, `404.php`, `docs/aprendizagem-rascunhos/T05.md`

**Interfaces:**
- Consumes: classes da T3, `funcoes.php`
- Produces: contrato de `topo.php` — antes do `require`, a página define `$titulo_pagina` (string, obrigatório; `<title>` = `"$titulo_pagina | Kärlek"`), `$descricao_pagina` (opcional, `meta description`), `$pagina_ativa` (`'inicio'|'colecoes'|'sobre'|'contactos'|''`), `$topo_transparente` (bool, default false). `rodape.php` fecha `</main></body></html>` e carrega `site.js` com `defer`. Menu: Início · Coleções · Sobre · Contactos. Rodapé de 4 colunas como o mockup (Instagram via `INSTAGRAM_URL`).

- [ ] **Step 1:** Implementar `topo.php`/`rodape.php` e o menu hambúrguer (`site.js`: botão `aria-expanded` alterna classe `menu--aberto`).
- [ ] **Step 2:** `sobre.php` e `contactos.php` com o texto **exato** de `sobre.html`/`contactos.html`, no novo estilo (contactos: morada, "Como chegar", Instagram, foto `uploads/pecas/p4-2.webp` ou equivalente; email só se `EMAIL_CONTACTO` não vazio, senão "Em breve disponível."). `404.php` com título "Página não encontrada" e botão para Coleções (funciona incluído por `mostrar_404()` e acedido diretamente).
- [ ] **Step 3: Verificar:** `curl -s -o NUL -w "%{http_code}" http://localhost/karlek/sobre.php` → 200; idem `contactos.php` → 200; `curl -s http://localhost/karlek/sobre.php | findstr "Elegância com alma portuguesa"` encontra; no browser a 375px o menu abre/fecha; `php -l` OK.
- [ ] **Step 4:** `T05.md` (`include`/`require` e partilha de layout, variáveis antes do include, `aria-expanded`, `defer`, `meta description`).
- [ ] **Step 5: Commit** `Criar topo, rodapé e páginas Sobre e Contactos em PHP`

---

### Task 6: Páginas de coleções (início, coleções, coleção, peça)

**Files:**
- Create: `index.php`, `colecoes.php` (substitui o atual), `colecao.php`, `peca.php`, `docs/aprendizagem-rascunhos/T06.md`
- Modify: `assets/js/site.js` (miniaturas + lightbox)

**Interfaces:**
- Consumes: T1, T2 (tabelas), T3 (classes), T5 (topo/rodapé)
- Regras de consulta: só coleções `estado='publicada'`; ordenar `ordem ASC, criado_em DESC` (peças: `ordem ASC, id ASC`; fotos: `e_capa DESC, ordem ASC, id ASC`).

- [ ] **Step 1: `index.php`** — herói a ecrã inteiro com a 1.ª coleção publicada (capa `foto_url($c['foto_capa'],'colecoes')`, `object-position: center 25%`, etiqueta da estação, nome, "Elegância com alma portuguesa.", botão "Descobrir coleção" → `colecao.php?id=`), `$topo_transparente = true`; "Peças em destaque" = 3 primeiras peças dessa coleção com a capa; faixa "Sobre" curta. Sem coleções publicadas: herói com `DSC01810` não existe → usar texto + botão para Sobre (sem imagem partida).
- [ ] **Step 2: `colecoes.php`** — cartões (capa, estação, nome) → `colecao.php?id=`. Lista vazia → `.vazio` "Novas coleções em breve."
- [ ] **Step 3: `colecao.php`** — `id_da_query()`; coleção inexistente ou rascunho → `mostrar_404()`. Cabeçalho + grelha de peças (capa + 2.ª foto em `img.segunda` se existir; nome). Todas as imagens `loading="lazy"` e `alt` = nome da peça. Sem peças → `.vazio`.
- [ ] **Step 4: `peca.php`** — peça cuja coleção não está publicada → 404. Miniaturas + foto grande + lightbox (setas ←/→, Esc, clicar fora fecha), nome, descrição (`nl2br(e(...))`), migalhas, botão "Pedir informações" (`mailto:EMAIL_CONTACTO?subject=` + `rawurlencode("Informações sobre $nome")` se configurado, senão `INSTAGRAM_URL` em nova janela com `rel="noopener noreferrer"`), peça anterior/seguinte dentro da mesma coleção (pela ordem), voltar à coleção. Sem fotos → `foto_url(null)`, sem miniaturas.
- [ ] **Step 5: Verificar:** `curl` status: `index.php` 200, `colecoes.php` 200, `colecao.php?id=1` 200, `colecao.php?id=999` 404, `colecao.php?id=abc` 404, `peca.php?id=1` 200, `peca.php?id=0` 404. No MySQL: `UPDATE colecoes SET estado='rascunho' WHERE id=1` → `peca.php?id=1` 404 e `colecoes.php` mostra a mensagem vazia → repor `publicada`. Browser 1280px e 375px: hover 2.ª foto, miniaturas, lightbox com teclado.
- [ ] **Step 6:** `T06.md` (JOIN e ORDER BY, filtrar por estado, 404 correto, lazy loading, lightbox com eventos de teclado, `nl2br`, `mailto` e `rawurlencode`).
- [ ] **Step 7: Commit** `Criar páginas públicas de coleções e peças`

---

### Task 7: Upload de imagens

**Files:**
- Create: `admin/includes/upload.php`, `uploads/.htaccess`, `tests/teste-upload.php`, `tests/ficheiros/` (gerados pelo teste), `docs/aprendizagem-rascunhos/T07.md`

**Interfaces:**
- Produces:
  - `const TAMANHO_MAXIMO = 5 * 1024 * 1024; const LARGURA_MAXIMA = 1600; const QUALIDADE_WEBP = 80;`
  - `normalizar_ficheiros(array $campo): array` — converte `$_FILES['fotos']` (múltiplo) numa lista de arrays `['name','type','tmp_name','error','size']`; aceita também campo simples
  - `validar_imagem(array $ficheiro): ?string` — `null` se válida, senão mensagem em português ("Ficheiro demasiado grande (máx. 5 MB).", "Tipo de ficheiro não permitido.", "Erro no envio.")
  - `guardar_imagem_webp(string $caminho_origem, string $pasta): string` — `$pasta` ∈ `pecas|colecoes`; reconverte com GD (`imagecreatefromjpeg/png/webp`, preserva transparência PNG com fundo `#f6f1ea`), redimensiona se largura > 1600, grava `bin2hex(random_bytes(16)) . '.webp'` em `uploads/$pasta/`; devolve o nome
  - `apagar_ficheiro_upload(string $pasta, string $ficheiro): void` — só aceita nomes que passem `basename($f) === $f` (sem `../`)
  - `pedido_excedeu_limite(): bool` — `$_SERVER['REQUEST_METHOD']==='POST' && empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0`
- `uploads/.htaccess`: `php_flag engine off` + `<FilesMatch "\.(php|phtml|phar)$"> Require all denied </FilesMatch>`

- [ ] **Step 1: Teste** `tests/teste-upload.php` (gera os ficheiros com GD em `tests/ficheiros/`): JPG 3000×2000 válido → `validar_imagem` null e `guardar_imagem_webp` cria `.webp` com largura 1600 e nome de 32 hex; PNG transparente 400×400 → webp 400 de largura; ficheiro texto `<?php echo 1;` renomeado `falso.jpg` → "Tipo de ficheiro não permitido."; `size` 6 MB → "Ficheiro demasiado grande (máx. 5 MB)."; `error=UPLOAD_ERR_PARTIAL` → "Erro no envio."; `apagar_ficheiro_upload('pecas','../index.php')` não apaga nada; `normalizar_ficheiros` com 2 ficheiros devolve 2 itens. No fim apaga os webp de teste.
  (Nota: `validar_imagem` usa `is_uploaded_file` só fora de testes — aceitar um parâmetro interno `bool $verificar_envio = true`.)
- [ ] **Step 2:** Correr com `C:\xampp\php\php.exe` → FALHOU. **Step 3:** implementar. **Step 4:** Correr → OK.
- [ ] **Step 5:** Verificar `.htaccess`: criar `uploads/pecas/teste.php` com `<?php echo 'PERIGO';` → `curl http://localhost/karlek/uploads/pecas/teste.php` não devolve `PERIGO` (403); apagar o ficheiro.
- [ ] **Step 6:** `T07.md` (`$_FILES`, `finfo`/tipo MIME real vs extensão, `getimagesize`, GD e reconversão como limpeza, nomes aleatórios, path traversal, `.htaccess`, `post_max_size`).
- [ ] **Step 7: Commit** `Adicionar envio seguro de imagens com conversão para WebP`

---

### Task 8: Login, layout do admin, dashboard e palavra-passe

**Files:**
- Create: `admin/entrar.php` (substitui), `admin/sair.php`, `admin/dashboard.php`, `admin/palavra-passe.php`, `admin/index.php` (redireciona para dashboard), `admin/includes/topo-admin.php`, `admin/includes/rodape-admin.php`, `assets/css/admin.css`, `docs/aprendizagem-rascunhos/T08.md`
- Delete: `admin/config.php`, `admin/painel.php`, `admin/so-admin.php` (vazios/antigos), `admin/admin.css`

**Interfaces:**
- Consumes: T4 (tudo), T3 (fontes/variáveis — `admin.css` importa as mesmas `@font-face` e variáveis)
- Produces: contrato de `topo-admin.php` — define `$titulo_pagina`, `$menu_ativo` (`'dashboard'|'colecoes'|'palavra-passe'`); mostra barra lateral (Dashboard, Coleções, Palavra-passe, Ver o site ↗, Terminar sessão — este é um formulário POST com CSRF) e o flash de `obter_flash()`. Classes admin: `.app`, `.lateral`, `.conteudo`, `.titulo`, `.numeros`, `.numero`, `.painel`, `.barra`, `.tabela`, `.estado--publicada`, `.estado--rascunho`, `.form`, `.btn`, `.btn--linha`, `.btn--perigo`, `.flash--sucesso`, `.flash--erro`.

- [ ] **Step 1: `entrar.php`** (layout do mockup admin #1): `iniciar_sessao_segura()`; já autenticado → dashboard; POST: `csrf_verificar()`; se `login_bloqueado` → "Demasiadas tentativas. Tente novamente dentro de 15 minutos."; senão `verificar_credenciais` → sucesso: `session_regenerate_id(true)`, `$_SESSION['admin_id']`, `ultima_atividade`, `limpar_tentativas`, `registar_atividade('Entrou no painel')`, redirecionar; falha: `registar_tentativa_falhada` e "Email ou palavra-passe incorretos.". `?expirou=1` → "A sessão expirou por inatividade."
- [ ] **Step 2: `sair.php`** — só POST com CSRF; destrói sessão e cookie; → `entrar.php`.
- [ ] **Step 3: `dashboard.php`** (mockup #2): contadores (coleções + publicadas, peças, fotos, última alteração = `MAX(criado_em)` de `atividade` formatada "há N dias"/"hoje"); barras "peças por coleção" com largura % relativa ao máximo; últimas 5 de `atividade`; "A precisar de atenção": peças com `descricao` vazia/NULL, peças com ≤ 1 foto, coleções sem peças — cada uma com ligação para editar. Saudação "Olá" (sem nome inventado).
- [ ] **Step 4: `palavra-passe.php`** — atual + nova + confirmar; nova ≥ 10 caracteres e igual à confirmação; verifica a atual com `password_verify`; grava `password_hash`; `registar_atividade('Alterou a palavra-passe')`.
- [ ] **Step 5: Verificar:** sem sessão, `curl -s -o NUL -w "%{http_code} %{redirect_url}" http://localhost/karlek/admin/dashboard.php` → `302 …/admin/entrar.php`; login no browser com a conta demo → dashboard mostra 1 coleção, 26 peças, 126 fotos; POST em `entrar.php` com `csrf=x` (curl) → 400; 5 logins errados → mensagem de bloqueio no 6.º; terminar sessão volta ao login; mudar palavra-passe e entrar com a nova, depois repor `Karlek-Demo-2027` com `database/criar-admin.php`.
- [ ] **Step 6:** `T08.md` (fluxo de login completo, `session_regenerate_id`, logout por POST, consultas de agregação `COUNT`/`GROUP BY`/`LEFT JOIN`, barras em CSS, flash messages, layout com barra lateral).
- [ ] **Step 7: Commit** `Criar login, dashboard e alteração de palavra-passe do painel`

---

### Task 9: Admin — gerir coleções

**Files:**
- Create: `admin/colecoes.php`, `admin/colecao-editar.php`, `admin/colecao-apagar.php`, `assets/js/admin.js` (confirmar apagar), `docs/aprendizagem-rascunhos/T09.md`

**Interfaces:**
- Consumes: T4, T7 (`validar_imagem`, `guardar_imagem_webp`, `apagar_ficheiro_upload`), T8 (layout)
- Produces: `admin/pecas.php?colecao=N` é ligado a partir daqui (criado na T10). Botões de apagar usam `<form method="post" data-confirmar="Tem a certeza que quer apagar …?">` tratado por `admin.js`.

- [ ] **Step 1: `colecoes.php`** (mockup #3): tabela com capa, nome, estação, nº peças (`LEFT JOIN … GROUP BY`), estado, ações Editar / Peças / Apagar; botão "+ Nova coleção"; lista vazia → mensagem.
- [ ] **Step 2: `colecao-editar.php`**: sem `id` cria, com `id` edita (inexistente → flash erro + voltar). Campos nome (obrigatório, ≤ 120), estação, descrição, estado (select), ordem (int), foto de capa (opcional ao editar; ao substituir apaga o ficheiro antigo). Erros de validação mostram o formulário com os valores preenchidos. Sucesso → flash "Coleção guardada." + `registar_atividade('Criou/Editou coleção "<nome>"')`.
- [ ] **Step 3: `colecao-apagar.php`**: só POST + CSRF; antes de apagar, lê todos os `fotos.ficheiro` das peças e a `foto_capa` e apaga-os do disco; depois `DELETE` (cascade); flash + atividade.
- [ ] **Step 4: Verificar no browser:** criar coleção "Coleção \"Verão\" <b>teste</b>" com capa PNG → aparece na lista com o nome escapado (sem negrito); passar a publicada → aparece em `colecoes.php` público; editar; apagar → desaparece da lista, ficheiro da capa já não existe em `uploads/colecoes/`; GET direto a `colecao-apagar.php` → 405/redireciona sem apagar.
- [ ] **Step 5:** `T09.md` (CRUD, INSERT vs UPDATE no mesmo formulário, validação no servidor, padrão POST-redirect-GET, apagar só por POST, `lastInsertId`, confirmação em JS).
- [ ] **Step 6: Commit** `Criar gestão de coleções no painel`

---

### Task 10: Admin — peças e fotos

**Files:**
- Create: `admin/pecas.php`, `admin/peca-editar.php`, `admin/peca-apagar.php`, `admin/foto-acao.php` (capa / apagar), `docs/aprendizagem-rascunhos/T10.md`
- Modify: `assets/js/admin.js` (arrastar e largar + pré-visualização)

**Interfaces:**
- Consumes: T7, T8, T9 (`data-confirmar`)
- `foto-acao.php`: POST com `csrf`, `foto_id`, `acao` ∈ `capa|apagar`; redireciona para `peca-editar.php?id=<peca>`.

- [ ] **Step 1: `pecas.php?colecao=N`**: tabela (capa, nome, nº fotos, ações Editar / Ver no site / Apagar), "+ Nova peça" (`peca-editar.php?colecao=N`); coleção inexistente → voltar com flash erro.
- [ ] **Step 2: `peca-editar.php`** (mockup #4): campos coleção (select), nome (obrigatório), descrição; input `fotos[]` `multiple accept="image/jpeg,image/png,image/webp"` + zona de arrastar com pré-visualização (`admin.js`). Ao guardar: se `pedido_excedeu_limite()` → flash erro "Os ficheiros são demasiado grandes no total (limite do servidor: <ini_get('post_max_size')>)." sem verificar CSRF; senão processa cada ficheiro: válidos são guardados (`ordem` = máx + 1; se a peça não tinha capa, a primeira fica `e_capa=1`), inválidos listados na mensagem ("2 fotos guardadas; 1 recusada: falso.jpg — Tipo de ficheiro não permitido."). Grelha das fotos atuais com botões "Tornar capa" e "✕" (formulários para `foto-acao.php`).
- [ ] **Step 3: `foto-acao.php`**: `capa` → numa transação, `e_capa=0` em todas as fotos da peça e `1` na escolhida; `apagar` → apaga ficheiro + linha; se era capa e há outras fotos, a de menor `ordem` passa a capa. Atividade registada.
- [ ] **Step 4: `peca-apagar.php`**: POST + CSRF; apaga ficheiros das fotos, depois a peça.
- [ ] **Step 5: Verificar no browser:** criar peça com 3 fotos (uma PNG, uma JPG grande, um `falso.jpg`) → 2 guardadas + mensagem de recusa; tornar a 2.ª capa → `colecao.php` público mostra a nova capa; apagar a capa → a outra passa a capa; apagar todas → página pública da peça mostra `sem-foto.svg`; enviar 12 fotos de ~5 MB → mensagem de limite (não um erro CSRF); apagar a peça → ficheiros removidos de `uploads/pecas/`.
- [ ] **Step 6:** `T10.md` (upload múltiplo, transações `beginTransaction/commit`, regras de capa, drag & drop com `DataTransfer` e `FileReader`, `post_max_size`/`upload_max_filesize`).
- [ ] **Step 7: Commit** `Criar gestão de peças e fotografias no painel`

---

### Task 11: Limpeza e README de instalação

**Files:**
- Delete: `index.html`, `sobre.html`, `contactos.html`, `vestido.php`, `admin.php`, `ligacao.php`, `dados.sql`, `karlek.db`, `style.css`, `Imagens/`, `css/` (vazia), `Nova pasta/` (vazia)
- Create: `README.md`, `docs/aprendizagem-rascunhos/T11.md`

- [ ] **Step 1:** `grep -rn "Imagens/\|\.html\"\|style.css\|vestido.php" --include=*.php .` → nenhum resultado (exceto docs). Só então apagar os ficheiros antigos.
- [ ] **Step 2:** `README.md`: o que é o projeto; requisitos (XAMPP); instalação passo a passo — clonar para `C:\xampp\htdocs\karlek`, arrancar Apache+MySQL, phpMyAdmin → Importar `database/karlek.sql`, copiar `includes/config.exemplo.php` para `includes/config.php`, abrir `http://localhost/karlek/`; acesso ao painel `http://localhost/karlek/admin/` com `admin@karlek.pt` / `Karlek-Demo-2027` (aviso: mudar em "Palavra-passe"); estrutura de pastas; como correr os testes.
- [ ] **Step 3: Instalação do zero (simula o professor):** `git clone` do branch para `C:\xampp\htdocs\karlek-teste`, `DROP DATABASE karlek`, seguir o README à letra → `http://localhost/karlek-teste/` mostra o site com 26 peças e o login demo funciona. Apagar `karlek-teste` no fim e reimportar `karlek` se preciso.
- [ ] **Step 4:** `T11.md` (porque se apagaram os ficheiros antigos, README, instalação reprodutível).
- [ ] **Step 5: Commit** `Remover ficheiros antigos e adicionar instruções de instalação`

---

### Task 12: Documentação final e verificação completa

**Files:**
- Modify: `APRENDIZAGEM.md`, `CLAUDE.md`, `OBJECTIVE.md`, `DESIGN.md` (só se faltar algo)
- Delete: `docs/aprendizagem-rascunhos/`

- [ ] **Step 1:** Juntar `T01…T11.md` em `APRENDIZAGEM.md` (atualizar índice; entradas antigas que mudaram — SQLite, `vestido.php`, `config.php` com palavra-passe — reescritas como histórico "antes/depois"); acrescentar o registo cronológico; apagar a pasta de rascunhos.
- [ ] **Step 2:** `CLAUDE.md`: nova estrutura, como correr (XAMPP), regra de aprendizagem, lista de problemas conhecidos atualizada (vazia ou com o que restar). `OBJECTIVE.md`: preencher contexto (critério livre, 2/4 na última apresentação, avaliação pelo resultado, apresentação no portátil, entrega por GitHub), âmbito e fora-de-âmbito da spec, tabela de estado.
- [ ] **Step 3: Checklist final** (spec §11) — todas as páginas públicas 200 e responsivas a 375px; 404 para ids inválidos e rascunhos; CRUD completo de coleções e peças; upload múltiplo; `/admin/*` sem sessão → login; CSRF inválido → 400; `.php` disfarçado rejeitado; `uploads/*.php` não executa; todos os `tests/teste-*.php` OK; `php -l` em todos os `.php`; sem pedidos de rede externos (DevTools).
- [ ] **Step 4: Commit** `Atualizar documentação e caderno de aprendizagem`
