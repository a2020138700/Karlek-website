<?php
// Dashboard: contadores, peças por coleção, últimas alterações e itens a precisar de atenção.
require_once __DIR__ . '/includes/so-admin.php';

// "hoje", "há 1 dia", "há N dias" a partir de uma data da base de dados.
function tempo_desde(?string $data): string
{
    if ($data === null) {
        return 'sem registos';
    }
    $dias = (int) floor((time() - strtotime($data)) / 86400);
    if ($dias <= 0) {
        return 'hoje';
    }
    return $dias === 1 ? 'há 1 dia' : 'há ' . $dias . ' dias';
}

// Contadores (uma linha por consulta; COUNT devolve sempre um número).
$total_colecoes = (int) $pdo->query('SELECT COUNT(*) FROM colecoes')->fetchColumn();
$colecoes_publicadas = (int) $pdo->query("SELECT COUNT(*) FROM colecoes WHERE estado = 'publicada'")->fetchColumn();
$total_pecas = (int) $pdo->query('SELECT COUNT(*) FROM pecas')->fetchColumn();
$total_fotos = (int) $pdo->query('SELECT COUNT(*) FROM fotos')->fetchColumn();
$ultima_alteracao = $pdo->query('SELECT MAX(criado_em) FROM atividade')->fetchColumn() ?: null;

// Peças por coleção: LEFT JOIN mantém as coleções sem peças (com 0).
$por_colecao = $pdo->query(
    'SELECT c.id, c.nome, COUNT(p.id) AS total
     FROM colecoes c LEFT JOIN pecas p ON p.colecao_id = c.id
     GROUP BY c.id, c.nome ORDER BY c.ordem, c.id'
)->fetchAll();
$maximo = 0;
foreach ($por_colecao as $linha) {
    $maximo = max($maximo, (int) $linha['total']);
}

$ultimas = $pdo->query('SELECT descricao, criado_em FROM atividade ORDER BY criado_em DESC, id DESC LIMIT 5')->fetchAll();

// A precisar de atenção
$sem_descricao = $pdo->query(
    "SELECT id, nome FROM pecas WHERE descricao IS NULL OR TRIM(descricao) = '' ORDER BY id LIMIT 5"
)->fetchAll();
$total_sem_descricao = (int) $pdo->query(
    "SELECT COUNT(*) FROM pecas WHERE descricao IS NULL OR TRIM(descricao) = ''"
)->fetchColumn();
$poucas_fotos = $pdo->query(
    'SELECT p.id, p.nome, COUNT(f.id) AS fotos
     FROM pecas p LEFT JOIN fotos f ON f.peca_id = p.id
     GROUP BY p.id, p.nome HAVING COUNT(f.id) <= 1 ORDER BY p.id LIMIT 5'
)->fetchAll();
$colecoes_vazias = $pdo->query(
    'SELECT c.id, c.nome FROM colecoes c LEFT JOIN pecas p ON p.colecao_id = c.id
     WHERE p.id IS NULL ORDER BY c.id'
)->fetchAll();

$titulo_pagina = 'Dashboard';
$menu_ativo = 'dashboard';
require __DIR__ . '/includes/topo-admin.php';
?>
        <div class="titulo">
            <div>
                <h1>Olá</h1>
                <p>Resumo do conteúdo do site</p>
            </div>
            <a class="btn" href="<?= e(url('admin/peca-editar.php')) ?>">+ Nova peça</a>
        </div>

        <div class="numeros">
            <div class="numero"><b><?= $total_colecoes ?></b><span>Coleções (<?= $colecoes_publicadas ?> <?= $colecoes_publicadas === 1 ? 'publicada' : 'publicadas' ?>)</span></div>
            <div class="numero"><b><?= $total_pecas ?></b><span>Peças</span></div>
            <div class="numero"><b><?= $total_fotos ?></b><span>Fotografias</span></div>
            <div class="numero"><b><?= e(tempo_desde($ultima_alteracao)) ?></b><span>Última alteração</span></div>
        </div>

        <div class="duas">
            <div class="painel">
                <h2>Peças por coleção</h2>
<?php if (!$por_colecao): ?>
                <p class="vazio">Ainda não há coleções.</p>
<?php endif; ?>
<?php foreach ($por_colecao as $linha): ?>
<?php $largura = $maximo > 0 ? round((int) $linha['total'] * 100 / $maximo) : 0; ?>
                <div class="barra">
                    <span><?= e($linha['nome']) ?></span>
                    <div><i style="width: <?= (int) $largura ?>%"></i></div>
                    <span><?= (int) $linha['total'] ?></span>
                </div>
<?php endforeach; ?>

                <h2 class="painel__seguinte">Últimas alterações</h2>
<?php if (!$ultimas): ?>
                <p class="vazio">Sem alterações registadas.</p>
<?php endif; ?>
<?php foreach ($ultimas as $linha): ?>
                <div class="alerta"><span><?= e($linha['descricao']) ?></span><span class="suave"><?= e(tempo_desde($linha['criado_em'])) ?></span></div>
<?php endforeach; ?>
            </div>

            <div class="painel">
                <h2>A precisar de atenção</h2>
<?php foreach ($sem_descricao as $peca): ?>
                <div class="alerta"><span>"<?= e($peca['nome']) ?>" sem descrição</span><a href="<?= e(url('admin/peca-editar.php?id=' . (int) $peca['id'])) ?>">Editar</a></div>
<?php endforeach; ?>
<?php if ($total_sem_descricao > count($sem_descricao)): ?>
                <p class="vazio">e mais <?= $total_sem_descricao - count($sem_descricao) ?> peças sem descrição.</p>
<?php endif; ?>
<?php foreach ($poucas_fotos as $peca): ?>
                <div class="alerta"><span>"<?= e($peca['nome']) ?>" com <?= (int) $peca['fotos'] === 0 ? 'nenhuma foto' : 'só 1 foto' ?></span><a href="<?= e(url('admin/peca-editar.php?id=' . (int) $peca['id'])) ?>">Editar</a></div>
<?php endforeach; ?>
<?php foreach ($colecoes_vazias as $colecao): ?>
                <div class="alerta"><span>"<?= e($colecao['nome']) ?>" está vazia</span><a href="<?= e(url('admin/pecas.php?colecao=' . (int) $colecao['id'])) ?>">Ver</a></div>
<?php endforeach; ?>
<?php if (!$sem_descricao && !$poucas_fotos && !$colecoes_vazias): ?>
                <p class="vazio">Está tudo em ordem.</p>
<?php endif; ?>
            </div>
        </div>
<?php require __DIR__ . '/includes/rodape-admin.php'; ?>
