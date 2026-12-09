<?php
require_once __DIR__ . '/includes/funcoes.php';
require_once __DIR__ . '/includes/ligacao.php';

$pedido = $pdo->prepare(
    "SELECT id, nome, estacao, foto_capa FROM colecoes
     WHERE estado = ? ORDER BY ordem ASC, criado_em DESC"
);
$pedido->execute(['publicada']);
$colecoes = $pedido->fetchAll();

$titulo_pagina    = 'Coleções';
$descricao_pagina = 'Todas as coleções Kärlek.';
$pagina_ativa     = 'colecoes';
require __DIR__ . '/includes/topo.php';
?>
<section class="cabecalho-pagina">
    <span class="etiqueta">Kärlek</span>
    <h1>Coleções</h1>
</section>
<?php if ($colecoes): ?>
<section class="lista-colecoes">
<?php foreach ($colecoes as $c): ?>
    <a class="cartao-colecao" href="<?= e(url('colecao.php?id=' . (int) $c['id'])) ?>">
        <img width="800" height="1200" src="<?= e(foto_url($c['foto_capa'], 'colecoes')) ?>" alt="Coleção <?= e($c['nome']) ?>" loading="lazy">
        <div class="cartao-colecao__texto">
            <span class="etiqueta"><?= e($c['estacao']) ?></span>
            <h2><?= e($c['nome']) ?></h2>
        </div>
    </a>
<?php endforeach; ?>
</section>
<?php else: ?>
<p class="vazio">Novas coleções em breve.</p>
<?php endif; ?>
<?php require __DIR__ . '/includes/rodape.php'; ?>
