# APRENDIZAGEM.md — Caderno de estudo do projeto Kärlek

Este ficheiro explica **tudo o que é usado no projeto**: ferramentas, linguagens, funções e
decisões. Serve para estudar e para conseguir responder ao professor.

**Regra:** cada coisa nova adicionada ao projeto ganha uma entrada aqui (ver `CLAUDE.md`).
As entradas estão organizadas **por tema** (não por ordem de data). A ordem em que as coisas
foram feitas está no **Registo cronológico**, no fim.

## Modelo de entrada

```
### N. Nome da coisa
- **O quê:** definição numa frase.
- **Onde está:** ficheiro(s) onde é usado.
- **Como funciona:** explicação simples, com exemplo do nosso código.
- **Porquê esta escolha:** que alternativas havia e porque escolhemos esta.
- **Para que serve no projeto:** o problema que resolve.
- **Como explicar ao professor:** 2–3 frases que eu diria em voz alta.
- **Perguntas possíveis:** perguntas que o professor pode fazer (com resposta curta).
```

Entradas de tipo **antes → depois** contam a história de algo que mudou no redesign
(SQLite → MySQL, palavra-passe no código → hash, site antigo → site novo).

---

## Índice

**Parte 1 — Ferramentas e ambiente**

- [1. Git e GitHub](#1-git-e-github)
- [2. XAMPP, Apache e a junção de pastas (`mklink /J`)](#2-xampp-apache-e-a-junção-de-pastas-mklink-j)
- [3. PHP 8 e `php -l`](#3-php-8-e-php--l)
- [4. Claude Code e os ficheiros-guia](#4-claude-code-e-os-ficheiros-guia)
- [5. Testes em PHP sem framework](#5-testes-em-php-sem-framework)
- [6. Formato WebP](#6-formato-webp)
- [78. Laragon em vez do XAMPP](#78-laragon-em-vez-do-xampp)
- [79. SQLite e DB Browser for SQLite — converter o site de MySQL para SQLite (antes → depois)](#79-sqlite-e-db-browser-for-sqlite--converter-o-site-de-mysql-para-sqlite-antes--depois)

**Parte 2 — Base de dados**

- [7. SQLite → MySQL → SQLite — a história da base de dados (antes → depois)](#7-sqlite--mysql--sqlite--a-história-da-base-de-dados-antes--depois)
- [8. Estrutura da base de dados (tabelas, chave primária e estrangeira)](#8-estrutura-da-base-de-dados-tabelas-chave-primária-e-estrangeira)
- [9. InnoDB e `ON DELETE CASCADE`](#9-innodb-e-on-delete-cascade)
- [10. `utf8mb4` e `SET NAMES`](#10-utf8mb4-e-set-names)
- [11. `ENUM`](#11-enum)
- [12. Índices e `UNIQUE`](#12-índices-e-unique)
- [13. PDO com SQLite](#13-pdo-com-sqlite)
- [14. `try/catch` e exceções](#14-trycatch-e-exceções)
- [15. `JOIN`, `LEFT JOIN`, `GROUP BY` e `HAVING`](#15-join-left-join-group-by-e-having)
- [16. `ORDER BY`, `LIMIT`, `OFFSET` e subconsultas (o problema N+1)](#16-order-by-limit-offset-e-subconsultas-o-problema-n1)
- [17. Transações (`beginTransaction` / `commit` / `rollBack`)](#17-transações-begintransaction--commit--rollback)
- [18. Criar a base de dados (`karlek-sqlite.sql` e `karlek.db`)](#18-criar-a-base-de-dados-karlek-sqlitesql-e-karlekdb)
- [19. Script de migração `gerar-dados.php`](#19-script-de-migração-gerar-dadosphp)
- [20. Script `criar-admin.php` (`$argv` e `PHP_SAPI`)](#20-script-criar-adminphp-argv-e-php_sapi)

**Parte 3 — PHP e organização do código**

- [21. Como o PHP gera HTML (`<?php ?>`, `<?= ?>`, `foreach`, `if:`/`endif`)](#21-como-o-php-gera-html-php----foreach-ifendif)
- [22. `require`, `require_once`, `include` e `__DIR__`](#22-require-require_once-include-e-__dir__)
- [23. Topo e rodapé partilhados e variáveis definidas antes do `require`](#23-topo-e-rodapé-partilhados-e-variáveis-definidas-antes-do-require)
- [24. Constantes (`define`, `const`) e `config.exemplo.php`](#24-constantes-define-const-e-configexemplophp)
- [25. Funções auxiliares: `e()`, `url()`, `foto_url()`, `id_da_query()`, `redirecionar()`](#25-funções-auxiliares-e-url-foto_url-id_da_query-redirecionar)
- [26. Tipos em PHP: `?string`, tipos de retorno e `never`](#26-tipos-em-php-string-tipos-de-retorno-e-never)
- [27. `str_ends_with`, `substr` e outras funções de texto](#27-str_ends_with-substr-e-outras-funções-de-texto)
- [28. `filter_input`, `filter_var` e `(int)`](#28-filter_input-filter_var-e-int)
- [29. Formulário POST e validação no servidor](#29-formulário-post-e-validação-no-servidor)
- [30. Redirecionar (`header('Location')` + `exit`) e Post/Redirect/Get](#30-redirecionar-headerlocation--exit-e-postredirectget)
- [31. Mensagens flash](#31-mensagens-flash)
- [32. Página 404 e `http_response_code(404)`](#32-página-404-e-http_response_code404)
- [33. `nl2br(e(...))`, `rawurlencode` e `mailto:`](#33-nl2bre-rawurlencode-e-mailto)
- [34. Pequenas funções e construções PHP usadas no código](#34-pequenas-funções-e-construções-php-usadas-no-código)

**Parte 4 — Segurança**

- [35. Consultas preparadas — proteção contra SQL Injection](#35-consultas-preparadas--proteção-contra-sql-injection)
- [36. `htmlspecialchars` e `e()` — proteção contra XSS](#36-htmlspecialchars-e-e--proteção-contra-xss)
- [37. Sessões e cookies `HttpOnly` / `SameSite`](#37-sessões-e-cookies-httponly--samesite)
- [38. `password_hash` e `password_verify` — antes → depois](#38-password_hash-e-password_verify--antes--depois)
- [39. Fluxo de login, mensagem genérica e enumeração por tempo](#39-fluxo-de-login-mensagem-genérica-e-enumeração-por-tempo)
- [40. Fixação de sessão e `session_regenerate_id(true)`](#40-fixação-de-sessão-e-session_regenerate_idtrue)
- [41. Limite de tentativas de login (força bruta)](#41-limite-de-tentativas-de-login-força-bruta)
- [42. Porteiro `so-admin.php` e expiração por inatividade](#42-porteiro-so-adminphp-e-expiração-por-inatividade)
- [43. CSRF, `hash_equals`, `random_bytes` e `bin2hex`](#43-csrf-hash_equals-random_bytes-e-bin2hex)
- [44. Terminar sessão e apagar só por POST](#44-terminar-sessão-e-apagar-só-por-post)

**Parte 5 — Envio de imagens (upload)**

- [45. Formulário de envio e `$_FILES` (`multipart/form-data`, `fotos[]`, `multiple`)](#45-formulário-de-envio-e-_files-multipartform-data-fotos-multiple)
- [46. Tipo real do ficheiro: `finfo` e `getimagesize`](#46-tipo-real-do-ficheiro-finfo-e-getimagesize)
- [47. Limites de tamanho e de píxeis (bomba de descompressão)](#47-limites-de-tamanho-e-de-píxeis-bomba-de-descompressão)
- [48. GD, reconversão para WebP e orientação EXIF](#48-gd-reconversão-para-webp-e-orientação-exif)
- [49. Nomes aleatórios e `basename()` (path traversal)](#49-nomes-aleatórios-e-basename-path-traversal)
- [50. `uploads/.htaccess` — nunca executar PHP em `uploads/`](#50-uploadshtaccess--nunca-executar-php-em-uploads)
- [51. Limites do PHP: `post_max_size`, `upload_max_filesize`, `max_file_uploads`](#51-limites-do-php-post_max_size-upload_max_filesize-max_file_uploads)

**Parte 6 — Site público (HTML, CSS e JavaScript)**

- [52. Estrutura HTML5, `lang`, `charset` e `<meta name="viewport">`](#52-estrutura-html5-lang-charset-e-meta-nameviewport)
- [53. `<meta name="description">`](#53-meta-namedescription)
- [54. Variáveis CSS (custom properties)](#54-variáveis-css-custom-properties)
- [55. `@font-face` e fontes locais (woff2)](#55-font-face-e-fontes-locais-woff2)
- [56. Nomes de classes BEM simples](#56-nomes-de-classes-bem-simples)
- [57. CSS Grid e Flexbox](#57-css-grid-e-flexbox)
- [58. `aspect-ratio` e `object-fit: cover`](#58-aspect-ratio-e-object-fit-cover)
- [59. Transições e `:hover`](#59-transições-e-hover)
- [60. Media queries (design responsivo)](#60-media-queries-design-responsivo)
- [61. `loading="lazy"` e dimensões nas imagens](#61-loadinglazy-e-dimensões-nas-imagens)
- [62. Links externos seguros (`target="_blank"` + `rel`)](#62-links-externos-seguros-target_blank--rel)
- [63. Menu hambúrguer, JavaScript (`classList.toggle`, `addEventListener`) e `defer`](#63-menu-hambúrguer-javascript-classlisttoggle-addeventlistener-e-defer)
- [64. Acessibilidade: `aria-label`, `aria-expanded`, `aria-controls` e `:focus-visible`](#64-acessibilidade-aria-label-aria-expanded-aria-controls-e-focus-visible)
- [65. Lightbox acessível (eventos de teclado e foco)](#65-lightbox-acessível-eventos-de-teclado-e-foco)

**Parte 7 — Painel de administração**

- [66. Layout do painel com barra lateral (CSS Grid)](#66-layout-do-painel-com-barra-lateral-css-grid)
- [67. CRUD de coleções e de peças](#67-crud-de-coleções-e-de-peças)
- [68. `INSERT` ou `UPDATE` no mesmo formulário (`lastInsertId`)](#68-insert-ou-update-no-mesmo-formulário-lastinsertid)
- [69. Apagar com confirmação em JavaScript (`data-confirmar`, `dataset`) e ficheiros do disco](#69-apagar-com-confirmação-em-javascript-data-confirmar-dataset-e-ficheiros-do-disco)
- [70. Regras da foto de capa](#70-regras-da-foto-de-capa)
- [71. Arrastar e largar fotos (`DataTransfer`) e pré-visualização (`URL.createObjectURL`)](#71-arrastar-e-largar-fotos-datatransfer-e-pré-visualização-urlcreateobjecturl)
- [72. Vários formulários por foto (atributo `form`)](#72-vários-formulários-por-foto-atributo-form)
- [73. Dashboard: contadores, barras só com CSS e registo de atividade](#73-dashboard-contadores-barras-só-com-css-e-registo-de-atividade)

- [77. `overflow-x: auto` — tabelas que deslizam em ecrãs estreitos](#77-overflow-x-auto--tabelas-que-deslizam-em-ecrãs-estreitos)

**Parte 8 — Entrega e histórico do projeto**

- [74. README e instalação reprodutível](#74-readme-e-instalação-reprodutível)
- [75. Remover o site antigo com `git rm`](#75-remover-o-site-antigo-com-git-rm)
- [76. Histórico — o que mudou do site antigo para o redesign (antes → depois)](#76-histórico--o-que-mudou-do-site-antigo-para-o-redesign-antes--depois)

**Parte 9 — Lojas e mapa**

- [80. Leaflet e OpenStreetMap — um mapa na página, carregado de uma CDN](#80-leaflet-e-openstreetmap--um-mapa-na-página-carregado-de-uma-cdn)
- [81. Localização do visitante e distância em linha reta (`navigator.geolocation` e Haversine)](#81-localização-do-visitante-e-distância-em-linha-reta-navigatorgeolocation-e-haversine)
- [82. A tabela `lojas`, o tipo `REAL` e as coordenadas (`CHECK` e `preg_match`)](#82-a-tabela-lojas-o-tipo-real-e-as-coordenadas-check-e-preg_match)

**Parte 10 — Pesquisa no painel e acabamentos visuais**

- [83. Pesquisa e filtro na lista de peças (GET, `LIKE` e consulta com condições)](#83-pesquisa-e-filtro-na-lista-de-peças-get-like-e-consulta-com-condições)
- [84. Cache do browser e o `?v=` nas fotos e no CSS](#84-cache-do-browser-e-o-v-nas-fotos-e-no-css)
- [85. Logo em SVG, favicon e herói com foto vertical (CSS)](#85-logo-em-svg-favicon-e-herói-com-foto-vertical-css)

**[Registo cronológico](#registo-cronológico)** (no fim do ficheiro)

---

# Parte 1 — Ferramentas e ambiente

### 1. Git e GitHub
- **O quê:** o Git guarda o histórico do código (cada *commit* é uma "fotografia" com mensagem). O GitHub é um site que guarda uma cópia do repositório online.
- **Onde está:** pasta `.git`; histórico com `git log --oneline`; ficheiro `.gitignore` (lista do que o Git ignora: `includes/config.php`, `*.db`, `.superpowers/`, `tests/ficheiros/`...).
- **Como funciona:** `git add` escolhe as alterações, `git commit -m "mensagem"` grava-as, `git rm` apaga um ficheiro e regista isso. Os commits são em português, no imperativo (ex.: `Criar gestão de peças e fotografias no painel`). O trabalho do redesign foi feito no branch `redesign`; o `main` tem o site antigo.
- **Porquê esta escolha:** permite voltar atrás se algo estragar, mostra a evolução do trabalho e é a forma de entrega ao professor (ele clona o repositório).
- **Para que serve no projeto:** guardar versões, provar o percurso e entregar o projeto.
- **Como explicar ao professor:** "Uso Git para guardar versões. Cada commit descreve uma alteração, por isso consigo mostrar como o site evoluiu. O professor recebe o projeto clonando o repositório do GitHub."
- **Perguntas possíveis:**
  - *O que é um commit?* Um registo de alterações com mensagem, autor e data.
  - *Como vês as diferenças?* `git diff` (antes do commit) ou `git show` / `git log`.
  - *O que é um branch?* Uma linha de trabalho paralela; o `redesign` não mexe no `main` até estar pronto.

### 2. XAMPP, Apache e a junção de pastas (`mklink /J`)
- **Nota:** o professor passou a pedir o **Laragon**; ver entrada 78. O que se explica aqui (Apache, junção) continua a valer.
- **O quê:** o XAMPP é um pacote para Windows com **Apache** (servidor web), **MariaDB/MySQL** (base de dados) e **PHP**. `mklink /J` cria uma "junção": uma pasta que é um atalho para outra.
- **Onde está:** fora do código. No computador do aluno, `C:\xampp\htdocs\karlek` é uma junção que aponta para a pasta do projeto. Para outras pessoas, o README manda clonar diretamente para `C:\xampp\htdocs\karlek`.
- **Como funciona:** o Apache só serve ficheiros que estão em `htdocs`. A junção faz `http://localhost/karlek/` mostrar a pasta do projeto sem copiar ficheiros; alterações aparecem logo. O painel do XAMPP tem os botões *Start* do Apache e do MySQL.
- **Porquê esta escolha:** o Apache + MySQL do XAMPP imitam um alojamento web real, e o projeto continua na pasta do Git.
- **Para que serve no projeto:** testar o site no browser com a base de dados MySQL e mostrá-lo ao vivo na aula.
- **Como explicar ao professor:** "Uso o XAMPP como servidor local. O Apache corre o PHP e o MySQL guarda os dados; uma junção faz o Apache ver a pasta do meu projeto."
- **Perguntas possíveis:**
  - *Junção ou cópia?* A junção é a mesma pasta (não duplica nada).
  - *Porque é que abrir o `.php` com duplo clique não funciona?* Porque o PHP tem de ser executado por um servidor; o browser sozinho mostraria o código.

### 3. PHP 8 e `php -l`
- **O quê:** PHP é uma linguagem que corre **no servidor** e gera HTML antes de o enviar ao browser. Usamos a versão que vem com o XAMPP (PHP 8.x).
- **Onde está:** todos os ficheiros `.php`. No terminal, `C:\xampp\php\php.exe`.
- **Como funciona:** quando o browser pede `colecao.php?id=1`, o Apache passa o ficheiro ao PHP, que executa o código e devolve só HTML. `php -l ficheiro.php` ("lint") verifica a sintaxe sem executar; corri-o em todos os 39 ficheiros PHP no fim do projeto.
- **Porquê esta escolha:** é simples, não precisa de frameworks e é o que a disciplina pede.
- **Para que serve no projeto:** mostrar as coleções a partir da base de dados e ter o painel de administração.
- **Como explicar ao professor:** "O HTML é estático; com PHP as páginas são geradas a partir da base de dados. Uma só página `peca.php` mostra qualquer peça."
- **Perguntas possíveis:**
  - *Onde corre o PHP, no browser ou no servidor?* No servidor; o browser só recebe HTML.
  - *Para que serve `php -l`?* Apanha erros de sintaxe sem abrir a página.

### 4. Claude Code e os ficheiros-guia
- **O quê:** assistente de programação com IA, usado com autorização do professor.
- **Onde está:** `CLAUDE.md` (regras para o assistente), `DESIGN.md` (estilo visual), `OBJECTIVE.md` (objetivo e âmbito), `APRENDIZAGEM.md` (este caderno), `docs/superpowers/` (especificação e plano do redesign).
- **Como funciona:** o assistente propõe e aplica alterações; cada coisa nova fica registada neste caderno para eu a compreender e conseguir defender.
- **Porquê esta escolha:** o professor autorizou, mas exige que eu saiba explicar tudo.
- **Como explicar ao professor:** "Usei o Claude Code para acelerar, mas estudei cada alteração. Este caderno explica o quê, como e porquê de cada técnica."

### 5. Testes em PHP sem framework
- **O quê:** scripts que chamam as funções e comparam com o resultado esperado.
- **Onde está:** `tests/verificar.php` (a mini-biblioteca), `tests/teste-funcoes.php`, `tests/teste-csrf.php`, `tests/teste-sessao.php`, `tests/teste-upload.php`; imagens de teste em `tests/ficheiros/` (ignoradas pelo Git; o teste de upload cria-as se faltarem).
- **Como funciona:** `verificar(condição, descrição)` imprime `OK` ou `FALHOU` e conta as falhas; `terminar_testes()` (tipo de retorno `never`) imprime o resumo e sai com código 1 se algum falhou. Corre-se com `C:\xampp\php\php.exe tests/teste-funcoes.php`.
- **Porquê esta escolha:** sem Composer/PHPUnit (regra de simplicidade) e fácil de explicar. Primeiro escreve-se o teste (falha), depois a função (passa).
- **Para que serve no projeto:** garantir que as funções base (escape, URLs, CSRF, sessão, upload) fazem o que devem, e que uma alteração futura não as estraga.
- **Como explicar ao professor:** "Escrevi testes simples: dou uma entrada, comparo com o resultado esperado e vejo OK ou FALHOU. Cobrem as funções, o CSRF, a sessão e o upload (incluindo ficheiros falsos)."
- **Perguntas possíveis:**
  - *Porque não PHPUnit?* Exigiria Composer; os testes simples bastam e percebem-se.
  - *O que é o código de saída?* `exit(1)` diz ao terminal que algo falhou; `exit(0)` que correu bem.

### 6. Formato WebP
- **O quê:** formato de imagem da Google, mais leve que JPG/PNG.
- **Onde está:** todas as fotos em `uploads/pecas/` (126) e `uploads/colecoes/`; o admin converte tudo o que é enviado para WebP.
- **Como funciona:** as fotos originais eram pesadas; em WebP o tamanho desce muito com qualidade quase igual (qualidade 80, largura máxima 1600 px).
- **Porquê esta escolha:** o site carrega mais depressa e todos os browsers modernos suportam o formato.
- **Como explicar ao professor:** "Converti as fotografias para WebP para reduzir o peso das páginas; as novas fotos enviadas no painel também são convertidas automaticamente."

### 78. Laragon em vez do XAMPP
- **O quê:** o Laragon é outro pacote para Windows, igual ao XAMPP na ideia: traz **Apache**, **PHP** (e MySQL, que o site já não usa) prontos a usar, com um painel para os ligar e um terminal que já conhece o `php`.
- **Onde está:** fora do código. O projeto fica em `C:\laragon\www\karlek` (no meu computador, uma junção `mklink /J` para a pasta do projeto). Só mudaram os textos do `README.md`, `CLAUDE.md` e `OBJECTIVE.md`.
- **Como funciona:** o Apache do Laragon serve a pasta `www`, tal como o XAMPP serve `htdocs`. Os testes correm com `php tests/...` no terminal do Laragon. As extensões `gd` e `pdo_sqlite` ligam-se no menu do Laragon (PHP > Extensões).
- **Porquê esta escolha:** foi o professor que pediu o Laragon. Como o site é PHP + Apache, o código não mudou por causa disto.
- **Para que serve no projeto:** correr o site no computador do professor e no meu, com o mesmo ambiente.
- **Como explicar ao professor:** "Passei do XAMPP para o Laragon. O site é igual, porque ambos dão Apache e PHP; só mudou a pasta (`www`) e o terminal, que já tem o `php`."
- **Perguntas possíveis:**
  - *Tiveste de mudar código?* Por causa do Laragon não; a mudança de código foi por causa do SQLite (entrada 79).
  - *Para que serve `www`?* É a pasta que o Apache serve, como o `htdocs` do XAMPP.

### 79. SQLite e DB Browser for SQLite — converter o site de MySQL para SQLite (antes → depois)
- **O quê:** o SQLite guarda a base de dados num **único ficheiro** (`database/karlek.db`), sem servidor. O DB Browser for SQLite é um programa gratuito para abrir esse ficheiro, ver as tabelas e correr consultas.
- **Onde está:** `database/karlek.db` (a base que o site usa), `database/karlek-sqlite.sql` (o mesmo em texto), `includes/ligacao.php`, `includes/config.php` / `config.exemplo.php` e `admin/includes/autenticacao.php`.
- **Antes → depois (o que mudou no código):**
  - `includes/ligacao.php`: `mysql:host=...;dbname=...` → `sqlite:` + caminho do ficheiro, e `PRAGMA foreign_keys = ON`.
  - `config.php`: saíram `DB_HOST`, `DB_NOME`, `DB_UTILIZADOR` e `DB_PALAVRA_PASSE`; entrou `DB_FICHEIRO`.
  - `admin/includes/autenticacao.php`: `NOW() - INTERVAL 15 MINUTE` → `datetime('now', 'localtime', '-15 minutes')` (e `INTERVAL 1 DAY` → `'-1 day'`), porque o SQLite não tem `INTERVAL`.
  - Esquema: `INT AUTO_INCREMENT PRIMARY KEY` → `INTEGER PRIMARY KEY AUTOINCREMENT`; `VARCHAR(n)` → `TEXT`; `ENUM` → `TEXT` com `CHECK`; `DATETIME DEFAULT CURRENT_TIMESTAMP` → `TEXT DEFAULT (datetime('now','localtime'))`; `ENGINE=InnoDB`, `utf8mb4` e `SET NAMES` desaparecem; `ON UPDATE CURRENT_TIMESTAMP` não existe (o campo `atualizado_em` não se atualiza sozinho, mas o código não o usa).
  - O resto do SQL (`JOIN`, `GROUP BY`, `HAVING`, `LIMIT/OFFSET`, `COALESCE`, subconsultas, `lastInsertId`, transações) funcionou igual, sem alterações.
- **Como funciona:** os 154 `INSERT` são iguais aos do MySQL. A base abre-se no DB Browser em *Ficheiro > Abrir base de dados* (`karlek.db`). O ficheiro vai no Git (tirei `*.db` do `.gitignore`), por isso o professor clona e o site já funciona. A pasta `database` está protegida por `database/.htaccess` (`Require all denied`).
- **Porquê esta escolha:** o professor pediu SQLite. Como o acesso é por PDO e o SQL é quase todo padrão, a conversão foi pequena. Alternativa seria reescrever tudo sem PDO; não compensava.
- **Como verifiquei:** corri o site com o servidor do PHP e testei as páginas públicas (incluindo 404), o login (certo, errado e bloqueio à 6.ª tentativa), o painel, criar/editar peças e coleções, tornar capa, apagar foto (a capa passa para outra) e apagar peça/coleção (cascata). Os 4 testes automáticos passam e `php -l` não dá erros. Contagens: 1 coleção, 26 peças, 126 fotos, 1 administrador; `PRAGMA foreign_key_check` e `integrity_check` sem problemas.
- **Para que serve no projeto:** é a base de dados do site e pode ser mostrada ao professor no DB Browser.
- **Como explicar ao professor:** "O site usa SQLite: a base é o ficheiro `karlek.db`, que abro no DB Browser. Converti de MySQL mudando a ligação PDO, o esquema (`ENUM` passou a `CHECK`) e as consultas de data; liguei as chaves estrangeiras com `PRAGMA foreign_keys = ON`."
- **Perguntas possíveis:**
  - *Porque é que o SQLite precisa de `PRAGMA foreign_keys`?* Vem desligado por omissão; sem ele o `ON DELETE CASCADE` não apaga as fotos.
  - *Se eu mudar o `.db` no DB Browser, o site muda?* Sim, é o mesmo ficheiro (convém fechar o DB Browser antes de usar o site, para não bloquear).
  - *Limitações do SQLite?* Um só escritor de cada vez e sem utilizadores/permissões; para um site com um administrador chega.
  - *O que é `localtime`?* Diz ao SQLite para usar a hora do computador em vez de UTC, como o MySQL fazia.

---

# Parte 2 — Base de dados

### 7. SQLite → MySQL → SQLite — a história da base de dados (antes → depois)
- **O quê:** SQLite é uma base de dados num **único ficheiro**, sem servidor; MySQL é um **servidor** de base de dados.
- **Antes:** a primeira versão PHP usava SQLite (`karlek.db` com as tabelas `vestidos` e `imagens_vestido`, ligação `new PDO('sqlite:...')`).
- **Depois (redesign):** passou a MySQL (`database/esquema.sql` e `karlek.sql`), com `ENUM`, InnoDB e `utf8mb4`.
- **Agora (2026-12-07):** o professor pediu SQLite nesta disciplina, por isso o site voltou a SQLite: a base é `database/karlek.db` e a ligação está em `includes/ligacao.php` (ver entrada 79). Os ficheiros MySQL ficaram na pasta só como histórico.
- **Porquê esta escolha:** é o que o professor pede e simplifica a entrega: a base é um ficheiro que vai no Git, o professor clona e o site já funciona, sem servidor MySQL nem importação. O DB Browser for SQLite abre o ficheiro.
- **Para que serve no projeto:** guardar coleções, peças, fotos, administradores, atividade e tentativas de login.
- **Como explicar ao professor:** "O site já esteve em SQLite, passou a MySQL e agora voltou a SQLite, como foi pedido. Mudei a ligação PDO e duas consultas de datas; o resto do SQL funcionou igual."
- **Perguntas possíveis:** *Diferença entre SQLite e MySQL?* SQLite é um ficheiro local sem servidor nem utilizadores; MySQL é um servidor separado, com utilizadores e permissões, e aguenta melhor muitos acessos ao mesmo tempo.

### 8. Estrutura da base de dados (tabelas, chave primária e estrangeira)
- **O quê:** 6 tabelas: `administradores`, `colecoes`, `pecas`, `fotos`, `atividade`, `tentativas_login`. Uma **chave primária** (`id` com `AUTO_INCREMENT`) identifica cada linha; uma **chave estrangeira** liga uma coluna ao `id` de outra tabela.
- **Onde está:** `database/esquema.sql`.
- **Como funciona:** relação **um-para-muitos**: uma coleção tem várias peças (`pecas.colecao_id` → `colecoes.id`) e uma peça tem várias fotos (`fotos.peca_id` → `pecas.id`). Cada foto é uma linha com o nome do ficheiro, a `ordem` e a marca `e_capa`.
- **Porquê esta escolha:** pôr todas as fotos numa só coluna seria má prática (não normalizado). Assim cada foto é uma linha e pode-se ordenar, escolher a capa e apagar uma a uma.
- **Para que serve no projeto:** organizar o conteúdo e impedir dados incoerentes.
- **Como explicar ao professor:** "Cada tabela tem uma responsabilidade e as relações são feitas por chaves estrangeiras."
- **Perguntas possíveis:** *O que é uma chave primária?* Identificador único de cada linha. *E estrangeira?* Coluna que referencia a chave primária de outra tabela.

### 9. InnoDB e `ON DELETE CASCADE`
- **Nota (SQLite):** o SQLite não tem InnoDB, mas também apaga em cascata, **desde que** se execute `PRAGMA foreign_keys = ON` em cada ligação (vem desligado). `includes/ligacao.php` faz isso. Testado: apagar a coleção deixou 0 peças e 0 fotos.
- **O quê:** InnoDB é o motor de armazenamento do MySQL que suporta transações e chaves estrangeiras. `ON DELETE CASCADE` apaga os "filhos" quando o "pai" é apagado.
- **Onde está:** `ENGINE=InnoDB` em todas as tabelas de `database/esquema.sql`; `pecas.colecao_id` e `fotos.peca_id` têm `ON DELETE CASCADE`.
- **Como funciona:** `DELETE FROM colecoes WHERE id = 1` apaga as peças da coleção e, em cadeia, as fotos (testado numa cópia: as fotos passaram de 126 para 0). O motor antigo MyISAM ignora chaves estrangeiras.
- **Porquê esta escolha:** evita registos órfãos sem escrever código PHP extra. **Atenção:** a BD só apaga as *linhas*; os ficheiros em `uploads/` apaga-os o PHP (ver "Apagar só por POST").
- **Para que serve no projeto:** apagar uma coleção limpa tudo o que lhe pertence.
- **Como explicar ao professor:** "A base de dados garante a consistência: apagar a coleção apaga as peças e as fotos. Os ficheiros no disco apago-os eu no PHP."
- **Perguntas possíveis:** *Alternativa?* `RESTRICT` recusa apagar enquanto houver filhos. *E com MyISAM?* As chaves estrangeiras seriam ignoradas.

### 10. `utf8mb4` e `SET NAMES`
- **Nota (SQLite):** o SQLite guarda sempre texto em UTF-8, por isso `utf8mb4` e `SET NAMES` já não são precisos; ficam só nos ficheiros MySQL antigos.
- **O quê:** `utf8mb4` é o UTF-8 completo (4 bytes por carácter); `utf8mb4_unicode_ci` é a regra de comparação (`ci` = sem distinguir maiúsculas).
- **Onde está:** `DEFAULT CHARSET` em `database/esquema.sql`; `charset=utf8mb4` em `includes/ligacao.php`; `SET NAMES utf8mb4;` na primeira linha de `esquema.sql` e `karlek.sql`.
- **Como funciona:** a base, a ligação e o ficheiro SQL têm de usar a mesma codificação, senão "Coleção" aparece "ColeÃ§Ã£o". `SET NAMES` fixa a codificação dentro do próprio ficheiro, seja qual for o programa que o importa.
- **Porquê esta escolha:** o texto é em português com acentos (e "Kärlek" tem um ä). O `utf8` do MySQL só tem 3 bytes por carácter; `utf8mb4` cobre tudo.
- **Como explicar ao professor:** "Usei utf8mb4 em todo o lado e o SQL tem `SET NAMES` na primeira linha para os acentos não se estragarem na importação."

### 11. `ENUM`
- **Nota (SQLite):** o SQLite não tem `ENUM`. O mesmo efeito consegue-se com `estado TEXT NOT NULL DEFAULT 'rascunho' CHECK (estado IN ('rascunho','publicada'))`: qualquer outro valor é recusado.
- **O quê:** tipo de coluna que só aceita valores de uma lista.
- **Onde está:** `colecoes.estado ENUM('rascunho','publicada') NOT NULL DEFAULT 'rascunho'`.
- **Como funciona:** qualquer outro valor é recusado pela base de dados; se não indicarmos nada fica `'rascunho'`.
- **Porquê esta escolha:** o estado só tem dois valores possíveis. Desvantagem: mudar a lista exige alterar a tabela.
- **Para que serve no projeto:** o site público só mostra coleções `publicada`; a dona prepara outras em rascunho.
- **Como explicar ao professor:** "O ENUM impede estados inválidos na própria base de dados."

### 12. Índices e `UNIQUE`
- **Nota (SQLite):** o `UNIQUE` é igual; o índice escreve-se à parte: `CREATE INDEX idx_tentativas_ip_data ON tentativas_login (ip, criado_em);` (em MySQL ia dentro do `CREATE TABLE`).
- **O quê:** um índice acelera pesquisas (como o índice remissivo de um livro); `UNIQUE` também impede valores repetidos.
- **Onde está:** `administradores.email UNIQUE`; `INDEX (ip, criado_em)` em `tentativas_login`.
- **Como funciona:** a base procura num índice ordenado em vez de percorrer a tabela toda.
- **Porquê esta escolha:** o email de login não pode repetir; contar tentativas por IP e hora tem de ser rápido. Não se indexa tudo porque cada índice torna as escritas mais lentas.
- **Como explicar ao professor:** "O UNIQUE garante um administrador por email e o índice acelera a contagem de tentativas falhadas."

### 13. PDO com SQLite
- **O quê:** PDO (PHP Data Objects) é a forma padrão do PHP falar com bases de dados.
- **Onde está:** `includes/ligacao.php`, que cria a variável `$pdo` usada por todas as páginas; o caminho do ficheiro vem de `DB_FICHEIRO` em `includes/config.php`.
- **Como funciona:** `new PDO('sqlite:' . DB_FICHEIRO)`; não há servidor, utilizador nem palavra-passe. Antes disso `is_file()` confirma que o ficheiro existe (senão o PDO criava uma base vazia sem avisar). Depois `PRAGMA foreign_keys = ON` liga as chaves estrangeiras. `ERRMODE_EXCEPTION` faz os erros de SQL lançarem exceções; `FETCH_ASSOC` devolve as linhas como `['nome' => ...]`. Num `try/catch`, se a ligação falhar mostra-se uma mensagem genérica (código 500); o detalhe só aparece com `MODO_DEBUG`, e mesmo assim escapado.
- **Porquê esta escolha:** PDO funciona igual com várias bases de dados e suporta consultas preparadas; foi por isso que a passagem de MySQL para SQLite só mudou esta ligação. A mensagem genérica não revela o caminho do ficheiro.
- **Como explicar ao professor:** "Ligo ao SQLite com PDO. Os erros são exceções e o visitante só vê uma mensagem genérica."
- **Perguntas possíveis:** *Porquê esconder o erro?* Pode mostrar o caminho do ficheiro ou partes do SQL. *E se dois utilizadores gravarem ao mesmo tempo?* O SQLite deixa um de cada vez escrever (o outro espera), o que chega para um site com um só administrador.

### 14. `try/catch` e exceções
- **O quê:** o código dentro de `try` corre; se lançar uma exceção (`PDOException`, `RuntimeException`...), salta para o `catch` em vez de rebentar a página.
- **Onde está:** `includes/ligacao.php` (ligação), `admin/peca-editar.php` e `admin/foto-acao.php` (transações), `guardar_imagem_webp()` em `admin/includes/upload.php` (lança `RuntimeException`/`InvalidArgumentException`).
- **Para que serve no projeto:** mostrar uma mensagem em português ao utilizador e, nas transações, desfazer o que ficou a meio.
- **Como explicar ao professor:** "Se algo falha, apanho o erro, desfaço o que já tinha feito e mostro uma mensagem clara."

### 15. `JOIN`, `LEFT JOIN`, `GROUP BY` e `HAVING`
- **O quê:** `JOIN` junta linhas de duas tabelas por uma coluna em comum; `LEFT JOIN` mantém também as linhas sem correspondência; `GROUP BY` agrupa; `COUNT(*)` conta; `HAVING` filtra os grupos.
- **Onde está:** `peca.php` (`pecas p JOIN colecoes c ON c.id = p.colecao_id`); `admin/dashboard.php` e `admin/colecoes.php` (`LEFT JOIN` + `COUNT`).
- **Como funciona:** com o `JOIN` numa só consulta temos o nome da peça e o estado da coleção, e filtramos `c.estado = 'publicada'` (peça de coleção em rascunho dá 404 sem código extra). Com `LEFT JOIN pecas` as coleções sem peças aparecem com contagem 0 (um `JOIN` normal escondia-as). `HAVING COUNT(f.id) <= 1` filtra grupos já contados; o `WHERE` filtra linhas *antes* de agrupar. `p` e `c` são apelidos curtos; `AS colecao_nome` renomeia colunas para não colidirem.
- **Porquê esta escolha:** é a base de dados que faz as contas, em vez de trazer tudo para o PHP.
- **Para que serve no projeto:** contadores do dashboard, "peças por coleção" e a lista "a precisar de atenção".
- **Como explicar ao professor:** "Uso `LEFT JOIN` com `GROUP BY` para contar peças por coleção, incluindo as vazias."
- **Perguntas possíveis:** *Diferença entre WHERE e HAVING?* `WHERE` filtra linhas antes de agrupar; `HAVING` filtra grupos depois.

### 16. `ORDER BY`, `LIMIT`, `OFFSET` e subconsultas (o problema N+1)
- **O quê:** `ORDER BY a DESC, b ASC` ordena por `a` e desempata por `b`; `LIMIT 1 OFFSET 1` salta uma linha e devolve a seguinte; uma subconsulta é um `SELECT` dentro de outro.
- **Onde está:** `colecao.php` e `index.php` (fotos por `e_capa DESC, ordem ASC, id ASC`; peças por `ordem ASC, id ASC`).
- **Como funciona:** a foto de capa (`e_capa = 1`) vem primeiro. `LIMIT 1` dá a capa e `LIMIT 1 OFFSET 1` dá a 2.ª foto (a que aparece ao passar o rato). Cada uma é uma subconsulta no `SELECT`, por isso a lista de peças vem toda numa só consulta, em vez de uma consulta extra por peça (o problema "N+1"). O `id ASC` no fim garante uma ordem sempre igual.
- **Para que serve no projeto:** a grelha mostra a capa e a 2.ª foto de cada peça.
- **Como explicar ao professor:** "Em vez de perguntar à base de dados peça a peça, uma subconsulta traz a capa e a segunda foto de todas as peças de uma vez."
- **Perguntas possíveis:** *O que é N+1?* Fazer 1 consulta para a lista e mais N, uma por item.

### 17. Transações (`beginTransaction` / `commit` / `rollBack`)
- **O quê:** agrupar vários comandos SQL de forma que ou todos são gravados, ou nenhum.
- **Onde está:** `admin/peca-editar.php` (inserir peça + fotos) e `admin/foto-acao.php` ("tornar capa"; apagar uma foto e promover outra a capa).
- **Como funciona:** `$pdo->beginTransaction()` inicia; os `INSERT`/`UPDATE` ficam pendentes; `$pdo->commit()` confirma tudo. Se der erro, o `catch (Throwable)` faz `rollBack()` (só se `$pdo->inTransaction()`) e a BD fica como estava. Em `peca-editar.php`, se algo falhar apagam-se os ficheiros **novos** que já estavam no disco, para não ficarem órfãos; esse ficheiro não apaga nenhum ficheiro antigo. Em `foto-acao.php`, ao apagar uma foto, o ficheiro só é apagado do disco **depois** de a BD estar gravada. Em `colecao-editar.php` não há transação (é um só `UPDATE`): a capa antiga só é apagada depois de o `UPDATE` ter corrido bem, e a nova é apagada se ele falhar.
- **Porquê esta escolha:** "tornar capa" são dois `UPDATE` (tudo a 0 e a escolhida a 1). Sem transação, uma falha a meio deixava a peça sem capa.
- **Como explicar ao professor:** "Uma transação é um pacote: ou entra tudo ou não entra nada. Uso-a sempre que a mudança precisa de mais de um comando."
- **Perguntas possíveis:** *Porque os ficheiros se apagam só depois do commit?* Se o commit falhasse, a BD ainda apontaria para um ficheiro que já não existia.

### 18. Criar a base de dados (`karlek-sqlite.sql` e `karlek.db`)
- **O quê:** um ficheiro `.sql` com as instruções que criam as tabelas e inserem os dados; o `karlek.db` é o resultado já pronto.
- **Onde está:** `database/karlek-sqlite.sql` (estrutura + 1 coleção, 26 peças, 126 fotos + o administrador de demonstração) e `database/karlek.db` (a base que o site usa; vai no Git).
- **Como funciona:** o professor não precisa de fazer nada: o `.db` vem no projeto. Para recriar a base do zero, no DB Browser for SQLite: *Ficheiro > Importar > Base de dados a partir de ficheiro SQL*. O ficheiro tem `DROP TABLE IF EXISTS`, por isso pode correr-se outra vez. Os ficheiros `esquema.sql` e `karlek.sql` são a versão MySQL antiga.
- **Porquê esta escolha:** um ficheiro único permite montar o projeto em qualquer computador; o administrador de demonstração só tem o **hash** da palavra-passe. O `database/.htaccess` (`Require all denied`) impede o browser de descarregar o `.db`.
- **Como explicar ao professor:** "A base de dados é o ficheiro `karlek.db`; o `.sql` é a mesma coisa em texto, para a recriar quando for preciso." 

### 19. Script de migração `gerar-dados.php`
- **O quê:** script de linha de comandos que lê o SQLite antigo e gera `database/karlek.sql`, copiando também as fotos.
- **Onde está:** `database/ferramentas/gerar-dados.php` (**histórico**: só correu uma vez para migrar os dados; precisava do SQLite antigo e da pasta antiga `Imagens/`, que já não estão no projeto).
- **Como funciona:** lê `vestidos` e `imagens_vestido`; cada foto é copiada (`copy()`) para `uploads/pecas/p{id}-{n}.webp`; os `INSERT` são escritos com texto escapado e gravados com `file_put_contents`. `PHP_SAPI !== 'cli'` impede a execução no browser. O script contém no código a palavra-passe da conta de **demonstração** (só porque gerou essa conta) e grava no SQL apenas o `password_hash`. Palavras-passe reais nunca ficam no código (ver entrada 38).
- **Porquê esta escolha:** repetível e verificável (26 peças, 126 fotos) em vez de copiar à mão. Cada foto passa a ser um ficheiro independente.
- **Como explicar ao professor:** "Escrevi um script que lê a base antiga e produz o SQL novo, por isso a migração pode repetir-se."

### 20. Script `criar-admin.php` (`$argv` e `PHP_SAPI`)
- **O quê:** cria ou atualiza um administrador pela linha de comandos.
- **Onde está:** `database/criar-admin.php`.
- **Como funciona:** `php criar-admin.php email palavra-passe`; `$argv` é a lista de argumentos passados ao script; `PHP_SAPI` diz se corre na consola (`cli`) ou no servidor web; faz `INSERT` ou `UPDATE` com `prepare/execute` e guarda só o `password_hash`.
- **Porquê esta escolha:** a palavra-passe nunca fica escrita em ficheiros do site nem passa pelo browser, e o script recusa correr fora da consola.
- **Para que serve no projeto:** definir outro administrador ou repor uma palavra-passe esquecida.
- **Como explicar ao professor:** "Só funciona na consola, por isso ninguém o pode usar a partir da internet."

---

# Parte 3 — PHP e organização do código

### 21. Como o PHP gera HTML (`<?php ?>`, `<?= ?>`, `foreach`, `if:`/`endif`)
- **Onde está:** todas as páginas, por exemplo `colecoes.php`, `colecao.php`, `peca.php`.
- **Como funciona:** o código entre `<?php ... ?>` corre no servidor. `<?= $x ?>` é atalho de `<?php echo $x; ?>`. A sintaxe alternativa `<?php foreach ($pecas as $peca): ?> ... <?php endforeach; ?>` (e `if: ... endif;`) repete ou condiciona blocos de HTML, e lê-se melhor do que chavetas no meio do HTML.
- **Para que serve no projeto:** a lista de peças é gerada a partir da BD; adicionar uma peça no painel faz com que apareça no site sem escrever HTML.
- **Como explicar ao professor:** "O PHP corre no servidor e repete o HTML para cada linha da base de dados."

### 22. `require`, `require_once`, `include` e `__DIR__`
- **O quê:** instruções que carregam outro ficheiro PHP para dentro do atual. `__DIR__` é a pasta do ficheiro atual.
- **Onde está:** `includes/ligacao.php` (`require_once __DIR__ . '/config.php'`); todas as páginas carregam `includes/topo.php` e `includes/rodape.php`; o admin carrega `admin/includes/so-admin.php`.
- **Como funciona:** `include` só dá aviso se o ficheiro faltar; `require` pára com erro fatal; `require_once` carrega no máximo uma vez. `__DIR__` faz o caminho funcionar seja de onde for que o script é chamado. `upload.php` tem de ser sempre incluído com `require_once`: com `require`, uma segunda inclusão dá "Cannot redeclare function" (as funções são declaradas ao compilar).
- **Porquê esta escolha:** escrever a ligação, as funções, o topo e o rodapé uma só vez e reutilizá-los. `require` para o que é indispensável (sem topo a página não faz sentido).
- **Como explicar ao professor:** "Em vez de copiar o mesmo código em cada página, ponho-o num ficheiro e carrego-o com `require_once`. Se faltar, o site pára logo."
- **Perguntas possíveis:** *Diferença entre include e require?* `require` pára o script se o ficheiro não existir. *Para que serve o `_once`?* Evita carregar o mesmo ficheiro duas vezes.

### 23. Topo e rodapé partilhados e variáveis definidas antes do `require`
- **O quê:** um ficheiro incluído partilha as variáveis da página que o incluiu; assim a página "passa" dados ao topo.
- **Onde está:** início de `sobre.php`, `contactos.php`, etc. (`$titulo_pagina`, `$descricao_pagina`, `$pagina_ativa`) e `includes/topo.php`; no admin, `$titulo_pagina` e `$menu_ativo` em `admin/includes/topo-admin.php`.
- **Como funciona:** `topo.php` abre `<html>`, `<head>`, `<header>` e `<main>`; `rodape.php` fecha-os. O topo usa `$titulo_pagina` no `<title>` e `$pagina_ativa` para pôr a classe `ativo` na ligação do menu. `$pagina_ativa = $pagina_ativa ?? '';` dá um valor por defeito quando a variável não existe (necessário para a `404.php` incluída por `mostrar_404()`).
- **Porquê esta escolha:** é a forma mais simples de personalizar o layout sem frameworks. Mudar o menu num só ficheiro muda-o em todas as páginas.
- **Como explicar ao professor:** "A página define `$titulo_pagina` antes de incluir o topo, e o topo usa essa variável no título do separador."
- **Perguntas possíveis:** *O que faz `??`?* Usa o valor da esquerda se existir e não for `null`; senão, o da direita.

### 24. Constantes (`define`, `const`) e `config.exemplo.php`
- **O quê:** valores com nome que não mudam durante a execução, usados sem `$`.
- **Onde está:** `includes/config.exemplo.php` (`DB_HOST`, `DB_NOME`, `DB_UTILIZADOR`, `DB_PALAVRA_PASSE`, `EMAIL_CONTACTO`, `INSTAGRAM_URL`, `MODO_DEBUG`); `const` em `admin/includes/upload.php` e `autenticacao.php` (`TAMANHO_MAXIMO`, `MAX_TENTATIVAS_LOGIN`...).
- **Como funciona:** `define('DB_FICHEIRO', __DIR__ . '/../database/karlek.db');` e depois usa-se `DB_FICHEIRO` em qualquer função. O `config.php` real está no `.gitignore` (não vai para o Git); quem clona copia `config.exemplo.php` para `config.php`. O exemplo já tem o caminho do ficheiro SQLite.
- **Porquê esta escolha:** a configuração fica num sítio só, não muda por engano e os segredos não ficam no histórico do Git (regra 7 do `CLAUDE.md`).
- **Como explicar ao professor:** "As definições ficam em constantes num ficheiro de configuração que o Git ignora; o repositório só tem um exemplo."
- **Perguntas possíveis:** *Constante ou variável?* Constante não muda e é global; variável pode mudar.

### 25. Funções auxiliares: `e()`, `url()`, `foto_url()`, `id_da_query()`, `redirecionar()`
- **O quê:** pequenas funções reutilizáveis.
- **Onde está:** `includes/funcoes.php` (testadas em `tests/teste-funcoes.php`).
- **Como funciona:** `e()` escapa texto para HTML. `url('assets/css/site.css')` calcula o caminho a partir de `$_SERVER['SCRIPT_NAME']` (retirando `/admin`), por isso os links funcionam em `/karlek/`, em `/karlek/admin/` ou noutra pasta; troca `\` por `/` porque no Windows `dirname()` pode devolver `\`. `foto_url()` devolve a imagem por defeito (`sem-foto.svg`) se não houver foto. `id_da_query()` lê `?id=` e só aceita inteiros positivos. `redirecionar()` faz o `header('Location')` + `exit`.
- **Porquê esta escolha:** evita repetir código e erros de segurança em cada página.
- **Como explicar ao professor:** "Todo o texto que vem da base de dados passa por `e()`; os links passam por `url()` para não dependerem da pasta onde o site está."

### 26. Tipos em PHP: `?string`, tipos de retorno e `never`
- **O quê:** o PHP deixa declarar o tipo dos parâmetros e do valor devolvido. `?string` significa "texto **ou** `null`" (tipo *nullable*). `: void` = não devolve nada. `: never` = a função **nunca regressa** (termina sempre o script com `exit` ou lança um erro).
- **Onde está:** `e(?string $texto): string` e `foto_url(?string $ficheiro, ...)` em `includes/funcoes.php`; `id_da_query(): ?int`; `redirecionar(): never` e `mostrar_404(): never` em `funcoes.php`; `terminar_testes(): never` em `tests/verificar.php`; `verificar_credenciais(...): ?int` em `admin/includes/autenticacao.php`.
- **Como funciona:** `e(?string $texto)` aceita `null` (uma descrição vazia na BD vem como `null`) e `$texto ?? ''` evita avisos. `redirecionar()` acaba sempre em `exit`, por isso o tipo é `never`: quem lê o código percebe que a seguir à chamada nada mais corre. `verificar_credenciais()` devolve o `id` (`int`) ou `null`.
- **Porquê esta escolha:** os tipos documentam o código e o PHP avisa quando se usa a função mal.
- **Como explicar ao professor:** "O ponto de interrogação diz que pode vir `null`. O `never` diz que a função nunca devolve, porque acaba o script."
- **Perguntas possíveis:** *Qual a diferença entre `void` e `never`?* `void` devolve (sem valor) e o código continua; `never` nunca devolve.

### 27. `str_ends_with`, `substr` e outras funções de texto
- **O quê:** funções do PHP para trabalhar com texto.
- **Onde está:** `url()` em `includes/funcoes.php`: `str_ends_with($base, '/admin')` e `substr($base, 0, -strlen('/admin'))`; `rtrim`/`ltrim` limpam as barras; `trim()` tira espaços do início e do fim dos campos dos formulários; `mb_strlen` e `mb_substr` contam/cortam **caracteres**; `implode`, `str_replace`, `rawurlencode`, `nl2br` em várias páginas.
- **Como funciona:** `str_ends_with(texto, fim)` devolve `true` se o texto acaba em `fim` (PHP 8). Em `url()`, estando em `/karlek/admin`, retiramos o `/admin` para chegar à raiz do site. `mb_strlen("ç")` dá 1, `strlen("ç")` dá 2, porque em UTF-8 o "ç" ocupa 2 bytes; por isso a validação "nome até 120 caracteres" usa `mb_strlen`.
- **Porquê esta escolha:** funções prontas são mais simples e mais seguras do que escrever o código à mão.
- **Como explicar ao professor:** "Uso `mb_strlen` e não `strlen` porque o texto é em UTF-8 e quero contar letras, não bytes."

### 28. `filter_input`, `filter_var` e `(int)`
- **O quê:** validar e converter dados que vêm do utilizador.
- **Onde está:** `id_da_query()` (`filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`); `filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT)` em `colecao-apagar.php`, `peca-apagar.php`, `foto-acao.php`, `peca-editar.php`; `(int)` ao imprimir ids.
- **Como funciona:** `?id=5` passa; `?id=abc`, `?id=1.5` ou `?id=` falham e devolvem `false`/`null`; a página responde 404. `(int) $x` força o valor a número antes de o pôr num link.
- **Porquê esta escolha:** validar o input é a primeira linha de defesa.
- **Como explicar ao professor:** "Nunca confio no que vem do URL ou do formulário: valido sempre no servidor."

### 29. Formulário POST e validação no servidor
- **O quê:** `<form method="post">` envia os dados no corpo do pedido (em `$_POST`), não no URL. A **validação no servidor** confirma tudo no PHP, mesmo que o HTML já tenha `required`.
- **Onde está:** `admin/entrar.php`, `colecao-editar.php`, `peca-editar.php`, `palavra-passe.php`; `$_SERVER['REQUEST_METHOD'] === 'POST'` decide se o pedido é um envio.
- **Como funciona:** com GET, a palavra-passe apareceria no URL e no histórico. `required` e `type="email"` ajudam o utilizador, mas um pedido feito à mão ignora-os. Em caso de erro o formulário mostra-se de novo com o que o utilizador escreveu (`e()` em cada `value`) e uma mensagem. Exemplos de regras: nome obrigatório e até 120 caracteres; estação até 80; ordem inteira.
- **Porquê esta escolha:** o servidor é a única parte em que podemos confiar.
- **Como explicar ao professor:** "O browser ajuda o utilizador, mas quem valida de verdade é o PHP."

### 30. Redirecionar (`header('Location')` + `exit`) e Post/Redirect/Get
- **O quê:** `header('Location: ...')` manda o browser para outra página; o `exit` garante que o resto do script não continua. **Post/Redirect/Get**: depois de um POST com sucesso, redireciona-se para uma página GET.
- **Onde está:** `redirecionar()` em `includes/funcoes.php`; fim do tratamento do POST em `colecao-editar.php`, `colecao-apagar.php`, `palavra-passe.php`.
- **Como funciona:** gravar → `definir_flash(...)` → `redirecionar(...)`. Se o utilizador atualizar a página (F5), repete só o GET, não o formulário.
- **Porquê esta escolha:** sem isto, F5 reenviava o formulário e criava a coleção duas vezes.
- **Como explicar ao professor:** "Depois de gravar, redireciono. Assim o F5 não repete a gravação."

### 31. Mensagens flash
- **O quê:** mensagem de uma só utilização guardada na sessão.
- **Onde está:** `definir_flash()` / `obter_flash()` em `includes/funcoes.php`; mostradas em `admin/includes/topo-admin.php`.
- **Como funciona:** depois de gravar guarda-se "Coleção guardada." em `$_SESSION['flash']`; na página seguinte lê-se e apaga-se (`unset`).
- **Porquê esta escolha:** a mensagem sobrevive ao redirecionamento e não vai no URL (onde podia ser falsificada).
- **Como explicar ao professor:** "A mensagem vive na sessão só até ser mostrada uma vez."

### 32. Página 404 e `http_response_code(404)`
- **O quê:** o código HTTP 404 diz que o endereço não existe; a página 404 mostra isso de forma amigável.
- **Onde está:** `404.php` e `mostrar_404()` em `includes/funcoes.php`; usado em `colecao.php`, `peca.php`.
- **Como funciona:** `id_da_query()` devolve `null` para `abc` ou `0`; a consulta devolve `false` para um id inexistente **ou de uma coleção em rascunho**. Nos dois casos `mostrar_404()` envia o código 404 e a página de erro com o mesmo topo e rodapé do site, e termina com `exit`.
- **Porquê esta escolha:** responder 404 (e não 200 com página vazia) é o correto para os motores de busca e não revela que um rascunho existe. Filtrar por estado em *todas* as consultas, e não só na lista, impede que alguém abra uma peça pelo link direto.
- **Como explicar ao professor:** "Todas as páginas públicas filtram por estado publicada; se não houver resultado, devolvo 404 com o mesmo aspeto do site."
- **Perguntas possíveis:** *Porque não só uma mensagem?* Porque o código de estado também é lido por browsers e motores de pesquisa.

### 33. `nl2br(e(...))`, `rawurlencode` e `mailto:`
- **O quê:** `nl2br` transforma mudanças de linha em `<br>`; `rawurlencode` codifica texto para ser usado num endereço; `mailto:` abre o programa de email.
- **Onde está:** descrições em `peca.php` e `colecao.php`; botão "Pedir informações" em `peca.php`.
- **Como funciona:** primeiro `e()` escapa o texto (segurança), depois `nl2br` acrescenta os `<br>`; a ordem importa, ao contrário o `<br>` seria escapado. `mailto:email?subject=` + `rawurlencode("Informações sobre $nome")` converte espaços e acentos (`%20`, `%C3%A7`). Sem email configurado (`EMAIL_CONTACTO` vazio) o botão leva ao Instagram, com `target="_blank" rel="noopener noreferrer"`.
- **Como explicar ao professor:** "Respeito os parágrafos escritos no painel sem permitir HTML, e o assunto do email já vem preenchido."

### 34. Pequenas funções e construções PHP usadas no código
- **O quê:** várias ferramentas de PHP 8 usadas em sítios concretos.
- **Onde está / como funciona:**
  - `match` em `aplicar_orientacao_exif()` (`admin/includes/upload.php`): como um `switch` que devolve um valor (`3 => 180, 6 => -90, 8 => 90, default => 0`), e também escolhe a função `imagecreatefrom...` conforme o tipo.
  - `array_column($colecoes, 'id')` e `array_map('intval', ...)` em `peca-editar.php` e `peca.php`: tiram só os ids e convertem-nos em números; `in_array($x, $lista, true)` confirma que um valor está na lista (o `true` compara também o tipo).
  - `[$ordem, $tem_capa] = array_map('intval', $linha)` e `foreach ($itens as $chave => [$texto, $destino])`: **desestruturação** de arrays.
  - `array_search()` em `peca.php`: encontra a posição da peça na lista (para os botões "anterior/seguinte").
  - `strtotime` + `floor` em `tempo_desde()` (`admin/dashboard.php`): converte a data da BD em "hoje / há 1 dia / há N dias".
  - `?:` (`$valor ?: null`) e `??` (valor por defeito se for `null`).
  - `time()`, `date()`, `ini_get('post_max_size')`, `function_exists()`, `is_file`, `is_dir`, `mkdir`, `unlink`, `copy`.
- **Como explicar ao professor:** "São funções normais de PHP 8; cada uma resolve um problema pequeno (converter, procurar, validar) e aparece num sítio concreto do código."

---

# Parte 4 — Segurança
- **Mais construções (onde e porquê):**
  - `COALESCE(MAX(ordem), 0)` em `peca-editar.php`: `MAX` devolve `NULL` quando ainda não há linhas; `COALESCE` troca o `NULL` por 0, para a nova foto/peça ficar com `ordem = máximo + 1` mesmo à primeira.
  - `MAX(CASE WHEN f.e_capa = 1 THEN f.ficheiro END)` em `admin/pecas.php`: truque para ir buscar, numa só consulta com `GROUP BY`, o nome do ficheiro da foto de capa (o `CASE` só dá valor às linhas da capa e o `MAX` ignora os `NULL`).
  - `catch (Throwable $excecao)` + `$pdo->inTransaction()` em `peca-editar.php`/`foto-acao.php`: `Throwable` apanha erros e exceções; só se faz `rollBack()` se a transação ainda estiver aberta (senão o `rollBack` daria outro erro).
  - `PDO::FETCH_COLUMN` (`peca.php`, `colecao-apagar.php`, `peca-apagar.php`): devolve uma lista simples com a primeira coluna (por exemplo só os nomes dos ficheiros), em vez de arrays por linha.
  - `PASSWORD_DEFAULT` (`palavra-passe.php`, `criar-admin.php`): deixa o PHP escolher o algoritmo recomendado (hoje bcrypt); o hash guarda o algoritmo, por isso `password_verify` funciona sempre.
  - `$_SERVER['REMOTE_ADDR']` (`admin/entrar.php`): o IP de quem fez o pedido, usado no limite de tentativas de login. Não se usam cabeçalhos como `X-Forwarded-For`, porque o cliente pode falsificá-los.
- **Perguntas possíveis:** *Porquê `COALESCE`?* Porque `MAX` de zero linhas é `NULL` e não 0. *Porquê `Throwable` e não `Exception`?* `Throwable` apanha também os `Error` do PHP (por exemplo erros de tipo). *Porque não confiar em `X-Forwarded-For`?* Qualquer pessoa pode escrever esse cabeçalho e fugir ao bloqueio.

### 35. Consultas preparadas — proteção contra SQL Injection
- **Onde está:** todas as páginas que usam valores de fora (42 `prepare` no código), por exemplo `peca.php`.
- **Código:**
  ```php
  $pedido = $pdo->prepare('SELECT * FROM pecas WHERE id = ?');
  $pedido->execute([$id]);
  ```
- **Como funciona:** o SQL é enviado com um `?` e o valor vai **separado**. A base de dados nunca mistura o valor com o comando. Só se usa `$pdo->query(...)` para SQL fixo, sem valores do utilizador.
- **Porquê esta escolha:** se juntássemos o valor ao texto (`"... WHERE id = " . $_GET['id']`), alguém podia escrever SQL no URL (`?id=1 OR 1=1`) — **SQL Injection**.
- **Como explicar ao professor:** "Todos os valores vindos do utilizador passam por `prepare` e `execute`; assim o input é tratado como dado e nunca como código SQL."

### 36. `htmlspecialchars` e `e()` — proteção contra XSS
- **Onde está:** `e()` em `includes/funcoes.php`; usada em todo o output (147 usos), por exemplo `<?= e($peca['nome']) ?>`.
- **Como funciona:** converte `<` em `&lt;`, `>` em `&gt;`, `"` em `&quot;`, etc. (`ENT_QUOTES`, `'UTF-8'`).
- **Porquê esta escolha:** se um nome tivesse `<script>...</script>`, sem isto o browser executava-o (**XSS — Cross-Site Scripting**). Com isto aparece só como texto.
- **Como explicar ao professor:** "Todo o texto que vem da base de dados é escapado com `e()` antes de ser escrito no HTML."

### 37. Sessões e cookies `HttpOnly` / `SameSite`
- **O quê:** o HTTP "esquece" tudo entre pedidos. A sessão guarda dados no servidor (`$_SESSION`) e dá ao browser um *cookie* com um identificador.
- **Onde está:** `iniciar_sessao_segura()` em `includes/sessao.php`; todas as páginas do admin e as mensagens flash.
- **Como funciona:** `session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/'])` tem de vir antes de `session_start()`. `HttpOnly` impede o JavaScript de ler o cookie; `SameSite=Lax` impede o browser de o enviar em formulários POST vindos de outros sites. `path => '/'` faz o cookie valer no site público e no `/admin`.
- **Porquê esta escolha:** com as opções por defeito, um script injetado (XSS) podia roubar o cookie. A configuração está numa só função para todo o site usar as mesmas opções.
- **Duração:** `ini_set('session.gc_maxlifetime', ...)` (antes de `session_start()`) diz ao servidor para guardar a sessão pelo menos `TEMPO_SESSAO_SEGUNDOS` (30 min); sem isto o PHP podia apagar a sessão mais cedo (por defeito 24 min) e o admin seria desligado antes do previsto.
- **Nota:** em HTTPS acrescentava-se `'secure' => true`, para o browser nunca enviar o cookie por HTTP; não está ativo porque o desenvolvimento local usa HTTP.
- **Como explicar ao professor:** "O cookie de sessão é HttpOnly e SameSite=Lax; os dados da sessão ficam no servidor."
- **Perguntas possíveis:** *Onde ficam os dados da sessão?* No servidor; o cookie só tem o identificador.

### 38. `password_hash` e `password_verify` — antes → depois
- **O quê:** funções do PHP para guardar e verificar palavras-passe. `password_hash` cria um **hash** (texto irreversível, com *salt* aleatório, algoritmo bcrypt); `password_verify($tentativa, $hash)` diz se coincidem.
- **Antes:** `admin/config.php` tinha a palavra-passe em texto simples no código e fazia `password_hash` a cada pedido, o que anulava a vantagem.
- **Depois:** só o **hash** está guardado, na coluna `administradores.palavra_passe_hash` (em `database/karlek.db`). `database/criar-admin.php` e `admin/palavra-passe.php` fazem o `password_hash`; `verificar_credenciais()` em `admin/includes/autenticacao.php` faz o `password_verify`.
- **Porquê esta escolha:** se a base de dados ou o código fossem roubados, as palavras-passe não ficavam expostas.
- **Como explicar ao professor:** "Nunca guardo a palavra-passe; guardo o hash e comparo com `password_verify`."

### 39. Fluxo de login, mensagem genérica e enumeração por tempo
- **O quê:** a sequência de passos que decide se alguém entra no painel.
- **Onde está:** `admin/entrar.php`, `admin/includes/autenticacao.php`, `includes/sessao.php`.
- **Como funciona:** (1) inicia-se a sessão; (2) num POST valida-se o CSRF; (3) vê-se se o IP está bloqueado; (4) só então se verificam email e palavra-passe; (5) se certo: `iniciar_login_admin()`, apagar tentativas, registar atividade e redirecionar; se errado: registar a tentativa e mostrar **a mesma mensagem** ("email ou palavra-passe incorretos") nos dois casos. Se o email não existe, o código corre `password_verify` contra um hash falso (`HASH_FALSO`) para o tempo de resposta ser parecido.
- **Porquê esta escolha:** verificar o bloqueio *antes* das credenciais impede continuar a tentar depois de bloqueado. Uma mensagem específica ("esse email não existe") ajudava o atacante a listar contas válidas.
- **Como explicar ao professor:** "O login valida o CSRF, confirma que o IP não está bloqueado, verifica a palavra-passe com `password_verify` e só depois cria a sessão."

### 40. Fixação de sessão e `session_regenerate_id(true)`
- **O quê:** ataque em que o atacante fixa o identificador de sessão da vítima antes do login. A defesa é mudar o identificador quando o login é aceite.
- **Onde está:** `iniciar_login_admin()` em `includes/sessao.php`; `terminar_sessao_admin()` faz o logout (limpa `$_SESSION`, expira o cookie, `session_destroy()`).
- **Como funciona:** `session_regenerate_id(true)` cria um identificador novo e apaga o antigo (o `true`); depois guarda `admin_id`, `ultima_atividade` e apaga o token CSRF para se gerar outro.
- **Como explicar ao professor:** "Quando o login é aceite mudo o identificador da sessão, por isso um identificador conhecido antes do login deixa de servir."

### 41. Limite de tentativas de login (força bruta)
- **O quê:** força bruta é tentar muitas palavras-passe até acertar; o limite bloqueia o login depois de demasiadas falhas.
- **Onde está:** `login_bloqueado()`, `registar_tentativa_falhada()`, `limpar_tentativas()` em `admin/includes/autenticacao.php`; tabela `tentativas_login`.
- **Como funciona:** cada falha grava IP, email (cortado a 190 caracteres com `mb_substr`) e hora. Com 5 ou mais falhas do mesmo IP nos últimos 15 minutos (`criado_em > NOW() - INTERVAL 15 MINUTE`) o login é recusado. Um login com sucesso apaga as falhas desse IP; as com mais de 1 dia são apagadas para a tabela não crescer.
- **Porquê esta escolha:** o tempo é calculado na base de dados (PHP e SQLite não têm de concordar na hora: `datetime('now', 'localtime', '-15 minutes')` em vez do `NOW() - INTERVAL 15 MINUTE` do MySQL). Guardar na BD e não na sessão impede contornar o limite apagando cookies.
- **Como explicar ao professor:** "Depois de 5 falhas do mesmo IP em 15 minutos o login fica bloqueado."
- **Perguntas possíveis:** *E se o atacante mudar de IP?* Reduz mas não elimina o risco; seria preciso limitar também por email ou usar CAPTCHA.

### 42. Porteiro `so-admin.php` e expiração por inatividade
- **O quê:** ficheiro incluído no topo de **todas** as páginas do admin (exceto `entrar.php`) que impede o acesso sem login.
- **Onde está:** `admin/includes/so-admin.php`.
- **Como funciona:** se não existir `$_SESSION['admin_id']`, `redirecionar('admin/entrar.php')`. Guarda `ultima_atividade = time()` em cada pedido; se passaram mais de `TEMPO_SESSAO_SEGUNDOS` (1800 segundos = 30 × 60, constante em `includes/sessao.php`), destrói a sessão e redireciona para `entrar.php?expirou=1`.
- **Porquê esta escolha:** um só ficheiro a proteger tudo é mais difícil de esquecer; e uma sessão esquecida num computador aberto não fica válida para sempre.
- **Como explicar ao professor:** "Sem sessão, qualquer página do painel manda para o login. Testei todas com `curl` e todas respondem com redirecionamento."

### 43. CSRF, `hash_equals`, `random_bytes` e `bin2hex`
- **O quê:** CSRF (Cross-Site Request Forgery) é um ataque em que outro site faz o browser do administrador enviar um pedido sem ele saber. A defesa é um token secreto em cada formulário.
- **Onde está:** `admin/includes/csrf.php` (`csrf_token`, `csrf_campo`, `csrf_valido`, `csrf_verificar`); testes em `tests/teste-csrf.php`.
- **Como funciona:** `random_bytes(32)` gera 32 bytes aleatórios seguros e `bin2hex` converte-os em 64 caracteres. O token fica na sessão e no campo escondido `csrf_campo()`. No POST, `csrf_verificar()` compara com `hash_equals`; se forem diferentes responde **400** e pára.
- **Porquê esta escolha:** `hash_equals` compara em tempo constante (o `===` revelaria o token pela diferença de tempo); `rand()` é previsível e não serve para segurança. O token dá uma segunda camada além do `SameSite`.
- **Como explicar ao professor:** "Cada formulário leva um token aleatório guardado na sessão. Um site externo não o conhece, por isso o pedido forjado falha com erro 400."
- **Perguntas possíveis:** *Porque não basta estar com sessão iniciada?* O browser envia o cookie automaticamente, mesmo num pedido forjado.

### 44. Terminar sessão e apagar só por POST
- **O quê:** ações que mudam dados (logout, apagar) são formulários POST com token, nunca links.
- **Onde está:** `admin/sair.php`, `admin/colecao-apagar.php`, `admin/peca-apagar.php`, `admin/foto-acao.php`.
- **Como funciona:** com GET, `colecao-apagar.php` responde 405 e `sair.php` redireciona sem fazer nada. Com POST e token válido, executam.
- **Porquê esta escolha:** um link GET podia ser seguido por um robô, uma pré-visualização ou uma imagem escondida noutro site.
- **Como explicar ao professor:** "Ações que mudam estado são POST com CSRF; terminar sessão e apagar incluídos."

---

# Parte 5 — Envio de imagens (upload)

### 45. Formulário de envio e `$_FILES` (`multipart/form-data`, `fotos[]`, `multiple`)
- **O quê:** para enviar um ficheiro, o `<form>` tem de ter `enctype="multipart/form-data"`; no PHP o ficheiro chega a `$_FILES`, não a `$_POST`.
- **Onde está:** `admin/colecao-editar.php` (`foto_capa`) e `admin/peca-editar.php` (`<input type="file" name="fotos[]" multiple>`); `normalizar_ficheiros()` em `admin/includes/upload.php`.
- **Como funciona:** sem o `enctype` o browser só envia o nome do ficheiro. Cada ficheiro tem `name`, `type`, `tmp_name` (ficheiro temporário), `error` e `size`. Com `fotos[]` o PHP organiza os dados "por propriedade" (`['name'][0]`, `['tmp_name'][0]`...); `normalizar_ficheiros()` transforma isso numa lista de ficheiros. `UPLOAD_ERR_NO_FILE` = "não escolheram nada" (ao editar, mantém a foto atual). Os ficheiros válidos são guardados e os inválidos aparecem na mensagem final com o motivo ("2 fotos guardadas; 1 recusada: falso.jpg — Tipo de ficheiro não permitido.").
- **Porquê esta escolha:** trabalhar com "um ficheiro = um array" é mais simples num `foreach`; aceitar os bons e recusar só os maus evita perder o trabalho todo por causa de um ficheiro.
- **Como explicar ao professor:** "O PHP guarda os ficheiros em `$_FILES` com os campos separados; escrevi uma função que os junta para tratar cada foto individualmente."

### 46. Tipo real do ficheiro: `finfo` e `getimagesize`
- **O quê:** `finfo` lê o início do ficheiro e descobre o tipo real (MIME); `getimagesize` devolve as dimensões ou `false` se não for uma imagem válida.
- **Onde está:** `validar_imagem()` e `guardar_imagem_webp()` em `admin/includes/upload.php`.
- **Como funciona:** `(new finfo(FILEINFO_MIME_TYPE))->file($caminho)` devolve, por exemplo, `image/jpeg`; só aceitamos `image/jpeg`, `image/png` e `image/webp`. Depois o `getimagesize` confirma que a imagem é decodificável. `is_uploaded_file()` confirma que o ficheiro veio mesmo de um envio HTTP.
- **Porquê esta escolha:** a extensão (`.jpg`) e o tipo enviado pelo browser são controlados por quem envia; um atacante pode chamar `.jpg` a um script PHP. O conteúdo não engana. Duas verificações independentes = defesa em profundidade.
- **Como explicar ao professor:** "Não confio no nome do ficheiro; vejo o conteúdo com `finfo`. Um `.php` disfarçado de `.jpg` é rejeitado (`tests/teste-upload.php` prova-o)."

### 47. Limites de tamanho e de píxeis (bomba de descompressão)
- **O quê:** uma imagem pequena em bytes (muito comprimida) pode declarar dezenas de milhares de píxeis; ao abri-la, o GD precisa de ~4 bytes por píxel e esgota a memória.
- **Onde está:** `validar_imagem()`; constantes `TAMANHO_MAXIMO` (5 MB), `DIMENSAO_MAXIMA` (8000 px), `MAX_PIXEIS` (25 megapíxeis).
- **Como funciona:** o `getimagesize` só lê o cabeçalho, por isso é barato: se a largura ou a altura passam de 8000 px, ou largura × altura passam 25 000 000, a imagem é recusada com mensagem em português. Um erro de memória é fatal e não se apanha com `try/catch`, por isso valida-se antes.
- **Como explicar ao professor:** "Além do tamanho em MB, limito os píxeis, porque o que pesa na memória são os píxeis."

### 48. GD, reconversão para WebP e orientação EXIF
- **O quê:** a extensão GD do PHP abre, redimensiona e grava imagens. EXIF são metadados; os telemóveis guardam a foto "deitada" e anotam em `Orientation` como a rodar.
- **Onde está:** `guardar_imagem_webp()` e `aplicar_orientacao_exif()` (`imagecreatefromjpeg/png/webp`, `imagecreatetruecolor`, `imagefill`, `imagecopyresampled`, `imagerotate`, `imagewebp`).
- **Como funciona:** a imagem é lida para memória, rodada conforme o EXIF (3 = 180°, 6 = 90° no sentido dos ponteiros, 8 = 90° no contrário; só se a extensão `exif` existir), desenhada numa tela nova (largura máxima 1600 px, fundo `#f6f1ea` no lugar da transparência) e gravada como WebP com qualidade 80. As funções GD levam `@` para não escreverem avisos no ecrã com ficheiros corrompidos; em vez disso lança-se uma `RuntimeException`. Se o `imagewebp` falhar, apaga-se o ficheiro parcial. A extensão GD tem de estar ativa (`extension=gd` no `php.ini`; o README explica).
- **Porquê esta escolha:** ao reconstruir a imagem píxel a píxel, qualquer código escondido nos metadados desaparece; os ficheiros ficam mais leves e todos no mesmo formato. A rotação aplica-se *antes*, porque os metadados perdem-se na conversão.
- **Como explicar ao professor:** "Não guardo o ficheiro original: desenho a imagem de novo e gravo em WebP. Fica mais leve, mais segura e com a rotação certa."

### 49. Nomes aleatórios e `basename()` (path traversal)
- **O quê:** o nome final do ficheiro é gerado por nós; *path traversal* é um ataque em que o nome inclui `../` para sair da pasta pretendida.
- **Onde está:** `guardar_imagem_webp()` (`bin2hex(random_bytes(16)) . '.webp'`, 32 caracteres hexadecimais) e `apagar_ficheiro_upload()`.
- **Como funciona:** o utilizador nunca escolhe o nome (sem colisões nem caracteres estranhos; 2^128 combinações). Para apagar, só se aceita o nome se `basename($f) === $f` (sem barras nem `..`) e a pasta está numa lista permitida (`pecas`, `colecoes`).
- **Porquê esta escolha:** lista branca é mais segura do que tentar filtrar caracteres maus.
- **Como explicar ao professor:** "Recuso qualquer nome que tenha caminho dentro, por isso não se consegue apagar `../index.php`."

### 50. `uploads/.htaccess` — nunca executar PHP em `uploads/`
- **O quê:** ficheiro de configuração do Apache para a pasta `uploads/`.
- **Onde está:** `uploads/.htaccess`.
- **Como funciona:** `php_flag engine off` desliga o PHP nessa pasta (dentro de `<IfModule mod_php.c>`, para não dar erro 500 com PHP-FPM/CGI); `FilesMatch "(?i)\.(php\d?|phtml|phar|pht)$"` com `Require all denied` nega acesso às extensões executáveis (`(?i)` = sem distinguir maiúsculas); `Options -Indexes` impede listar a pasta. Testado: um `uploads/pecas/teste.php` com `echo "EXECUTOU"` devolve **403** e nunca executa.
- **Porquê esta escolha:** última camada de defesa: mesmo que um script entre, não é executado.
- **Como explicar ao professor:** "Mesmo que alguém consiga pôr um PHP em `uploads/`, o Apache não o executa."
- **Extensão (revisão final):** `tests/.htaccess` e `database/.htaccess` têm `Require all denied`: essas pastas só se usam na linha de comandos, e sem isto o browser podia abrir `database/karlek.sql` (dados e hash do admin) ou correr `tests/verificar.php`. `tests/verificar.php` também recusa (403) se `PHP_SAPI` não for `cli`, como `criar-admin.php`.
- **Perguntas possíveis:** *E se o servidor for Nginx?* O `.htaccess` não existe lá; seria preciso configuração equivalente.

### 51. Limites do PHP: `post_max_size`, `upload_max_filesize`, `max_file_uploads`
- **O quê:** `upload_max_filesize` limita cada ficheiro; `post_max_size` limita o pedido inteiro; `max_file_uploads` limita o número de ficheiros por pedido (20). Neste servidor, 40M; a aplicação limita cada foto a 5 MB.
- **Onde está:** `php.ini`; `pedido_excedeu_limite()` em `admin/includes/upload.php`, usada em `colecao-editar.php` e `peca-editar.php`; aviso de `max_file_uploads` em `peca-editar.php`.
- **Como funciona:** se o pedido passa `post_max_size`, o PHP deita fora `$_POST` e `$_FILES` (e o token CSRF com eles); a função deteta "POST vazio mas com `CONTENT_LENGTH` > 0". Por isso verifica-se `pedido_excedeu_limite()` **antes** de `csrf_verificar()` e mostra-se "Os ficheiros são demasiado grandes no total". Acima de 20 ficheiros o PHP corta os restantes sem erro; como não sabemos quantos foram cortados, avisamos quando chegam exatamente 20.
- **Porquê esta escolha:** uma mensagem clara em vez de um erro 400 sem explicação.
- **Como explicar ao professor:** "Há um limite por ficheiro e outro para o pedido todo. Quando o total passa, o PHP perde os dados, por isso detetei isso antes de verificar o CSRF."

---

# Parte 6 — Site público (HTML, CSS e JavaScript)

### 52. Estrutura HTML5, `lang`, `charset` e `<meta name="viewport">`
- **O quê:** `<!DOCTYPE html>`, `<html lang="pt">`, `<head>`, `<body>` e tags semânticas (`<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`).
- **Onde está:** `includes/topo.php` e `includes/rodape.php` (a estrutura partilhada por todas as páginas).
- **Como funciona:** as tags semânticas dizem o *significado* do conteúdo (acessibilidade e SEO). `lang="pt"` indica a língua; `charset="UTF-8"` permite acentos (ä, ç, ã). `<meta name="viewport" content="width=device-width, initial-scale=1.0">` diz ao telemóvel para usar a largura real do ecrã; sem isto as media queries não funcionam bem.
- **Perguntas possíveis:** *Diferença entre `<div>` e `<section>`?* `<div>` não tem significado; `<section>` é uma secção temática.

### 53. `<meta name="description">`
- **O quê:** resumo da página no `<head>`, que os motores de pesquisa podem mostrar nos resultados.
- **Onde está:** `includes/topo.php`, a partir de `$descricao_pagina`.
- **Como funciona:** só é escrita se a página definir uma descrição; o texto passa por `e()` para não partir o HTML. Não aparece na página.
- **Como explicar ao professor:** "É o texto que o Google pode mostrar por baixo do título nos resultados."

### 54. Variáveis CSS (custom properties)
- **O quê:** valores com nome definidos em CSS, por exemplo `--dourado: #9a7b4f;`, reutilizados com `var(--dourado)`.
- **Onde está:** bloco `:root` em `assets/css/base.css`; usadas em `site.css` e `admin.css`. O `admin.css` tem ainda o seu próprio `:root` com cores só do painel (`--verde` para "publicada", `--vermelho` para erros e apagar).
- **Como funciona:** `:root` é a raiz do documento, por isso as variáveis ficam disponíveis em todo o site. Quem usa `color: var(--dourado)` muda automaticamente se o valor mudar.
- **Porquê esta escolha:** a paleta "Editorial Champanhe" define-se num só sítio e o site e o admin partilham as mesmas cores.
- **Como explicar ao professor:** "Defini a paleta uma vez em variáveis CSS. Se quiser mudar o dourado, altero uma linha."
- **Perguntas possíveis:** *Diferença para variáveis do PHP?* As do CSS vivem no browser; as do PHP só existem no servidor.

### 55. `@font-face` e fontes locais (woff2)
- **O quê:** `@font-face` ensina o browser a usar um ficheiro de fonte; woff2 é o formato web comprimido.
- **Onde está:** `assets/css/base.css`; ficheiros em `assets/fonts/` (Cormorant Garamond nos títulos, Jost no texto; 7 ficheiros).
- **Como funciona:** cada `@font-face` indica a família, o peso, o estilo e o `src: url(...)`. `font-display: swap` mostra logo um texto provisório e troca quando a fonte chega.
- **Porquê esta escolha:** servir as fontes do próprio site (em vez do Google Fonts) funciona sem internet, não envia dados dos visitantes a terceiros e é mais rápido. As fontes têm licença OFL (Open Font License), que permite isto. Só se carregam os pesos usados.
- **Como explicar ao professor:** "Descarreguei as fontes e declarei-as com `@font-face`, por isso o site não depende de nenhum serviço externo (confirmei com um `grep` que não há URLs externas no código, além das ligações para o Instagram e o Google Maps)."

### 56. Nomes de classes BEM simples
- **O quê:** convenção para nomear classes: `bloco`, `bloco__elemento`, `bloco--variante`.
- **Onde está:** `.peca`, `.peca__foto`, `.botao--escuro`, `.topo--transparente`, `.lightbox__fechar`.
- **Como funciona:** o nome mostra a que componente pertence cada parte e quais são variantes, sem depender da estrutura do HTML.
- **Porquê esta escolha:** evita conflitos de nomes e torna o CSS fácil de ler, sem frameworks (Bootstrap). Está descrito em `DESIGN.md`.
- **Como explicar ao professor:** "Dois sublinhados para uma parte do componente e dois hífenes para uma variante."

### 57. CSS Grid e Flexbox
- **Onde está:** Grid em `.grelha-pecas` (4 colunas), `.lista-colecoes`, `.detalhe-peca`, `.rodape__colunas` (`site.css`), `.app` e `.numeros` (`admin.css`). Flexbox no menu, botões e alinhamentos.
- **Como funciona:** `display: grid; grid-template-columns: repeat(4, 1fr); gap: 22px;` cria 4 colunas iguais (`1fr` = uma fração do espaço livre). `display: flex` alinha elementos numa linha (ou coluna com `flex-direction`); `justify-content`/`align-items` controlam o alinhamento.
- **Porquê esta escolha:** Grid = layouts em **duas dimensões** (galerias); Flexbox = **uma dimensão** (uma fila de itens).
- **Como explicar ao professor:** "Uso Grid para a grelha de peças e Flexbox para alinhar itens numa linha."

### 58. `aspect-ratio` e `object-fit: cover`
- **O quê:** `aspect-ratio` fixa a proporção largura/altura de uma caixa; `object-fit: cover` faz a imagem preencher a caixa sem se deformar.
- **Onde está:** `.peca__foto { aspect-ratio: 3 / 4; }` em `site.css`; `.foto img` e `.previas img` em `admin.css`.
- **Como funciona:** a altura calcula-se a partir da largura; a imagem preenche a caixa e corta o excesso em vez de esticar.
- **Porquê esta escolha:** reserva o espaço antes de a foto carregar (a página não "salta") e todas as fotos da grelha ficam com o mesmo tamanho, mesmo sendo diferentes. O truque antigo do `padding-bottom` é mais confuso.
- **Como explicar ao professor:** "Cada foto vive numa caixa 3:4 e a imagem preenche-a cortando o excesso."

### 59. Transições e `:hover`
- **O quê:** `transition` anima a mudança de uma propriedade em vez de ser instantânea.
- **Onde está:** zoom nas capas das coleções, troca de foto em `.peca__foto img.segunda`, cor de botões e links (`site.css`).
- **Como funciona:** `transition: opacity .4s;` faz a opacidade ir de 0 a 1 em 0,4 s quando o rato passa (`:hover`). Só CSS, sem JavaScript.
- **Perguntas possíveis:** *E em telemóvel, sem rato?* Não há hover; fica a primeira foto, que é suficiente.

### 60. Media queries (design responsivo)
- **O quê:** blocos `@media (max-width: 768px) { ... }` cujas regras só se aplicam abaixo dessa largura.
- **Onde está:** final de `assets/css/site.css` (1024px, 768px, 480px) e `admin.css` (900px).
- **Como funciona:** a grelha de peças passa de 4 para 3 e depois 2 colunas; o menu vira hambúrguer; `img { max-width: 100% }` impede as imagens de ultrapassarem o contentor.
- **Porquê esta escolha:** um só HTML serve todos os ecrãs, sem bibliotecas.
- **Como explicar ao professor:** "Defini pontos de quebra; em ecrãs menores reduzo colunas e troco o menu por um botão hambúrguer."

### 61. `loading="lazy"` e dimensões nas imagens
- **O quê:** atributo que manda o browser carregar a imagem só quando ela está perto de aparecer no ecrã.
- **Onde está:** imagens das grelhas e miniaturas em `colecoes.php`, `colecao.php`, `peca.php`, `index.php`.
- **Como funciona:** `<img src="..." alt="..." loading="lazy">`. A imagem do herói (primeiro ecrã) não leva `lazy`, para aparecer logo. Todas levam `alt`, para quem usa leitor de ecrã.
- **Porquê esta escolha:** poupa dados e acelera a página, sem JavaScript; uma coleção pode ter 26 peças com várias fotos.

### 62. Links externos seguros (`target="_blank"` + `rel`)
- **Onde está:** Instagram e Google Maps em `contactos.php`, rodapé, botão "Pedir informações" em `peca.php`.
- **Como funciona:** `_blank` abre noutro separador; `rel="noopener noreferrer"`: `noopener` impede a página aberta de controlar a nossa (`window.opener`) e `noreferrer` não envia de onde o utilizador veio.
- **Nota:** são só ligações em que o utilizador clica; o site não carrega nada de fora sozinho.

### 63. Menu hambúrguer, JavaScript (`classList.toggle`, `addEventListener`) e `defer`
- **O quê:** pouco JavaScript que liga/desliga a classe `aberto` no menu. `defer` faz o browser descarregar o script em paralelo e executá-lo só depois de o HTML estar lido.
- **Onde está:** `assets/js/site.js` (primeira função); `.menu.aberto` em `site.css`; `<script src="..." defer>` em `includes/rodape.php`.
- **Como funciona:** ao clicar, `menu.classList.toggle('aberto', aberto)` adiciona ou remove a classe; no CSS, até 768px o `.menu` está escondido e `.menu.aberto` mostra-o. A tecla Escape também fecha. O código fica dentro de uma função que se executa logo, para não criar variáveis globais.
- **Porquê esta escolha:** só a classe muda e o CSS trata do resto; `defer` garante que o botão já existe e é mais simples do que esperar por `DOMContentLoaded`.
- **Perguntas possíveis:** *E sem JavaScript?* No telemóvel o menu fica escondido; no computador funciona normalmente. *`defer` ou `async`?* `async` corre assim que descarrega, sem ordem; `defer` mantém a ordem e espera pelo HTML.

### 64. Acessibilidade: `aria-label`, `aria-expanded`, `aria-controls` e `:focus-visible`
- **O quê:** atributos que dizem aos leitores de ecrã o nome e o estado de um controlo; `:focus-visible` é uma pseudo-classe CSS que desenha um contorno só quando se navega com o teclado.
- **Onde está:** botão `.botao-menu` em `includes/topo.php` (`aria-label="Abrir menu"`, `aria-expanded`, `aria-controls="menu-principal"`), atualizado em `site.js`; `aria-label` nos botões e `nav` de `peca.php`; `a:focus-visible, button:focus-visible` no fim de `site.css`.
- **Como funciona:** o botão não tem texto, por isso o `aria-label` dá-lhe um nome. `aria-expanded` passa de `"false"` a `"true"` ao abrir (o CSS usa o mesmo atributo para desenhar o "X"). O contorno dourado aparece ao carregar em Tab, mas não ao clicar com o rato.
- **Como explicar ao professor:** "O `aria-expanded` comunica o estado a quem não vê o ecrã; a classe CSS só muda o aspeto."
- **Perguntas possíveis:** *Posso tirar o `outline`?* Só se o substituir por outro indicador visível.

### 65. Lightbox acessível (eventos de teclado e foco)
- **O quê:** janela que mostra a foto em ecrã inteiro, controlada por JavaScript.
- **Onde está:** `assets/js/site.js` (segunda função) e o `div.lightbox` em `peca.php`.
- **Como funciona:** o botão da foto grande abre-o (`classList.add('aberta')`). Um `keydown` no `document` lê `evento.key`: `Escape` fecha, `ArrowLeft`/`ArrowRight` mudam de foto, `Tab` é mantido dentro da janela. Clicar no fundo (`evento.target === lightbox`) fecha. Ao abrir, o foco vai para o botão Fechar; ao fechar, volta ao elemento que abriu. `role="dialog"` e `aria-modal="true"` dizem que é uma janela modal. As miniaturas e a foto grande são `<button>`, para funcionarem com o teclado.
- **Porquê esta escolha:** sem bibliotecas e acessível a quem não usa rato.
- **Como explicar ao professor:** "Abre com um clique, fecha com Esc ou clicando fora, as setas mudam de foto, e o foco é gerido para ser acessível."
- **Perguntas possíveis:** *Porque devolver o foco?* Para quem navega por teclado não ficar "perdido" na página.

---

# Parte 7 — Painel de administração

### 66. Layout do painel com barra lateral (CSS Grid)
- **Onde está:** `.app` em `assets/css/admin.css`; HTML aberto em `admin/includes/topo-admin.php` e fechado em `rodape-admin.php`.
- **Como funciona:** `grid-template-columns: 230px 1fr` dá 230 px ao menu e o resto ao conteúdo; abaixo de 900 px passa a uma coluna. Cada página define só `$titulo_pagina` e `$menu_ativo`; o item ativo marca-se comparando `$menu_ativo` com a chave de cada item do menu.
- **Como explicar ao professor:** "Cada página do admin inclui o mesmo topo e rodapé; muda só o conteúdo."

### 67. CRUD de coleções e de peças
- **O quê:** CRUD = Create, Read, Update, Delete (criar, ler, atualizar, apagar).
- **Onde está:** `admin/colecoes.php` (listar), `admin/colecao-editar.php` (criar e atualizar), `admin/colecao-apagar.php`; `admin/pecas.php`, `admin/peca-editar.php`, `admin/peca-apagar.php`, `admin/foto-acao.php`.
- **Como funciona:** cada operação usa uma instrução SQL: `SELECT`, `INSERT`, `UPDATE`, `DELETE`, sempre com `prepare()` + `execute()`. Um ficheiro por responsabilidade; "apagar" fica à parte porque nunca mostra HTML.
- **Porquê esta escolha:** um ficheiro por responsabilidade é mais fácil de ler e de explicar.
- **Como explicar ao professor:** "A lista faz SELECT, o formulário faz INSERT ou UPDATE e o botão Apagar faz DELETE. Tudo com consultas preparadas."

### 68. `INSERT` ou `UPDATE` no mesmo formulário (`lastInsertId`)
- **Onde está:** `admin/colecao-editar.php` (`?id=N` para editar) e `admin/peca-editar.php` (`?id=N` para editar, `?colecao=N` para criar).
- **Como funciona:** com `?id=N` a linha é lida da BD, o formulário vem preenchido e guardar faz `UPDATE ... WHERE id = ?`. Sem `id` faz `INSERT`; se o `id` não existe mostra erro e volta à lista. Depois de um `INSERT`, `$pdo->lastInsertId()` devolve o `id` gerado (AUTO_INCREMENT) nessa ligação.
- **Porquê esta escolha:** evita duplicar o formulário; só mudam o título e a instrução SQL.

### 69. Apagar com confirmação em JavaScript (`data-confirmar`, `dataset`) e ficheiros do disco
- **O quê:** apagar é um formulário POST com CSRF; o JavaScript só pede confirmação. Um atributo `data-*` guarda texto no HTML e lê-se com `elemento.dataset.nome`.
- **Onde está:** `assets/js/admin.js`; `<form data-confirmar="...">` em `colecoes.php`, `pecas.php`, `peca-editar.php`; servidor em `colecao-apagar.php` e `peca-apagar.php`.
- **Como funciona:** o script procura `form[data-confirmar]`, escuta o `submit` e chama `confirm(formulario.dataset.confirmar)`; se o utilizador cancelar, `preventDefault()` impede o envio. No servidor, **antes** do `DELETE` lêem-se os nomes das fotos (e a capa), porque a BD apaga as *linhas* em cascata mas não os ficheiros; depois apaga-se na BD e só então no disco (se algo falhar a meio, não há registos a apontar para ficheiros inexistentes).
- **Porquê esta escolha:** um só script serve todos os botões. O `confirm` é conforto, não segurança: sem JavaScript o formulário envia na mesma, protegido por POST + CSRF.
- **Como explicar ao professor:** "O texto da pergunta está no HTML e o JS só o mostra. A segurança está no servidor. Guardo os nomes dos ficheiros antes de apagar para os poder remover do disco."

### 70. Regras da foto de capa
- **O quê:** cada peça tem no máximo uma foto com `e_capa = 1`.
- **Onde está:** `admin/peca-editar.php` (primeira foto), `admin/foto-acao.php` (tornar capa, apagar).
- **Como funciona:** (1) se a peça ainda não tem capa, a primeira foto enviada fica capa; (2) "Tornar capa" põe `e_capa = 0` em todas e `1` na escolhida (numa transação); (3) ao apagar a capa, a foto restante com menor `ordem` passa a capa; (4) sem fotos, o site mostra `sem-foto.svg`. Cada foto nova recebe `ordem = máximo + 1`. Na promoção usa-se uma subconsulta dentro de outra (`SELECT id FROM (SELECT ... LIMIT 1) AS primeira`) porque o MySQL não deixa atualizar e ler a mesma tabela numa subconsulta direta.
- **Para que serve no projeto:** a capa aparece na lista da coleção e na página da peça; garantir sempre uma capa evita peças sem imagem.

### 71. Arrastar e largar fotos (`DataTransfer`) e pré-visualização (`URL.createObjectURL`)
- **O quê:** JavaScript que deixa largar ficheiros na zona de envio e mostra miniaturas antes de guardar.
- **Onde está:** `assets/js/admin.js` (zona `.zona-upload`, campo `#fotos`, `#previas`).
- **Como funciona:** nos eventos `dragover` e `drop` da janela faz-se `preventDefault()` (senão o browser abre a imagem). No `drop` da zona, os ficheiros estão em `evento.dataTransfer.files`; como o `files` do `<input>` só aceita uma lista própria, cria-se um `new DataTransfer()`, juntam-se os ficheiros já escolhidos e os largados, e faz-se `campoFotos.files = lista.files`. O formulário normal envia-os como se tivessem sido escolhidos à mão. Só entram ficheiros com `type` a começar por `image/`. Para as miniaturas, `URL.createObjectURL(ficheiro)` cria um endereço temporário usado como `src` de um `<img>`; `URL.revokeObjectURL` liberta-o depois.
- **Porquê esta escolha:** só JavaScript do próprio browser, sem bibliotecas. Sem JavaScript o campo continua a funcionar (clicar e escolher).
- **Como explicar ao professor:** "O JS só ajuda a preencher o campo de ficheiros e a mostrar miniaturas; quem recebe e valida é o PHP."

### 72. Vários formulários por foto (atributo `form`)
- **Onde está:** `admin/peca-editar.php`.
- **Como funciona:** em HTML não se pode pôr um `<form>` dentro de outro. Os formulários das fotos ficam depois do principal, cada um com `id`, e os botões "Tornar capa" / "✕" ligam-se a eles com `form="capa-12"`. Cada formulário leva o token CSRF.
- **Porquê esta escolha:** HTML puro, sem JavaScript, mantendo POST + CSRF nas ações (e não links).

### 73. Dashboard: contadores, barras só com CSS e registo de atividade
- **Onde está:** `admin/dashboard.php`, `.barra` em `assets/css/admin.css`, `registar_atividade()` em `includes/funcoes.php` (tabela `atividade`).
- **Como funciona:** contadores com `COUNT(*)` e `fetchColumn()`. As barras são `div` com `style="width: N%"`, em que o PHP calcula `total * 100 / máximo` (largura 0 se o máximo for 0, para não dividir por zero; o valor é `(int)`, por isso é seguro). Cada criar/editar/apagar escreve uma linha em `atividade`; o dashboard mostra as últimas 5 e a lista "a precisar de atenção" (sem descrição, com 1 foto ou menos, coleções vazias).
- **Porquê esta escolha:** sem bibliotecas de gráficos, e a base de dados faz as contas.

### 77. `overflow-x: auto` — tabelas que deslizam em ecrãs estreitos
- **O quê:** propriedade CSS que, quando o conteúdo é mais largo que a caixa, mostra uma barra de deslocamento horizontal só nessa caixa.
- **Onde está:** `.tabela-rolagem` em `assets/css/admin.css`; envolve a `<table class="tabela">` em `admin/colecoes.php` e `admin/pecas.php`.
- **Como funciona:** a `div` tem a largura do ecrã; se a tabela for mais larga, a `div` desliza para o lado e a página não alarga. Também pus `flex-wrap: wrap` em `.acoes` para os botões passarem para a linha de baixo.
- **Porquê esta escolha:** a revisão a 375px mostrou que as tabelas do admin ultrapassavam o ecrã; esta é a solução mais simples, sem reescrever a tabela.
- **Para que serve no projeto:** o painel fica utilizável num telemóvel.
- **Como explicar ao professor:** "Pus a tabela dentro de uma caixa com `overflow-x: auto`: no telemóvel a tabela desliza dentro da caixa em vez de partir a página."
- **Perguntas possíveis:** *Porque não `overflow: scroll`?* Mostra sempre a barra; `auto` só a mostra quando é preciso.

---

# Parte 8 — Entrega e histórico do projeto

### 74. README e instalação reprodutível
- **O quê:** `README.md` com os passos para instalar e correr o projeto, testados do zero.
- **Onde está:** `README.md`.
- **Como funciona:** requisitos (Laragon), clonar, ativar as extensões `gd` e `pdo_sqlite`, copiar `includes/config.exemplo.php` para `config.php`, abrir o site e entrar no painel com a conta de demonstração. Para o testar simulei o professor: clonei para uma pasta nova, importei para uma base de teste e segui o README à letra; no fim apaguei tudo (isto foi feito na versão MySQL). Na versão SQLite testei o site com o servidor do PHP em linha de comandos: páginas públicas, login, painel, criar, editar e apagar peças e coleções, e o bloqueio por tentativas.
- **Porquê esta escolha:** o professor recebe o projeto por GitHub; se faltar um passo, o site não abre. O `config.php` não vai para o Git, e uma instalação do zero é a única forma de descobrir o que falta.
- **Como explicar ao professor:** "O README tem os passos pela ordem certa e testei-os numa cópia limpa, como se fosse o professor a instalar."
- **Perguntas possíveis:** *E a palavra-passe da conta de demonstração?* Está no README com o aviso de a mudar; na base de dados só existe o hash.

### 75. Remover o site antigo com `git rm`
- **O quê:** apagar os ficheiros que o redesign substituiu.
- **Como funciona:** antes de apagar, procurei com `grep` se algum ficheiro ainda os referia. Como não, usei `git rm` (apaga e regista a remoção no commit). O histórico do Git guarda tudo, por isso qualquer ficheiro antigo pode ser recuperado. O SQLite `karlek.db` não estava no Git, por isso foi movido (não apagado) para fora do projeto.
- **Porquê esta escolha:** ficheiros antigos misturados com os novos confundem e alguns eram inseguros (`admin.php` sem login).
- **Como explicar ao professor:** "Verifiquei que nada usava os ficheiros antigos e removi-os com `git rm`; se for preciso, estão no histórico."

### 76. Histórico — o que mudou do site antigo para o redesign (antes → depois)

| Antes | Depois | Porquê |
|---|---|---|
| Páginas estáticas `index.html`, `sobre.html`, `contactos.html`, `vestido1..26.html` | `index.php`, `sobre.php`, `contactos.php`, `colecoes.php`, `colecao.php`, `peca.php` com topo e rodapé partilhados | uma página gera todas as peças; o menu muda-se num só ficheiro (antes estava copiado em 6 ficheiros) |
| `vestido.php?id=N` (1.ª versão PHP) | `peca.php?id=N`, com JOIN, 404 e filtro de estado | peças dentro de coleções; rascunhos escondidos |
| SQLite `karlek.db` | MySQL (`database/esquema.sql`, `karlek.sql`) — depois voltou a SQLite | ver entradas 7 e 79 |
| `dados.sql` (erro de sintaxe, só 1 vestido) e `ligacao.php` (criava a BD a partir dele) | `database/karlek.sql` gerado por `gerar-dados.php`; ligação em `includes/ligacao.php` | script e BD sincronizados (o SQL importa-se as vezes que for preciso) |
| `admin.php` na raiz, sem login | `admin/` completo, todas as páginas atrás de `so-admin.php` | segurança |
| `admin/config.php` com palavra-passe em texto e `password_hash` a cada pedido | hash na BD, `criar-admin.php`, `password_verify` | ver entrada 38 |
| `style.css` único; 3 media queries do cabeçalho a sobrepor-se | `assets/css/base.css`, `site.css`, `admin.css` | variáveis CSS, BEM, responsivo |
| `Imagens/` (128 fotos, JPG/WebP) | `uploads/pecas/` (126 fotos `p{id}-{n}.webp`), `uploads/colecoes/`, `assets/img/` | fotos geridas pelo painel |
| Ligação PDO repetida em 3 ficheiros | `includes/ligacao.php` | uma só vez |
| Vestidos com nomes genéricos, sem coleções | coleção **Aura Urbana** com 26 peças | o conteúdo da marca |

---

# Parte 9 — Lojas e mapa

### 80. Leaflet e OpenStreetMap — um mapa na página, carregado de uma CDN
- **O quê:** o **Leaflet** é uma biblioteca de JavaScript gratuita que desenha mapas. O **OpenStreetMap** (OSM) é o mapa livre, feito por voluntários, de onde vêm as imagens do mapa ("tiles"). Uma **CDN** (aqui, jsDelivr) é um servidor público que fornece ficheiros de bibliotecas.
- **Onde está:** `lojas.php` (as linhas `<link>` e `<script>` do Leaflet e o `<div id="mapa-lojas">`) e `assets/js/lojas.js` (`L.map`, `L.tileLayer`, `L.marker`).
- **Como funciona:** o Leaflet cria o mapa dentro do `<div>`; o `L.tileLayer` pede ao OSM os quadrados do mapa; cada loja é um `L.marker([latitude, longitude])` com um popup (nome e morada); o `fitBounds` ajusta o zoom para mostrar todas as lojas. O texto do popup é montado com `textContent` (e não `innerHTML`) para um nome de loja malicioso nunca virar código.
- **Porquê esta escolha:** o mapa do Google precisa de chave de API e de conta; o Leaflet + OSM é grátis e não precisa de nada. Alternativas que pensei: um `<iframe>` do Google Maps por loja (não mostra as lojas todas juntas, nem dá distâncias) e só uma lista com ligações (mais pobre). Carrego o Leaflet da CDN porque o mapa precisa de internet de qualquer forma; o resto do site continua a funcionar sem internet. Sem internet, o `lojas.js` repara que `L` não existe, esconde o mapa e mostra só a lista.
- **Para que serve no projeto:** mostrar onde se encontram as peças da Kärlek.
- **Como explicar ao professor:** "Uso o Leaflet com o OpenStreetMap porque é gratuito e não precisa de chave. Cada loja da base de dados é um marcador. Se não houver internet, a página mostra a lista na mesma."
- **Perguntas possíveis:**
  - *Porque não o Google Maps?* Precisa de chave de API (e pode ser pago); o OSM é livre.
  - *O que é uma CDN?* Um servidor público com bibliotecas, para não termos de as guardar no projeto.
  - *O que acontece sem internet?* O mapa não carrega, mas a lista e os botões "Abrir no Google Maps" funcionam.
  - *Que risco tem carregar JavaScript de outro site?* Confiamos nesse site; para o reduzir, uma versão futura pode guardar o Leaflet na pasta `assets/` ou usar a verificação de integridade (SRI).

### 81. Localização do visitante e distância em linha reta (`navigator.geolocation` e Haversine)
- **O quê:** `navigator.geolocation` é a parte do browser que dá a posição do visitante (só depois de ele autorizar). A **fórmula de Haversine** calcula a distância em linha reta entre dois pontos da Terra a partir das coordenadas.
- **Onde está:** `assets/js/lojas.js` (`distanciaKm`, `textoDistancia`, `mostrarDistancias`) e o botão "Usar a minha localização" em `lojas.php`.
- **Como funciona:** o clique chama `getCurrentPosition`; o browser pede autorização e devolve latitude e longitude. Para cada loja, `distanciaKm` usa o raio da Terra (6371 km) e senos e cossenos dos ângulos. Depois a lista ordena-se com `sort` pela distância e cada `<li>` é movido com `appendChild`. Os dados de cada loja vão no HTML em atributos `data-lat` e `data-lon`, que o JavaScript lê com `li.dataset.lat`.
- **Porquê esta escolha:** a distância por estrada precisa de um serviço pago (o Google Maps cobra) e de chave; a linha reta chega para dizer "a 18 km", e o botão "Abrir no Google Maps" dá o trajeto exato. A localização só se pede quando o visitante carrega no botão, nunca ao abrir a página.
- **Para que serve no projeto:** o visitante vê qual é a loja mais próxima.
- **Como verifiquei:** a função deu 274,3 km entre Lisboa e o Porto (o valor real ronda os 274 km) e 0 km para o mesmo ponto; com uma posição simulada, a lista ordenou-se da loja mais perto para a mais longe; recusar a autorização mostra uma mensagem, sem erros.
- **Como explicar ao professor:** "Peço a localização só quando o visitante carrega no botão. Calculo a distância em linha reta com a fórmula de Haversine e ordeno a lista. Para o caminho por estrada, o botão abre o Google Maps."
- **Perguntas possíveis:**
  - *Porque é que a distância não é por estrada?* Precisava de um serviço pago; a linha reta é uma aproximação honesta e está escrita como tal.
  - *Funciona em qualquer endereço?* O browser só dá a localização em `https://` ou em `localhost`; num endereço `http://192...` é bloqueada.
  - *Guardas a localização do visitante?* Não: fica só no browser, nada é enviado nem guardado.

### 82. A tabela `lojas`, o tipo `REAL` e as coordenadas (`CHECK` e `preg_match`)
- **O quê:** a tabela `lojas` guarda cada loja (nome, morada, cidade, telefone, latitude, longitude e se está visível). As coordenadas são números com casas decimais, por isso o tipo é `REAL`. A função `interpretar_coordenadas()` lê o texto que a dona da marca cola no painel.
- **Onde está:** `database/karlek-sqlite.sql` e `karlek.db` (tabela e 3 lojas de exemplo), `includes/funcoes.php` (`interpretar_coordenadas`), `admin/lojas.php`, `admin/loja-editar.php`, `admin/loja-apagar.php` e `tests/teste-lojas.php`.
- **Como funciona:** o Google Maps copia as coordenadas como `40.5373, -7.2675`. A função usa uma **expressão regular** (`preg_match`) que aceita dois números separados por vírgula, ponto e vírgula ou espaço, e recusa tudo o resto (texto, três números, latitude acima de 90, longitude acima de 180). A própria tabela também recusa valores impossíveis, com `CHECK (latitude BETWEEN -90 AND 90)`. As páginas do painel seguem o mesmo modelo das coleções: formulário com token CSRF, validação no servidor, `INSERT`/`UPDATE`/`DELETE` preparados, mensagem flash e registo de atividade.
- **Porquê esta escolha:** um só campo "coordenadas" é mais fácil para a dona do que dois campos, e validar no PHP **e** na base é uma dupla proteção. Procurar a morada por nome (geocodificação) precisaria de um serviço externo; ficou de fora.
- **Para que serve no projeto:** a dona da marca gere as lojas sozinha, sem tocar em código.
- **Como explicar ao professor:** "A tabela `lojas` tem latitude e longitude como `REAL`. No painel, a dona cola as coordenadas do Google Maps e o PHP valida-as com uma expressão regular; a base ainda recusa valores fora do intervalo com `CHECK`."
- **Perguntas possíveis:**
  - *O que é uma expressão regular?* Um padrão para reconhecer texto; aqui, "um número, um separador, outro número".
  - *Porque validar também na base?* Se alguém escrever na base por outro caminho (como o DB Browser), os `CHECK` continuam a proteger os dados.
  - *Porque é que as 3 lojas são "(exemplo)"?* São fictícias; a dona substitui-as pelas verdadeiras.

# Parte 10 — Pesquisa no painel e acabamentos visuais

### 83. Pesquisa e filtro na lista de peças (GET, `LIKE` e consulta com condições)
- **O quê:** a página "Todas as peças" do painel mostra as peças de todas as coleções e deixa pesquisar pelo nome e escolher uma coleção. A pesquisa fica no endereço (`todas-pecas.php?q=vestido&colecao=1`).
- **Onde está:** `admin/todas-pecas.php`, o item novo em `admin/includes/topo-admin.php` e os estilos `.filtros` em `assets/css/admin.css`.
- **Como funciona:** o formulário usa o método **GET**, porque só lê dados (não altera nada, por isso não precisa de token CSRF). O PHP começa com a consulta base (`JOIN` com as coleções e `LEFT JOIN` com as fotos) e **só acrescenta** `WHERE p.nome LIKE ?` e/ou `WHERE p.colecao_id = ?` se o utilizador preencheu esse filtro. Os valores vão sempre em `?` (consulta preparada), nunca colados ao texto SQL. No `LIKE`, o `addcslashes` faz com que um `%` ou `_` escrito pelo utilizador seja procurado como texto normal.
- **Porquê esta escolha:** é pouco código e fica fácil de explicar. Com `GET` o endereço pode ser guardado ou partilhado. Pesquisar tudo no PHP seria mais lento do que deixar a base filtrar.
- **Para que serve no projeto:** quando houver muitas peças e coleções, a dona encontra uma peça em segundos, sem abrir coleção a coleção.
- **Como explicar ao professor:** "A lista junta as peças com a coleção e a foto de capa. Se o utilizador escreve um nome, acrescento um `LIKE` à consulta; se escolhe uma coleção, acrescento outro `WHERE`. Os valores vão como parâmetros, por isso não há injeção de SQL."
- **Perguntas possíveis:**
  - *Porque GET e não POST?* Pesquisar só lê dados e o endereço fica partilhável; o POST usa-se quando se altera algo.
  - *O que impede a injeção de SQL?* Os valores vão em `?` numa consulta preparada; o utilizador nunca escreve SQL.
  - *Porque é que "5" encontra 3 peças?* O `LIKE '%5%'` encontra o 5 em "Vestido 5", "Vestido 15" e "Vestido 25".
  - *A pesquisa ignora acentos?* Não. Ignora maiúsculas e minúsculas, mas "vestído" não encontra "vestido".

### 84. Cache do browser e o `?v=` nas fotos e no CSS
- **O quê:** o browser guarda ficheiros (CSS, JavaScript, fotos) para o site abrir mais depressa. Se um ficheiro mudar mas tiver o mesmo nome, o browser pode continuar a mostrar o antigo. Por isso o endereço leva um número no fim: `site.css?v=1796759205`.
- **Onde está:** `includes/topo.php` (CSS), `lojas.php` (JavaScript) e `foto_url()` em `includes/funcoes.php` (fotos).
- **Como funciona:** o PHP lê a data de modificação do ficheiro com `filemtime()` e acrescenta-a ao endereço. Se o ficheiro mudar, a data muda, o endereço muda e o browser vai buscar a versão nova. Se não mudar, continua a usar a que já tem.
- **Porquê esta escolha:** é a solução mais simples e não precisa de ferramentas extra. Sem isto, depois de trocar a foto da coleção o site continuava a mostrar a antiga.
- **Para que serve no projeto:** quando a dona troca uma foto no painel, o site mostra logo a nova.
- **Como explicar ao professor:** "O endereço da foto leva a data do ficheiro. Quando a foto muda, o endereço muda e o browser descarrega-a outra vez."
- **Perguntas possíveis:**
  - *O que é a cache?* Uma cópia que o browser guarda para não descarregar tudo de cada vez.
  - *E se o ficheiro não existir?* `is_file()` verifica primeiro; sem ficheiro, o endereço fica sem `?v=`.

### 85. Logo em SVG, favicon e herói com foto vertical (CSS)
- **O quê:** o logo KK foi redesenhado em **SVG** (formas geométricas), que fica nítido em qualquer tamanho. É usado no separador do browser (favicon), no rodapé e na secção "Sobre". O herói da página inicial mostra a foto vertical inteira à direita, com a mesma foto desfocada como fundo.
- **Onde está:** `assets/img/logo-karlek.svg`, `assets/img/favicon.svg`, `includes/topo.php` (`<link rel="icon">`), `includes/rodape.php` e `.heroi` em `assets/css/site.css`.
- **Como funciona:** um SVG é texto que descreve formas, por isso não perde qualidade ao ampliar. O favicon tem uma regra `prefers-color-scheme: dark` para ficar claro quando o browser está em modo escuro. No herói, `background: var(--capa)` com `filter: blur()` cria o fundo desfocado (a foto vem de uma variável CSS definida no PHP) e a foto principal usa `height: 100%` com `object-fit: cover`. Para os cartões das coleções, `aspect-ratio: 4 / 5` mantém a forma vertical.
- **Porquê esta escolha:** as fotos são verticais e um herói horizontal cortava tudo menos a cara. Mostrar a foto inteira valoriza a roupa, que é o produto.
- **Para que serve no projeto:** o site fica mais profissional e a marca aparece em mais sítios.
- **Como explicar ao professor:** "As fotos da marca são verticais, por isso o herói mostra a foto inteira e usa a mesma foto desfocada como fundo. O logo é um SVG, que não perde qualidade."
- **Perguntas possíveis:**
  - *O que é um SVG?* Uma imagem feita de formas descritas em texto; fica nítida em qualquer tamanho.
  - *O que é `object-fit: cover`?* Faz a foto preencher a caixa sem se deformar, cortando o que sobra.
  - *Porque desfocar o fundo?* Para o ecrã largo não ficar com faixas vazias, sem esticar a foto.

---

# Registo cronológico

Cada alteração feita ao projeto, por ordem. Formato: **quando — o quê — entradas relacionadas.**

- **2026-11-09** — Primeira versão estática do site (HTML + CSS, uma página por vestido). → 52–64
- **2026-11-30** — Imagens convertidas para WebP. → 6
- **2026-12-03** — A conversão para PHP + SQLite (`colecoes.php`, `vestido.php`, login em `admin/entrar.php`) foi feita antes do redesign e só ficou guardada em commit a 2026-12-03. → 76
- **2026-12-03** — Análise do repositório e criação dos ficheiros-guia (`CLAUDE.md`, `DESIGN.md`, `OBJECTIVE.md`, `APRENDIZAGEM.md`) e da especificação do redesign. → 4
- **Tarefa 1 (2026-12-03)** — Fundação: `includes/` (config, ligação PDO, funções), `.gitignore`, testes sem framework. → 5, 13, 22, 24, 25
- **Tarefa 2 (2026-12-03)** — Base de dados MySQL, esquema, migração dos 26 vestidos / 126 fotos, `karlek.sql`, `criar-admin.php`. → 7–12, 18–20
- **Tarefa 3 (2026-12-03)** — Sistema visual "Editorial Champanhe": variáveis CSS, fontes locais, BEM, componentes. → 54–60
- **Tarefa 4 (2026-12-03)** — Segurança do admin: sessão segura, CSRF, limite de tentativas, expiração. → 37, 40–43
- **Tarefa 5 (2026-12-03)** — Topo, rodapé e páginas Sobre, Contactos e 404; menu hambúrguer. → 23, 32, 52, 53, 62–64
- **Tarefa 6 (2026-12-03)** — Páginas de coleções e peças: JOIN, subconsultas, rascunhos, lightbox. → 15, 16, 61, 65
- **Tarefa 7 (2026-12-03)** — Envio seguro de imagens: finfo, GD, WebP, `.htaccess`, limites. → 45–51
- **Tarefa 8 (2026-12-03)** — Login, layout do admin, dashboard e alteração de palavra-passe. → 38, 39, 44, 66, 73
- **Tarefa 9 (2026-12-04)** — Gestão de coleções (CRUD, capa, apagar com confirmação). → 29–31, 67–69
- **Tarefa 10 (2026-12-04)** — Gestão de peças e fotografias (vários ficheiros, transações, capa, arrastar e largar). → 17, 70–72
- **Tarefa 11 (2026-12-04)** — Limpeza do site antigo (`git rm`) e README de instalação testado do zero. → 74, 75
- **Tarefa 12 (2026-12-04)** — Documentação final: este caderno reorganizado por temas, `CLAUDE.md` e `OBJECTIVE.md` atualizados, e verificação final (todas as páginas, 404, redirecionamento sem sessão, CSRF, upload falso, `uploads/*.php` não executa, testes, `php -l`, sem URLs externas). → 5, 34, 76
- **Revisão final (2026-12-04)** — Tabelas do painel a deslizar em ecrãs estreitos, pastas `tests/` e `database/` fechadas ao browser, imagem fixa da página Contactos, validação do intervalo da ordem, constante do tempo de sessão. → 37, 50, 77
- **Mudança de servidor (2026-12-07)** — O professor pediu o Laragon em vez do XAMPP: atualizados `README.md`, `CLAUDE.md` e `OBJECTIVE.md`. → 78
- **Passagem para SQLite (2026-12-07)** — O professor pediu SQLite: nova ligação PDO, `config.php`, datas do limite de login, `karlek.db` (e `karlek-sqlite.sql`) no Git, documentação atualizada; testado no browser/linha de comandos. → 7, 9–13, 18, 24, 38, 41, 74, 79
- **Lojas e mapa (2026-12-08)** — Nova secção "Onde comprar": tabela `lojas` (com 3 exemplos), página pública com mapa Leaflet + OpenStreetMap, distância em linha reta e ordenação por proximidade, gestão no painel e testes. → 80, 81, 82
- **Painel, logo e capa (2026-12-08 e 2026-12-09)** — Novo herói com foto vertical, logo KK em SVG (separador, rodapé e Sobre), nova foto de capa, cartões de coleção verticais, `?v=` nas fotos e no CSS, e página "Todas as peças" com pesquisa e filtro. → 83, 84, 85
