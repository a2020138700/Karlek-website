<?php
// Topo comum às páginas do admin: abre o HTML, mostra a barra lateral e o flash.
// Antes de incluir, a página define $titulo_pagina e $menu_ativo ('dashboard'|'colecoes'|'pecas'|'lojas'|'palavra-passe').
// A página tem de ter incluído so-admin.php (sessão iniciada e funcoes.php/csrf.php carregados).
$titulo_pagina = $titulo_pagina ?? 'Painel';
$menu_ativo = $menu_ativo ?? '';

$itens_menu_admin = [
    'dashboard'     => ['Dashboard', 'admin/dashboard.php'],
    'colecoes'      => ['Coleções', 'admin/colecoes.php'],
    'pecas'         => ['Todas as peças', 'admin/todas-pecas.php'],
    'lojas'         => ['Lojas', 'admin/lojas.php'],
    'palavra-passe' => ['Palavra-passe', 'admin/palavra-passe.php'],
];
$flash = obter_flash();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($titulo_pagina) ?> | Administração Kärlek</title>
    <link rel="icon" type="image/svg+xml" href="<?= e(url('assets/img/favicon.svg')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body class="admin">
<div class="app">
    <aside class="lateral">
        <img src="<?= e(url('assets/img/karlek-nome.png')) ?>" alt="Kärlek">
        <nav aria-label="Menu do painel">
<?php foreach ($itens_menu_admin as $chave => [$texto, $destino]): ?>
            <a href="<?= e(url($destino)) ?>"<?= $menu_ativo === $chave ? ' class="ativo" aria-current="page"' : '' ?>><?= e($texto) ?></a>
<?php endforeach; ?>
        </nav>
        <div class="fim">
            <a href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener">Ver o site ↗</a>
            <form method="post" action="<?= e(url('admin/sair.php')) ?>">
                <?= csrf_campo() ?>
                <button type="submit" class="lateral__sair">Terminar sessão</button>
            </form>
        </div>
    </aside>
    <main class="conteudo">
<?php if ($flash): ?>
        <p class="flash flash--<?= e($flash['tipo']) ?>" role="status"><?= e($flash['mensagem']) ?></p>
<?php endif; ?>
