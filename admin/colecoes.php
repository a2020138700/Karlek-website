<?php
// Lista de coleções com número de peças e ações.
require_once __DIR__ . '/includes/so-admin.php';

// LEFT JOIN mantém as coleções sem peças (total 0).
$colecoes = $pdo->query(
    'SELECT c.id, c.nome, c.estacao, c.foto_capa, c.estado, COUNT(p.id) AS total
     FROM colecoes c LEFT JOIN pecas p ON p.colecao_id = c.id
     GROUP BY c.id, c.nome, c.estacao, c.foto_capa, c.estado, c.ordem
     ORDER BY c.ordem, c.id'
)->fetchAll();

$titulo_pagina = 'Coleções';
$menu_ativo = 'colecoes';
require __DIR__ . '/includes/topo-admin.php';
?>
        <div class="titulo">
            <div>
                <h1>Coleções</h1>
                <p>Crie e organize as coleções do site</p>
            </div>
            <a class="btn" href="<?= e(url('admin/colecao-editar.php')) ?>">+ Nova coleção</a>
        </div>
<?php if (!$colecoes): ?>
        <p class="vazio">Ainda não há coleções. Crie a primeira.</p>
<?php else: ?>
        <div class="tabela-rolagem">
        <table class="tabela">
            <thead>
                <tr><th>Capa</th><th>Nome</th><th>Estação</th><th>Peças</th><th>Estado</th><th>Ações</th></tr>
            </thead>
            <tbody>
<?php foreach ($colecoes as $colecao): ?>
                <tr>
                    <td><img src="<?= e(foto_url($colecao['foto_capa'], 'colecoes')) ?>" alt=""></td>
                    <td><?= e($colecao['nome']) ?></td>
                    <td><?= e($colecao['estacao']) ?></td>
                    <td><?= (int) $colecao['total'] ?></td>
                    <td><span class="estado estado--<?= e($colecao['estado']) ?>"><?= $colecao['estado'] === 'publicada' ? 'Publicada' : 'Rascunho' ?></span></td>
                    <td>
                        <div class="acoes">
                            <a class="btn btn--linha btn--pequeno" href="<?= e(url('admin/colecao-editar.php?id=' . (int) $colecao['id'])) ?>">Editar</a>
                            <a class="btn btn--linha btn--pequeno" href="<?= e(url('admin/pecas.php?colecao=' . (int) $colecao['id'])) ?>">Peças</a>
                            <form method="post" action="<?= e(url('admin/colecao-apagar.php')) ?>" data-confirmar="<?= e('Tem a certeza que quer apagar a coleção "' . $colecao['nome'] . '" e todas as suas peças e fotografias?') ?>">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id" value="<?= (int) $colecao['id'] ?>">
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
