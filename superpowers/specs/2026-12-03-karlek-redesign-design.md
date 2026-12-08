# Design — Novo site Kärlek (PHP + MySQL + painel de administração)

Data: 2026-12-03 · Estado: **em aprovação**

## 1. Intenção e porquê

Site para mostrar as coleções da **Kärlek**, marca de moda feminina da mãe do aluno
(Soito, Sabugal). **Não é uma loja**: não vende nada, só mostra as coleções.

É um projeto escolar. Na última apresentação teve 2/4: o professor achou o site
**básico e feio** e espera mais de quem usa Claude Code. O professor avalia o
**resultado** (o site). Não deu enunciado, por isso o âmbito é decidido aqui.
O aluno tem de saber explicar tudo o que for feito (ver `CLAUDE.md` e `APRENDIZAGEM.md`).

## 2. Objetivos, não-objetivos e anti-objetivos

**Objetivos**
- Visual muito mais cuidado, no estilo **"Editorial Champanhe"** (mockups aprovados em
  `.superpowers/mockups/estilos.html` (opção A), `paginas-estilo-a.html` e `admin.html`).
- Todo o site em PHP, com topo e rodapé partilhados (`include`).
- Conteúdo em **MySQL** (XAMPP), gerido num **painel de administração** com login seguro.
- Estrutura de pastas organizada e fácil de explicar.
- Demonstrável na aula: site + phpMyAdmin a funcionar ao vivo.

**Não-objetivos**
- Loja, carrinho, preços, pagamentos, contas de clientes.
- Vários administradores / gestão de utilizadores.
- Campos extra nas peças (tecido, cores, tamanhos, tipo/filtros).
- Edição das páginas "Sobre" e "Contactos" a partir do painel (texto fica no ficheiro).
- Multilíngua.

**Anti-objetivos (seria um fracasso mesmo funcionando)**
- Código que o aluno não consegue explicar (frameworks, "magia", bibliotecas desnecessárias).
- Páginas de admin acessíveis sem login, ou falhas óbvias de segurança (SQL injection, XSS,
  upload de ficheiros PHP).
- Site que parte no ecrã do telemóvel.
- Depender de internet na aula (fontes/scripts externos).

## 3. Restrições

- **Stack:** PHP puro (8.x, o que vier com o XAMPP) + MySQL/MariaDB via **PDO**, HTML, CSS,
  JavaScript simples (sem bibliotecas). Sem Composer, sem npm, sem frameworks.
- **Ambiente:** XAMPP no Windows. **Ainda não está instalado** — passo do aluno antes da
  implementação. O projeto vai para `C:\xampp\htdocs\karlek` (ou pasta equivalente) e abre em
  `http://localhost/karlek/`. Todos os links devem funcionar dentro de uma subpasta
  (usar caminhos relativos ou uma constante `URL_BASE` em config).
- **Código e conteúdos em português de Portugal** (variáveis, tabelas, classes CSS, comentários).
- Regras de `CLAUDE.md`: cada técnica/ferramenta nova regista-se em `APRENDIZAGEM.md` na mesma tarefa.

## 3.1 Entrega

- **Apresentação:** ao vivo, no portátil do aluno (XAMPP).
- **Entrega:** por **GitHub**. O professor tem de conseguir clonar, importar e correr tudo
  sozinho. Por isso:
  - `uploads/` (todas as fotos) **vai para o Git**;
  - `database/karlek.sql` cria as tabelas **e** insere todos os dados (coleção, 26 peças,
    126 fotos) e **um administrador de demonstração** com palavra-passe documentada no README
    (com aviso para a mudar em "Alterar palavra-passe"). `criar-admin.php` continua disponível
    para definir outra;
  - `includes/config.exemplo.php` já vem com os valores padrão do XAMPP (`root`, sem palavra-passe,
    BD `karlek`); o README diz para o copiar para `config.php`;
  - `URL_BASE` deteta-se automaticamente ou funciona com caminhos relativos, para correr em
    `http://localhost/<qualquer-pasta>/`;
  - `README.md` com instalação passo a passo testada do zero.

## 4. Abordagens consideradas

**Base de dados**
| Opção | Prós | Contras | Decisão |
|---|---|---|---|
| **MySQL no XAMPP** | phpMyAdmin para mostrar ao vivo; padrão das aulas | instalar XAMPP; migrar dados | ✅ escolhida pelo aluno |
| SQLite (atual) | zero configuração | sem interface visual na aula; menos reconhecido | ❌ |

**Organização do código**
| Opção | Prós | Contras | Decisão |
|---|---|---|---|
| **A · uma página PHP por ecrã + includes** | simples de explicar; fácil dividir em frentes paralelas | alguma repetição de lógica | ✅ escolhida pelo aluno |
| B · mini-MVC com router | aspeto "profissional" | mais camadas para explicar; risco de confusão na defesa | ❌ |
| Laravel / framework | muito poder | código "mágico" que o aluno não domina | ❌ excluída |

## 5. Estrutura de pastas

```
/index.php            Início
/colecoes.php         Lista de coleções publicadas
/colecao.php?id=N     Uma coleção e as suas peças
/peca.php?id=N        Uma peça (galeria + descrição)
/sobre.php            Sobre Nós (conteúdo atual de sobre.html)
/contactos.php        Contactos (conteúdo atual de contactos.html)
/404.php              Página não encontrada

/includes/
  config.php          Credenciais BD, URL_BASE, email de contacto  (NÃO vai para o Git)
  config.exemplo.php  Modelo do config sem segredos (vai para o Git)
  ligacao.php         Cria o $pdo (único sítio com a ligação)
  funcoes.php         e() = htmlspecialchars, caminho de imagens, etc.
  topo.php            <head> + cabeçalho/menu (recebe $titulo_pagina)
  rodape.php          rodapé + </body>

/admin/
  entrar.php  sair.php  dashboard.php
  colecoes.php          lista + apagar
  colecao-editar.php    criar/editar coleção (sem ?id = criar)
  pecas.php?colecao=N   peças de uma coleção
  peca-editar.php       criar/editar peça + gerir fotos
  palavra-passe.php     alterar palavra-passe
  /includes/
    so-admin.php        bloqueia quem não tem sessão; timeout de inatividade
    topo-admin.php  rodape-admin.php   (layout com barra lateral)
    csrf.php            gerar/verificar token
    upload.php          validação e conversão de imagens

/assets/
  css/site.css  css/admin.css
  js/site.js    (miniaturas, lightbox, menu móvel)
  js/admin.js   (pré-visualização de upload, confirmar apagar)
  fonts/        Cormorant Garamond + Jost (ficheiros locais)
  img/          logo-karlek.png, karlek-nome.png, instagram.svg

/uploads/
  colecoes/  pecas/     fotos (as 126 atuais migram para cá)
  .htaccess             proíbe executar PHP nesta pasta

/database/
  karlek.sql            CREATE TABLE + dados atuais (importar no phpMyAdmin)
  criar-admin.php       script de linha de comandos para definir a palavra-passe inicial

/docs/                  specs e planos
```

A apagar no fim (substituídos): `index.html`, `sobre.html`, `contactos.html`, `vestido.php`,
`admin.php`, `ligacao.php`, `dados.sql`, `karlek.db`, `style.css`, `Imagens/`, pastas vazias
`css/`, `Nova pasta/`. `admin/config.php` antigo é substituído.

## 6. Base de dados (MySQL, InnoDB, utf8mb4)

```
administradores (id, email UNIQUE, palavra_passe_hash, criado_em)

colecoes (id, nome, estacao, descricao, foto_capa, estado ENUM('rascunho','publicada'),
          ordem INT, criado_em, atualizado_em)

pecas    (id, colecao_id FK → colecoes ON DELETE CASCADE, nome, descricao, ordem INT,
          criado_em, atualizado_em)

fotos    (id, peca_id FK → pecas ON DELETE CASCADE, ficheiro, e_capa TINYINT, ordem INT)

atividade      (id, descricao, criado_em)          -- "Editou peça X", para o dashboard
tentativas_login (id, ip, email, criado_em)        -- limitar ataques de força bruta
```

- Apagar uma coleção apaga as suas peças e fotos (cascade) **e os ficheiros no disco** (PHP).
- `estado = 'rascunho'` → não aparece no site público.
- Cada peça tem exatamente uma foto `e_capa = 1` (a primeira enviada, até ser mudada).

**Migração dos dados atuais:** coleção "Aura Urbana" (P/V 2027, publicada, descrição atual de
`colecoes.php`) com as 26 peças e 126 fotos que estão em `karlek.db`. Nomes mantêm-se
"Vestido 1…26" (o aluno renomeia no painel). A foto de capa de cada peça = a atual coluna
`vestidos.imagem`. Fotos copiadas de `Imagens/` para `uploads/pecas/`.
**Decisão de implementação:** 4 ficheiros de imagem são partilhados por mais de uma peça
(ex.: peças 3 e 16); a migração cria **uma cópia do ficheiro por linha de `fotos`**, para que
apagar uma foto numa peça nunca apague o ficheiro de outra.
**Decisão de implementação:** a capa da coleção "Aura Urbana" é `DSC01810.webp` (a foto de
destaque atual), com `object-position: center 25%` como no mockup.

**Ordenação (decisão de implementação):** `ordem` menor aparece primeiro. Listas ordenam por
`ordem ASC, criado_em DESC`; a coleção em destaque na página inicial é a primeira dessa ordem
entre as publicadas.

Nota: onde os mockups e este documento divergem ("Em breve", filtros por tipo, ficha
tecido/cores/tamanhos, menu "Utilizadores"), **vale este documento**.

## 7. Site público (mockup `paginas-estilo-a.html`)

- **Visual:** paleta marfim `#f6f1ea`, texto `#2b2622`, dourado `#9a7b4f` / `#e5d3b3`;
  títulos em Cormorant Garamond (light), texto em Jost; definidas como **variáveis CSS**.
  `DESIGN.md` é reescrito com esta identidade.
- **Início:** foto de capa a ecrã inteiro com o nome da coleção publicada mais recente
  (`ordem`, depois `criado_em`) + botão; secção "Peças em destaque" com as 3 primeiras peças
  dessa coleção; faixa curta "Sobre" com ligação.
- **Coleções:** cartões grandes por coleção publicada (capa, estação, nome), zoom suave no hover.
- **Coleção:** cabeçalho (estação, nome, descrição, capa) + grelha de 4 colunas das peças;
  no hover mostra a 2ª foto da peça (se existir).
- **Peça:** miniaturas → trocam a foto grande; clicar abre **lightbox** (ecrã inteiro, setas,
  Esc para fechar); nome + descrição; botão **"Pedir informações"** → `mailto:` com assunto
  "Informações sobre <peça>" se houver `EMAIL_CONTACTO` em config, senão abre o Instagram;
  ligações peça anterior / seguinte / voltar à coleção.
- **Sobre / Contactos:** o texto atual, reformatado no novo estilo.
- **Comum:** cabeçalho com menu (item ativo sublinhado a dourado), menu "hambúrguer" em
  telemóvel, rodapé de 4 colunas; todas as imagens fora do primeiro ecrã com `loading="lazy"`
  e `alt`; `<title>` e `meta description` por página; responsivo (1 coluna em telemóvel).
- `?id` inválido ou coleção em rascunho → página 404 com código HTTP 404.

## 8. Painel de administração (mockup `admin.html`)

- **Layout:** barra lateral escura (Dashboard, Coleções, Palavra-passe, Ver o site, Terminar sessão).
- **Entrar:** email + palavra-passe; mensagens de erro genéricas.
- **Dashboard:** contadores (coleções e quantas publicadas, peças, fotos, última alteração);
  barras CSS "peças por coleção"; últimas 5 entradas de `atividade`; "a precisar de atenção"
  (peças sem descrição, peças com só 1 foto, coleções vazias) com ligações.
- **Coleções:** tabela (capa, nome, estação, nº peças, estado, ações Editar / Peças / Apagar);
  formulário de criar/editar (nome, estação, descrição, foto de capa, estado, ordem).
- **Peças de uma coleção:** tabela + "Nova peça".
- **Editar peça:** coleção, nome, descrição; grelha de fotos com marcar capa e apagar;
  envio de várias fotos de uma vez (input `multiple` + arrastar e largar com pré-visualização).
- Apagar pede confirmação; ações bem-sucedidas mostram mensagem ("Peça guardada") via sessão (flash).
- Cada criar/editar/apagar escreve uma linha em `atividade`.

## 9. Segurança

| Ameaça | Medida |
|---|---|
| SQL injection | só `prepare`/`execute` com parâmetros |
| XSS | toda a saída passa por `e()` (htmlspecialchars) |
| Palavra-passe roubada | só `password_hash` na BD (nunca a palavra-passe em texto no código); admin de demonstração no `karlek.sql` (só o hash) com palavra-passe indicada no README para o professor; mudar em "Alterar palavra-passe" ou com `database/criar-admin.php` |
| Força bruta | após 5 falhas em 15 min do mesmo IP → bloqueio temporário (`tentativas_login`) |
| Roubo/fixação de sessão | `session_regenerate_id` no login; cookie `HttpOnly` + `SameSite=Lax`; timeout 30 min de inatividade |
| CSRF | token em sessão em todos os formulários POST do admin; apagar só por POST |
| Acesso sem login | `require 'includes/so-admin.php'` no topo de todas as páginas admin |
| Upload malicioso | verificar erro, tamanho (≤ 5 MB), tipo real (`finfo` + `getimagesize`, só JPG/PNG/WebP); **reconverter com GD para WebP** (máx. 1600 px de largura, qualidade ~80) com nome aleatório; `.htaccess` em `/uploads` sem execução de PHP |
| Segredos no Git | `includes/config.php` no `.gitignore`; existe `config.exemplo.php` |
| Erros a expor detalhes | em produção mostrar mensagem genérica; detalhes só com `MODO_DEBUG` |

## 10. Documentação e aprendizagem

- `CLAUDE.md`, `DESIGN.md`, `OBJECTIVE.md` atualizados para a nova estrutura, stack (MySQL/XAMPP)
  e identidade visual.
- `APRENDIZAGEM.md`: cada tarefa acrescenta as suas entradas (ex.: includes, CSRF, upload com GD,
  lightbox em JS, variáveis CSS, fontes locais, ENUM/FK/CASCADE, flash messages, `.htaccess`).
- `README.md` com instalação passo a passo (XAMPP → copiar pasta → importar `karlek.sql` →
  `config.php` → criar admin → abrir site).

## 11. Verificação

Sem framework de testes (evitar dependências). Cada tarefa verifica-se com:
`php -l` nos ficheiros alterados, abrir as páginas no browser (desktop e largura de telemóvel),
e uma checklist final: todas as páginas públicas, CRUD completo no admin, upload de fotos,
acesso a `/admin/*` sem sessão redireciona para login, CSRF inválido é rejeitado,
upload de `.php` disfarçado é rejeitado, 404 em ids inválidos.

## 12. Execução

Implementação dividida em frentes paralelas por agentes (ver plano), por exemplo:
base de dados + migração · includes/estilo/site público · painel admin · documentação.
O aluno instala o XAMPP antes. As fontes (Cormorant Garamond, Jost — licença livre OFL)
são descarregadas do Google Fonts para `assets/fonts/` com autorização do aluno.

## 13. Deixado ao critério de quem implementa

Nomes exatos de funções auxiliares, detalhes de espaçamento CSS fiéis aos mockups,
textos de mensagens de sucesso/erro, ícones simples em SVG inline, ordem das tarefas
dentro de cada frente.
