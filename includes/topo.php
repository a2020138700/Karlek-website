<?php
// Topo comum a todas as páginas públicas.
// Antes de incluir, a página define: $titulo_pagina (obrigatório), $descricao_pagina (opcional),
// $pagina_ativa ('inicio'|'colecoes'|'lojas'|'sobre'|'contactos'|'') e $topo_transparente (bool, opcional).
require_once __DIR__ . '/funcoes.php';

$titulo_pagina      = $titulo_pagina ?? 'Kärlek';
$descricao_pagina   = $descricao_pagina ?? '';
$pagina_ativa       = $pagina_ativa ?? '';
$topo_transparente  = $topo_transparente ?? false;

$itens_menu = [
    'inicio'    => ['Início', 'index.php'],
    'colecoes'  => ['Coleções', 'colecoes.php'],
    'lojas'     => ['Lojas', 'lojas.php'],
    'sobre'     => ['Sobre', 'sobre.php'],
    'contactos' => ['Contactos', 'contactos.php'],
];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo_pagina) ?> | Kärlek</title>
<?php if ($descricao_pagina !== ''): ?>
    <meta name="description" content="<?= e($descricao_pagina) ?>">
<?php endif; ?>
<?php if (!empty($precarregar_imagem)): ?>
    <link rel="preload" as="image" href="<?= e($precarregar_imagem) ?>" fetchpriority="high">
<?php endif; ?>
    <link rel="icon" type="image/svg+xml" href="<?= e(url('assets/img/favicon.svg')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/base.css')) ?>?v=<?= (int) @filemtime(__DIR__ . '/../assets/css/base.css') ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/site.css')) ?>?v=<?= (int) @filemtime(__DIR__ . '/../assets/css/site.css') ?>">
</head>
<body>
<a class="saltar" href="#conteudo">Saltar para o conteúdo</a>
<header class="topo<?= $topo_transparente ? ' topo--transparente' : '' ?>">
    <a href="<?= e(url('index.php')) ?>"><img src="<?= e(url('assets/img/karlek-nome.png')) ?>" alt="Kärlek" width="330" height="110"></a>
    <button class="botao-menu" type="button" aria-expanded="false" aria-controls="menu-principal" aria-label="Abrir menu"><span></span></button>
    <nav class="menu" id="menu-principal" aria-label="Menu principal">
<?php foreach ($itens_menu as $chave => [$texto, $destino]): ?>
        <a href="<?= e(url($destino)) ?>"<?= $pagina_ativa === $chave ? ' class="ativo" aria-current="page"' : '' ?>><?= e($texto) ?></a>
<?php endforeach; ?>
    </nav>
</header>
<main id="conteudo">
