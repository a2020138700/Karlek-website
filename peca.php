<?php
require_once __DIR__ . '/includes/funcoes.php';
require_once __DIR__ . '/includes/ligacao.php';

$id = id_da_query();
if ($id === null) {
    mostrar_404();
}

// JOIN: a peça só existe para o público se a sua coleção estiver publicada.
$pedido = $pdo->prepare(
    "SELECT p.id, p.nome, p.descricao, p.colecao_id,
            c.nome AS colecao_nome, c.estacao AS colecao_estacao
     FROM pecas p
     JOIN colecoes c ON c.id = p.colecao_id
     WHERE p.id = ? AND c.estado = ?"
);
$pedido->execute([$id, 'publicada']);
$peca = $pedido->fetch();
if (!$peca) {
    mostrar_404();
}

$pedido = $pdo->prepare(
    "SELECT ficheiro FROM fotos WHERE peca_id = ?
     ORDER BY e_capa DESC, ordem ASC, id ASC"
);
$pedido->execute([$id]);
$fotos = $pedido->fetchAll(PDO::FETCH_COLUMN);

// Peça anterior e seguinte: ids da coleção pela ordem, e procura-se a posição desta.
$pedido = $pdo->prepare("SELECT id FROM pecas WHERE colecao_id = ? ORDER BY ordem ASC, id ASC");
$pedido->execute([$peca['colecao_id']]);
$ids = array_map('intval', $pedido->fetchAll(PDO::FETCH_COLUMN));
$posicao  = array_search((int) $peca['id'], $ids, true);
$anterior = $ids[$posicao - 1] ?? null;
$seguinte = $ids[$posicao + 1] ?? null;

// Botão de contacto: email se estiver configurado, senão Instagram.
$assunto = rawurlencode('Informações sobre ' . $peca['nome']);
$tem_email = EMAIL_CONTACTO !== '';

$titulo_pagina    = $peca['nome'];
$descricao_pagina = $peca['nome'] . ' — coleção ' . $peca['colecao_nome'] . ', Kärlek.';
$pagina_ativa     = 'colecoes';
require __DIR__ . '/includes/topo.php';
?>
<section class="detalhe-peca">
<?php if (count($fotos) > 1): ?>
    <div class="miniaturas">
<?php foreach ($fotos as $i => $ficheiro): ?>
        <button type="button" aria-label="Ver foto <?= $i + 1 ?> de <?= count($fotos) ?>">
            <img width="800" height="1200" src="<?= e(foto_url($ficheiro)) ?>" alt="<?= e($peca['nome']) ?>, foto <?= $i + 1 ?>"<?= $i === 0 ? ' class="ativa"' : ' loading="lazy"' ?>>
        </button>
<?php endforeach; ?>
    </div>
<?php else: ?>
    <div></div><!-- coluna vazia: mantém a grelha de 3 colunas sem miniaturas -->
<?php endif; ?>

    <div class="foto-grande">
<?php if ($fotos): ?>
        <button type="button" class="abrir-lightbox" aria-label="Ampliar foto de <?= e($peca['nome']) ?>">
            <img width="800" height="1200" src="<?= e(foto_url($fotos[0])) ?>" alt="<?= e($peca['nome']) ?>">
            <span class="lupa">⤢ ampliar</span>
        </button>
<?php else: ?>
        <img width="800" height="1200" class="sem-ampliar" src="<?= e(foto_url(null)) ?>" alt="<?= e($peca['nome']) ?>">
<?php endif; ?>
    </div>

    <div class="info-peca">
        <nav class="migalhas" aria-label="Localização">
            <a href="<?= e(url('colecoes.php')) ?>">Coleções</a> /
            <a href="<?= e(url('colecao.php?id=' . (int) $peca['colecao_id'])) ?>"><?= e($peca['colecao_nome']) ?></a> /
            <?= e($peca['nome']) ?>
        </nav>
        <span class="etiqueta"><?= e($peca['colecao_nome']) ?> · <?= e($peca['colecao_estacao']) ?></span>
        <h1><?= e($peca['nome']) ?></h1>
<?php if (trim((string) $peca['descricao']) !== ''): ?>
        <p><?= nl2br(e($peca['descricao'])) ?></p>
<?php endif; ?>
<?php if ($tem_email): ?>
        <a class="botao botao--escuro" href="mailto:<?= e(EMAIL_CONTACTO) ?>?subject=<?= e($assunto) ?>">Pedir informações</a>
        <a class="botao botao--linha" href="<?= e(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
<?php else: ?>
        <a class="botao botao--escuro" href="<?= e(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer">Pedir informações</a>
<?php endif; ?>
    </div>
</section>

<nav class="navegacao-pecas" aria-label="Outras peças da coleção">
<?php if ($anterior): ?>
    <a href="<?= e(url('peca.php?id=' . $anterior)) ?>">← Peça anterior</a>
<?php else: ?>
    <span></span>
<?php endif; ?>
    <a href="<?= e(url('colecao.php?id=' . (int) $peca['colecao_id'])) ?>">Voltar à coleção</a>
<?php if ($seguinte): ?>
    <a href="<?= e(url('peca.php?id=' . $seguinte)) ?>">Peça seguinte →</a>
<?php else: ?>
    <span></span>
<?php endif; ?>
</nav>

<?php if ($fotos): ?>
<div class="lightbox" role="dialog" aria-modal="true" aria-label="Fotos de <?= e($peca['nome']) ?>">
    <button type="button" class="lightbox__fechar" aria-label="Fechar">&times;</button>
<?php if (count($fotos) > 1): ?>
    <button type="button" class="lightbox__anterior" aria-label="Foto anterior">&#8249;</button>
    <button type="button" class="lightbox__seguinte" aria-label="Foto seguinte">&#8250;</button>
<?php endif; ?>
    <img width="800" height="1200" src="<?= e(foto_url($fotos[0])) ?>" alt="<?= e($peca['nome']) ?>">
</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/rodape.php'; ?>
