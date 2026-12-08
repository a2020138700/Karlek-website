<?php
// Lista das lojas onde se vendem as peças, com ações.
require_once __DIR__ . '/includes/so-admin.php';

$lojas = $pdo->query('SELECT id, nome, morada, cidade, telefone, ativa FROM lojas ORDER BY cidade, nome')->fetchAll();

$titulo_pagina = 'Lojas';
$menu_ativo = 'lojas';
require __DIR__ . '/includes/topo-admin.php';
?>
        <div class="titulo">
            <div>
                <h1>Lojas</h1>
                <p>Onde se encontram as peças Kärlek (aparecem no mapa do site)</p>
            </div>
            <a class="btn" href="<?= e(url('admin/loja-editar.php')) ?>">+ Nova loja</a>
        </div>
<?php if (!$lojas): ?>
        <p class="vazio">Ainda não há lojas. Crie a primeira.</p>
<?php else: ?>
        <div class="tabela-rolagem">
        <table class="tabela">
            <thead>
                <tr><th>Nome</th><th>Morada</th><th>Cidade</th><th>Telefone</th><th>No site</th><th>Ações</th></tr>
            </thead>
            <tbody>
<?php foreach ($lojas as $loja): ?>
                <tr>
                    <td><?= e($loja['nome']) ?></td>
                    <td><?= e($loja['morada']) ?></td>
                    <td><?= e($loja['cidade']) ?></td>
                    <td><?= e($loja['telefone']) ?></td>
                    <td><span class="estado estado--<?= (int) $loja['ativa'] === 1 ? 'sim' : 'nao' ?>"><?= (int) $loja['ativa'] === 1 ? 'Visível' : 'Escondida' ?></span></td>
                    <td>
                        <div class="acoes">
                            <a class="btn btn--linha btn--pequeno" href="<?= e(url('admin/loja-editar.php?id=' . (int) $loja['id'])) ?>">Editar</a>
                            <form method="post" action="<?= e(url('admin/loja-apagar.php')) ?>" data-confirmar="<?= e('Tem a certeza que quer apagar a loja "' . $loja['nome'] . '"?') ?>">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id" value="<?= (int) $loja['id'] ?>">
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
