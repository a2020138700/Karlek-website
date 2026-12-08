# DESIGN.md — Identidade visual da Kärlek ("Editorial Champanhe")

Referência para manter o aspeto do site consistente. O CSS está em `assets/css/base.css`
(fontes e paleta, partilhado com o admin) e `assets/css/site.css` (componentes do site público).
As páginas carregam `base.css` e depois `site.css`.

## 1. Personalidade

- Marca portuguesa de **moda feminina**, com raízes no Soito (Sabugal).
- Lema: **"Elegância com alma portuguesa."**
- Tom: editorial, sereno, sofisticado. **As fotografias são as protagonistas**; a interface fica
  em segundo plano, com muito espaço, texto pequeno em maiúsculas e detalhes a dourado.

## 2. Paleta (variáveis em `:root`)

| Variável | Cor | Uso |
|---|---|---|
| `--marfim` | `#f6f1ea` | fundo das páginas |
| `--marfim-escuro` | `#ece4d8` | linhas separadoras, fundos de fotos por carregar |
| `--texto` | `#2b2622` | texto, botão escuro, rodapé |
| `--suave` | `#6f655c` | texto secundário, parágrafos |
| `--dourado` | `#9a7b4f` | etiquetas, ligação ativa, detalhes |
| `--dourado-claro` | `#e5d3b3` | detalhes sobre fotos e fundos escuros |

## 3. Tipografia (fontes locais em `assets/fonts/`, licença OFL)

- **Títulos:** Cormorant Garamond, peso **300** (itálico 300/400 nos subtítulos). Variável `--fonte-titulo`.
- **Texto:** Jost, pesos 300, 400, 500. Variável `--fonte-texto`.
- **Etiquetas** (`.etiqueta`, menu, botões): 11–13px, `letter-spacing` 2–4px, maiúsculas.
- Tamanhos de título: herói 76px, página de coleção 66px, peça 54px, secção 48px (reduzem em ecrãs pequenos).
- Sem fontes externas: tudo servido localmente com `@font-face` e `font-display: swap`.

## 4. Componentes (nomes de classe, BEM simples: `bloco__elemento`, `bloco--variante`)

| Classe | Descrição |
|---|---|
| `.topo` / `.topo--transparente` | cabeçalho com logótipo e menu; a variante fica sobreposta ao herói, a branco, com logótipo invertido |
| `.menu`, `.menu a.ativo` | navegação; a ligação ativa tem linha dourada. Em mobile recebe `.aberto` para se mostrar |
| `.botao-menu` | botão hambúrguer (só aparece até 768px); usar `aria-expanded` |
| `.heroi`, `.heroi__texto` | foto a ecrã inteiro (100vh; 70vh em mobile) com gradiente e texto por cima |
| `.botao`, `.botao--escuro`, `.botao--linha` | botão com contorno claro (sobre fotos), preenchido escuro, contorno escuro |
| `.titulo-seccao` | título de secção com ligação "ver tudo" à direita |
| `.etiqueta` | texto pequeno, maiúsculo, dourado |
| `.seccao` | bloco com padding generoso |
| `.grelha-destaque` | 3 fotos de alturas diferentes (início) |
| `.cabecalho-pagina` | título centrado das páginas de lista |
| `.lista-colecoes`, `.cartao-colecao`, `.cartao-colecao__texto` | cartões de coleção com foto, gradiente e zoom ao passar o rato |
| `.cab-colecao`, `.cab-colecao__texto` | cabeçalho de uma coleção: texto + foto |
| `.grelha-pecas`, `.peca`, `.peca__foto` | grelha de peças (4/3/2/2 colunas), foto 3:4, `img.segunda` aparece ao passar o rato |
| `.detalhe-peca`, `.miniaturas` (`img.ativa`), `.foto-grande` (`.lupa`), `.info-peca` (`.migalhas`) | página de uma peça |
| `.navegacao-pecas` | peça anterior / voltar / seguinte |
| `.lightbox`, `.lightbox.aberta` | foto em ecrã inteiro (escondida por omissão) |
| `.faixa-sobre` | faixa centrada "Sobre" no fim da página inicial |
| `.sem-ampliar` | foto grande sem lightbox (peça sem fotos): cursor normal |
| `.texto-pagina` | coluna de texto das páginas Sobre e Contactos |
| `.texto-pagina--largo`, `.contactos-grelha`, `.contactos-info`, `.foto-pagina` | Contactos: container mais largo (1100px); informação à esquerda e foto 3:4 à direita; em mobile empilha (informação primeiro, foto depois) |
| `.rodape`, `.rodape__colunas`, `.rodape__base` | rodapé escuro em colunas |
| `.vazio` | mensagem de lista vazia |

## 5. Breakpoints

| Largura | Alterações |
|---|---|
| ≤ 1024px | grelha de peças a 3 colunas; margens laterais de 40px |
| ≤ 768px | menu hambúrguer; peças a 2 colunas; herói a 70vh; páginas de coleção/peça numa coluna |
| ≤ 480px | destaques e rodapé numa coluna; títulos mais pequenos; botões a toda a largura |

## 6. Regras de imagem

- Fotos em **WebP**, sempre com `alt`, e `loading="lazy"` (exceto a foto do herói).
- `object-fit: cover` para cortar sem deformar; `object-position: center 25–30%` para manter os rostos.
- Fotos de peças em proporção **3:4** (`aspect-ratio`), para a grelha não saltar ao carregar.
- `img { max-width: 100% }` global. Sem foto, usar `assets/img/sem-foto.svg`.
- Logótipo escuro em `assets/img/karlek-nome.png`; em fundos escuros usa-se `filter: invert(1)`.

## 7. Admin (`assets/css/admin.css`, gestão de coleções, peças e fotos)

| Classe | Uso |
|---|---|
| `.tabela-rolagem` | envolve uma `.tabela`; em ecrãs estreitos desliza para o lado (`overflow-x: auto`) |
| `.acoes` | linha de botões (Editar / Peças / Apagar) numa célula da tabela |
| `.btn--pequeno` | botão mais pequeno, para tabelas |
| `.capa-atual` | miniatura da capa atual no formulário de edição |
| `.form--largo` | painel de formulário com largura máxima de 640px |
| `.rotulo` | título pequeno em maiúsculas para um grupo (ex.: "Fotos atuais") |
| `.fotos` / `.foto` | grelha de 4 colunas com as fotos atuais da peça (3:4) |
| `.foto--capa` | contorno dourado na foto de capa; `.foto__etiqueta` é o selo "Capa" |
| `.foto__apagar` | botão ✕ no canto da foto |
| `.zona-upload` | caixa tracejada para arrastar ou escolher fotos (`.arrastar` quando se arrasta por cima) |
| `.previas` | grelha das pré-visualizações das fotos escolhidas, antes de guardar |
