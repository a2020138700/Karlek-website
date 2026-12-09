# OBJECTIVE.md — Objetivo e âmbito do projeto

> Factos marcados com **"a confirmar pelo aluno"** não são conhecidos pelo assistente e
> não foram inventados. O aluno deve preenchê-los.

---

## 1. O que é

Website para a **Kärlek**, marca portuguesa de moda feminina sediada no Soito (Sabugal),
criada pela mãe do aluno. **Não é uma loja**: não vende nada, só mostra as coleções.

O site começou como site estático (HTML + CSS, uma página por vestido) e foi refeito
em **PHP + SQLite**, com um visual novo ("Editorial Champanhe") e um
**painel de administração** onde a dona da marca gere coleções, peças e fotografias.

## 2. Contexto escolar

- Disciplina: **Aplicações Web** · Docente: **Paulo Soares** · Aluno: **Pedro Soares de Marcos, nº 2020138700**
- Prazo de entrega: **a confirmar pelo aluno**
- Requisitos obrigatórios do professor: **o professor não deu enunciado**; o critério ficou
  livre, por isso o âmbito foi decidido pelo aluno.
- Critérios de avaliação: o professor avalia o **resultado** (o site). Na última apresentação
  o trabalho teve **2/4**: o professor achou o site "básico e feio" e espera mais de quem
  usa o Claude Code.
- Formato de entrega: **GitHub** — o professor clona o repositório
  e corre o site sozinho (a base SQLite já vem no projeto) (passos no `README.md`). **Apresentação ao vivo**, no portátil do aluno (Laragon).
- Trabalho individual ou em grupo: **individual** (confirmado pelo aluno).

## 3. Estado atual das funcionalidades

| Funcionalidade | Estado |
|---|---|
| Página inicial (herói, coleção em destaque) | ✅ Feita |
| Sobre Nós | ✅ Feita |
| Contactos (morada, mapa, Instagram) | ✅ Feita |
| Lista de coleções publicadas (`colecoes.php`) | ✅ Feita |
| Página de uma coleção com as suas peças (`colecao.php?id=N`) | ✅ Feita |
| Página de uma peça com galeria e lightbox (`peca.php?id=N`) | ✅ Feita |
| Página "Lojas" (`lojas.php`): mapa, lista e distância ao visitante | ✅ Feita (3 lojas de exemplo) |
| Página 404 própria; 404 para ids inválidos e coleções em rascunho | ✅ Feita |
| Visual "Editorial Champanhe", fontes locais, responsivo | ✅ Feita |
| Base de dados SQLite (1 coleção, 26 peças, 126 fotos) + `karlek.db` | ✅ Feita |
| Login de administrador seguro (hash, CSRF, limite de tentativas, expiração) | ✅ Feita |
| Painel: dashboard com contadores e atividade recente | ✅ Feita |
| Painel: criar / editar / publicar / apagar coleções | ✅ Feita |
| Painel: criar / editar / apagar peças | ✅ Feita |
| Painel: envio de várias fotos (WebP), escolher capa, apagar fotos | ✅ Feita |
| Painel: lista de todas as peças com pesquisa e filtro por coleção | ✅ Feita |
| Painel: alterar a palavra-passe | ✅ Feita |
| Painel: criar / editar / esconder / apagar lojas | ✅ Feita |
| README de instalação, testado numa cópia limpa | ✅ Feita |
| Testes automáticos (`tests/teste-*.php`) | ✅ Feitos e a passar |
| Caderno de estudo `APRENDIZAGEM.md` (85 entradas) | ✅ Feito |

## 4. Âmbito final (o que foi entregue)

- [x] Visual muito mais cuidado, coerente em todo o site e no painel.
- [x] Todo o site em PHP, com topo e rodapé partilhados (`require`).
- [x] Conteúdo em SQLite, gerido num painel com login seguro.
- [x] Estrutura de pastas organizada e fácil de explicar.
- [x] Funciona sem internet (fontes e scripts locais) e em ecrãs de telemóvel.
- [x] Instalável por outra pessoa a partir do GitHub (`README.md`).
- [x] Cada técnica explicada em `APRENDIZAGEM.md`.

## 5. Fora do âmbito

- Loja online: carrinho, preços, pagamentos, contas de clientes.
- Vários administradores / gestão de utilizadores (existe só um; `criar-admin.php` pode trocá-lo).
- Campos extra nas peças (tecido, cores, tamanhos, filtros).
- Editar as páginas "Sobre" e "Contactos" a partir do painel (o texto fica nos ficheiros).
- Várias línguas.
- Frameworks, Composer, npm, bibliotecas JavaScript ou fontes/scripts de serviços externos.

## 6. Definição de "terminado"

O projeto está pronto para entrega quando:

1. Todas as funcionalidades do §4 funcionam em `http://localhost/karlek/` (Laragon).
2. Não há erros de PHP nem páginas do painel acessíveis sem login.
3. Cada técnica/ferramenta usada está explicada em `APRENDIZAGEM.md`.
4. O aluno consegue explicar cada ficheiro sem ajuda.
5. Tudo está em commit no Git e o `README.md` está completo (endereço do repositório incluído).
