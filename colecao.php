<?php
require_once __DIR__ . '/includes/funcoes.php';
require_once __DIR__ . '/includes/ligacao.php';

$id = id_da_query();
if ($id === null) {
    mostrar_404();
}

$pedido = $pdo->prepare(
    "SELECT id, nome, estacao, descricao, foto_capa FROM colecoes
     WHERE id = ? AND estado = ?"
);
$pedido->execute([$id, 'publicada']);
$colecao = $pedido->fetch();
if (!$colecao) {
    mostrar_404();
}

// Peças da coleção com a foto de capa e a 2.ª foto (OFFSET 1) numa só consulta.
$pedido = $pdo->prepare(
    "SELECT p.id, p.nome,
            (SELECT f.ficheiro FROM fotos f WHERE f.peca_id = p.id
             ORDER BY f.e_capa DESC, f.ordem ASC, f.id ASC LIMIT 1) AS capa,
            (SELECT f.ficheiro FROM fotos f WHERE f.peca_id = p.id
             ORDER BY f.e_capa DESC, f.ordem ASC, f.id ASC LIMIT 1 OFFSET 1) AS segunda
     FROM pecas p
     WHERE p.colecao_id = ?
     ORDER BY p.ordem ASC, p.id ASC"
);
$pedido->execute([$id]);
$pecas = $pedido->fetchAll();

$titulo_pagina    = $colecao['nome'];
$descricao_pagina = 'Coleção ' . $colecao['nome'] . ' (' . $colecao['estacao'] . ') da Kärlek.';
$pagina_ativa     = 'colecoes';
require __DIR__ . '/includes/topo.php';
?>
<section class="cab-colecao">
    <img width="800" height="1200" src="<?= e(foto_url($colecao['foto_capa'], 'colecoes')) ?>" alt="Coleção <?= e($colecao['nome']) ?>">
    <div class="cab-colecao__texto">
        <span class="etiqueta"><?= e($colecao['estacao']) ?></span>
        <h1><?= e($colecao['nome']) ?></h1>
<?php if (trim((string) $colecao['descricao']) !== ''): ?>
        <p><?= nl2br(e($colecao['descricao'])) ?></p>
<?php endif; ?>
    </div>
</section>
<?php if ($pecas): ?>
<section class="grelha-pecas">
<?php foreach ($pecas as $peca): ?>
    <a class="peca" href="<?= e(url('peca.php?id=' . (int) $peca['id'])) ?>">
        <div class="peca__foto">
            <img width="800" height="1200" src="<?= e(foto_url($peca['capa'])) ?>" alt="<?= e($peca['nome']) ?>" loading="lazy">
<?php if ($peca['segunda'] !== null): ?>
            <img width="800" height="1200" class="segunda" src="<?= e(foto_url($peca['segunda'])) ?>" alt="<?= e($peca['nome']) ?>" loading="lazy">
<?php endif; ?>
        </div>
        <h2><?= e($peca['nome']) ?></h2>
    </a>
<?php endforeach; ?>
</section>
<?php else: ?>
<p class="vazio">Esta coleção ainda não tem peças.</p>
<?php endif; ?>
<?php require __DIR__ . '/includes/rodape.php'; ?>
