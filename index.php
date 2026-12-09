<?php
require_once __DIR__ . '/includes/funcoes.php';
require_once __DIR__ . '/includes/ligacao.php';

// Primeira coleção publicada (pela ordem definida no painel).
$pedido = $pdo->prepare(
    "SELECT id, nome, estacao, foto_capa FROM colecoes
     WHERE estado = ? ORDER BY ordem ASC, criado_em DESC LIMIT 1"
);
$pedido->execute(['publicada']);
$colecao = $pedido->fetch() ?: null;

// Três primeiras peças dessa coleção, cada uma com a foto de capa (subconsulta).
$destaques = [];
if ($colecao) {
    $pedido = $pdo->prepare(
        "SELECT p.id, p.nome,
                (SELECT f.ficheiro FROM fotos f WHERE f.peca_id = p.id
                 ORDER BY f.e_capa DESC, f.ordem ASC, f.id ASC LIMIT 1) AS capa
         FROM pecas p
         WHERE p.colecao_id = ?
         ORDER BY p.ordem ASC, p.id ASC
         LIMIT 3"
    );
    $pedido->execute([$colecao['id']]);
    $destaques = $pedido->fetchAll();
}

$titulo_pagina     = 'Início';
$descricao_pagina  = 'Kärlek: moda feminina portuguesa. Elegância com alma portuguesa.';
$pagina_ativa      = 'inicio';
$precarregar_imagem = $colecao ? foto_url($colecao['foto_capa'], 'colecoes') : ''; // o herói é a maior imagem: descarrega-se logo
$topo_transparente = (bool) $colecao; // só há herói por baixo do topo se existir coleção
require __DIR__ . '/includes/topo.php';
?>
<?php if ($colecao): ?>
<section class="heroi" style="--capa: url('<?= e(foto_url($colecao['foto_capa'], 'colecoes')) ?>')">
    <img width="800" height="1200" src="<?= e(foto_url($colecao['foto_capa'], 'colecoes')) ?>" alt="Coleção <?= e($colecao['nome']) ?>" fetchpriority="high">
    <div class="heroi__texto">
        <span class="etiqueta"><?= e($colecao['estacao']) ?></span>
        <h1><?= e($colecao['nome']) ?></h1>
        <p>Elegância com alma portuguesa.</p>
        <a class="botao" href="<?= e(url('colecao.php?id=' . (int) $colecao['id'])) ?>">Descobrir coleção</a>
    </div>
</section>

<?php if ($destaques): ?>
<section class="seccao">
    <div class="titulo-seccao">
        <h2>Peças em destaque</h2>
        <a href="<?= e(url('colecao.php?id=' . (int) $colecao['id'])) ?>">Ver coleção</a>
    </div>
    <div class="grelha-destaque">
<?php foreach ($destaques as $peca): ?>
        <figure>
            <a href="<?= e(url('peca.php?id=' . (int) $peca['id'])) ?>">
                <img width="800" height="1200" src="<?= e(foto_url($peca['capa'])) ?>" alt="<?= e($peca['nome']) ?>" loading="lazy">
            </a>
            <figcaption><?= e($peca['nome']) ?><span><?= e($colecao['nome']) ?></span></figcaption>
        </figure>
<?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?php else: ?>
<section class="cabecalho-pagina">
    <span class="etiqueta">Kärlek</span>
    <h1>Elegância com alma portuguesa.</h1>
    <p>Novas coleções em breve.</p>
    <p><a class="botao botao--linha" href="<?= e(url('sobre.php')) ?>">Conhecer a Kärlek</a></p>
</section>
<?php endif; ?>

<section class="seccao faixa-sobre">
    <img class="monograma" src="<?= e(url('assets/img/logo-karlek.svg')) ?>" alt="" width="85" height="56">
    <span class="etiqueta">Sobre</span>
    <h2>Moda feminina com raízes no Soito</h2>
    <p>
        A Kärlek é uma marca portuguesa que nasce da paixão pela criação e pela elegância,
        valorizando a identidade de cada mulher.
    </p>
    <a class="botao botao--linha" href="<?= e(url('sobre.php')) ?>">Conhecer a marca</a>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
