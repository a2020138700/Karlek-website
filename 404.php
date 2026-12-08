<?php
// Página de erro 404. Funciona incluída por mostrar_404() e acedida diretamente.
require_once __DIR__ . '/includes/funcoes.php';
http_response_code(404);
$titulo_pagina    = 'Página não encontrada';
$descricao_pagina = '';
$pagina_ativa     = '';
$topo_transparente = false;
require __DIR__ . '/includes/topo.php';
?>
<section class="cabecalho-pagina">
    <span class="etiqueta">Erro 404</span>
    <h1>Página não encontrada</h1>
    <p>A página que procura não existe ou foi movida.</p>
    <p class="espaco-acima"><a class="botao botao--escuro" href="<?= e(url('colecoes.php')) ?>">Ver coleções</a></p>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
