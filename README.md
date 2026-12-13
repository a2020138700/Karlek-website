# Kärlek

Site de apresentação da marca de moda portuguesa **Kärlek**, com uma área de
administração onde a dona da marca gere as coleções, as peças e as fotografias.
Projeto escolar feito em PHP "puro", HTML, CSS e SQLite (sem frameworks).

**Disciplina:** Aplicações Web · **Docente:** Paulo Soares · **Trabalho individual**  
**Autor:** Pedro Soares de Marcos (nº 2020138700)  
**Repositório:** https://github.com/a2020138700/Karlek-website

## Uso de inteligência artificial

O código foi desenvolvido com a ajuda do **Claude Code** (assistente de IA da Anthropic).
O autor reviu, testou e estudou o código para o conseguir explicar e defender; as decisões
sobre o site (marca, fotografias, funcionalidades e aspeto) são do autor.

## Funcionalidades

**Site público**
- Página inicial, Sobre Nós e Contactos.
- Lojas: mapa com as lojas onde há peças Kärlek e distância até ao visitante.
- Lista de coleções e página de cada coleção com as suas peças.
- Página de cada peça com a galeria de fotografias.
- Página de erro 404 própria.

**Painel de administração** (`/admin/`)
- Início de sessão protegido (palavra-passe guardada só como hash, proteção CSRF,
  limite de tentativas falhadas).
- Painel inicial com resumo e atividade recente.
- Criar, editar, publicar/ocultar e apagar coleções.
- Criar, editar e apagar peças; enviar várias fotografias de uma vez
  (convertidas para WebP), escolher a capa e apagar fotos.
- Lista de todas as peças, com pesquisa por nome e filtro por coleção.
- Alterar a palavra-passe.

## Requisitos

- Windows com [Laragon](https://laragon.org/) (Apache e PHP 8.1 ou mais recente, com as extensões `gd` e `pdo_sqlite`).
  (O XAMPP também serve: usar `C:\xampp\htdocs` em vez de `C:\laragon\www`.)
- Git (para clonar) ou o projeto em ZIP.

## Instalação passo a passo

1. **Obter o projeto.** Clonar para dentro da pasta `www` do Laragon:
   ```
   cd C:\laragon\www
   git clone https://github.com/a2020138700/Karlek-website.git karlek
   ```
   (Se receber um ZIP, extrair para `C:\laragon\www\karlek`.
   A pasta pode ter outro nome, por exemplo `karlek-teste`; nesse caso o site
   abre em `http://localhost/<nome-da-pasta>/`.)

2. **Arrancar o Apache** no Laragon (botão *Iniciar tudo* / *Start All*; o MySQL não é preciso).
   O Laragon tem de estar a usar o **Apache** (menu *Preferências*), não o Nginx.

3. **Ativar a extensão GD do PHP** (necessária para enviar fotografias no painel):
   no Laragon, clicar com o botão direito no ícone > *PHP* > *Extensões* e confirmar que
   **gd** e **pdo_sqlite** estão marcadas (normalmente já estão). Se não estiverem, marcar
   e reiniciar o Apache. Sem a `gd` o site público funciona, mas o envio de fotografias no
   painel não; sem a `pdo_sqlite` o site não consegue ler a base de dados.

4. **A base de dados já vem no projeto.** É o ficheiro `database/karlek.db` (SQLite), com
   1 coleção, 26 peças, 126 fotografias e o administrador de demonstração. **Não é preciso
   importar nada.** A pasta `database` tem de ter permissão de escrita (por omissão, tem).
   Para ver ou editar os dados: abrir `database/karlek.db` no *DB Browser for SQLite*.

5. **Criar a configuração.** Copiar `includes\config.exemplo.php` para
   `includes\config.php`. Não é preciso alterar nada: aponta para `database/karlek.db`.

6. **Abrir o site:** `http://localhost/karlek/`

## Acesso ao painel de administração

Endereço: `http://localhost/karlek/admin/`

| | |
|---|---|
| Email | `admin@karlek.pt` |
| Palavra-passe | `Karlek-Demo-2027` |

Esta é uma conta de demonstração. **Depois de entrar, mudar a palavra-passe em
"Palavra-passe"** no menu do painel.

## Base de dados (SQLite)

A base de dados é um único ficheiro, `database/karlek.db`. O ficheiro `database/karlek-sqlite.sql`
tem o mesmo conteúdo em texto (esquema + dados): serve para recriar o `.db` (no DB Browser,
*Ficheiro > Importar > Base de dados a partir de ficheiro SQL*). Os ficheiros `esquema.sql` e
`karlek.sql` são a versão MySQL antiga e já não são usados.

## Testes

No terminal do Laragon, na pasta do projeto:

```
php tests/teste-funcoes.php
php tests/teste-csrf.php
php tests/teste-sessao.php
php tests/teste-upload.php
php tests/teste-lojas.php
```

Cada teste escreve as verificações que passaram/falharam e termina com um resumo.
O `teste-upload.php` precisa da extensão GD (passo 3).

## Estrutura de pastas

```
index.php, sobre.php, contactos.php   Páginas públicas
colecoes.php, colecao.php, peca.php   Coleções e peças (lidas da base de dados)
lojas.php                             Lojas: mapa (Leaflet + OpenStreetMap) e distância ao visitante
404.php                               Página de erro
admin/                                Painel de administração
  includes/                           Autenticação, CSRF, envio de imagens, topo/rodapé do painel
assets/                               css/, js/, fonts/ e img/ do site e do painel
includes/                             Ligação à BD, sessões, funções comuns, topo/rodapé, config
database/                             karlek.db (a base SQLite), karlek-sqlite.sql (o mesmo em texto), criar-admin.php;
                                      esquema.sql e karlek.sql são a versão MySQL antiga (já não usada)
  ferramentas/                        gerar-dados.php (migração do SQLite antigo; registo histórico, já não corre)
uploads/                              Fotografias carregadas (pecas/ e colecoes/)
tests/                                Testes automáticos em PHP (teste-*.php) e verificar.php (mini-biblioteca)
DESIGN.md, OBJECTIVE.md, APRENDIZAGEM.md   Design, objetivo e caderno de estudo
```

## Resolução de problemas

- **O mapa da página "Lojas" não aparece:** o mapa (Leaflet e OpenStreetMap) vem da internet. Sem ligação
  a página mostra só a lista de lojas. O resto do site funciona sem internet.

- **A página `uploads/...` dá erro 500 (as fotos não aparecem):** o Apache pode não
  permitir `Options` num `.htaccess` (`AllowOverride`). Abrir `uploads/.htaccess` e
  apagar a linha `Options -Indexes`.
- **Erro de ligação à base de dados:** confirmar que `database/karlek.db` existe, que
  `includes/config.php` existe e que a extensão `pdo_sqlite` está ativa (passo 3).
- **"attempt to write a readonly database" ao guardar:** o SQLite precisa de poder escrever no
  ficheiro `database/karlek.db` e na pasta `database` (clicar com o botão direito >
  Propriedades > desmarcar "Só de leitura").
- **Esqueci-me da palavra-passe do painel:** na pasta do projeto,
  `php database/criar-admin.php email palavra-passe` (no terminal do Laragon).
