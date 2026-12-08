<?php
// Lista de peças de uma coleção (?colecao=N) com capa, número de fotos e ações.
require_once __DIR__ . '/includes/so-admin.php';

$colecao_id = id_da_query('colecao');
$pedido = $pdo->prepare('SELECT id, nome FROM colecoes WHERE id = ?');
$pedido->execute([$colecao_id ?? 0]);
$colecao = $pedido->fetch();
if (!$colecao) {
    definir_flash('erro', 'Coleção não encontrada.');
    redirecionar('admin/colecoes.php');
}

// LEFT JOIN mantém as peças sem fotos; a capa é a foto com e_capa = 1.
$pedido = $pdo->prepare(
    'SELECT p.id, p.nome, COUNT(f.id) AS total, MAX(CASE WHEN f.e_capa = 1 THEN f.ficheiro END) AS capa
     FROM pecas p LEFT JOIN fotos f ON f.peca_id = p.id
     WHERE p.colecao_id = ?
     GROUP BY p.id, p.nome, p.ordem
     ORDER BY p.ordem, p.id'
);
$pedido->execute([$colecao['id']]);
$pecas = $pedido->fetchAll();

$titulo_pagina = 'Peças';
$menu_ativo = 'colecoes';
require __DIR__ . '/includes/topo-admin.php';
?>
        <div class="titulo">
            <div>
                <h1>Peças — <?= e($colecao['nome']) ?></h1>
                <p><a href="<?= e(url('admin/colecoes.php')) ?>">&larr; Voltar às coleções</a></p>
            </div>
            <a class="btn" href="<?= e(url('admin/peca-editar.php?colecao=' . (int) $colecao['id'])) ?>">+ Nova peça</a>
        </div>
<?php if (!$pecas): ?>
        <p class="vazio">Esta coleção ainda não tem peças. Crie a primeira.</p>
<?php else: ?>
        <div class="tabela-rolagem">
        <table class="tabela">
            <thead>
                <tr><th>Capa</th><th>Nome</th><th>Fotos</th><th>Ações</th></tr>
            </thead>
            <tbody>
<?php foreach ($pecas as $peca): ?>
                <tr>
                    <td><img src="<?= e(foto_url($peca['capa'], 'pecas')) ?>" alt=""></td>
                    <td><?= e($peca['nome']) ?></td>
                    <td><?= (int) $peca['total'] ?></td>
                    <td>
                        <div class="acoes">
                            <a class="btn btn--linha btn--pequeno" href="<?= e(url('admin/peca-editar.php?id=' . (int) $peca['id'])) ?>">Editar</a>
                            <a class="btn btn--linha btn--pequeno" href="<?= e(url('peca.php?id=' . (int) $peca['id'])) ?>">Ver no site</a>
                            <form method="post" action="<?= e(url('admin/peca-apagar.php')) ?>" data-confirmar="<?= e('Tem a certeza que quer apagar a peça "' . $peca['nome'] . '" e todas as suas fotografias?') ?>">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id" value="<?= (int) $peca['id'] ?>">
                                <button class="btn btn--perigo btn--pequeno" type="submit">Apagar</button>
                            </form>
                        </div>
                    </td>
                </tr>
<?php endforeach; ?>
            </tbody>
        </table>
        </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/rodape-admin.php'; ?>
