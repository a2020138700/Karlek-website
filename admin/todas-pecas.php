<?php
// Todas as peças de todas as coleções, com pesquisa por nome e filtro por coleção.
require_once __DIR__ . '/includes/so-admin.php';

// Os filtros vêm do endereço (?q=...&colecao=N). É só leitura, por isso usa GET e não precisa de CSRF.
$q = trim((string) ($_GET['q'] ?? ''));
$q = mb_substr($q, 0, 100);
$colecao_id = id_da_query('colecao');

$colecoes = $pdo->query('SELECT id, nome FROM colecoes ORDER BY ordem, id')->fetchAll();

// A consulta base é sempre a mesma; só se acrescentam condições (WHERE) quando há filtros.
$sql = 'SELECT p.id, p.nome, c.nome AS colecao, COUNT(f.id) AS total,
               MAX(CASE WHEN f.e_capa = 1 THEN f.ficheiro END) AS capa
        FROM pecas p
        JOIN colecoes c ON c.id = p.colecao_id
        LEFT JOIN fotos f ON f.peca_id = p.id';
$condicoes = [];
$valores = [];
if ($q !== '') {
    // addcslashes: um % ou _ escrito pelo utilizador é procurado como texto normal, não como "qualquer coisa".
    $condicoes[] = "p.nome LIKE ? ESCAPE '\\'";
    $valores[] = '%' . addcslashes($q, '%_\\') . '%';
}
if ($colecao_id !== null) {
    $condicoes[] = 'p.colecao_id = ?';
    $valores[] = $colecao_id;
}
if ($condicoes) {
    $sql .= ' WHERE ' . implode(' AND ', $condicoes);
}
$sql .= ' GROUP BY p.id, p.nome, c.nome, c.ordem, p.ordem ORDER BY c.ordem, p.ordem, p.id';

$pedido = $pdo->prepare($sql);
$pedido->execute($valores);
$pecas = $pedido->fetchAll();
$filtrado = $q !== '' || $colecao_id !== null;

$titulo_pagina = 'Todas as peças';
$menu_ativo = 'pecas';
require __DIR__ . '/includes/topo-admin.php';
?>
        <div class="titulo">
            <div>
                <h1>Todas as peças</h1>
                <p>Pesquise por nome ou escolha uma coleção</p>
            </div>
            <a class="btn" href="<?= e(url('admin/peca-editar.php')) ?>">+ Nova peça</a>
        </div>

        <form class="filtros" method="get" action="<?= e(url('admin/todas-pecas.php')) ?>">
            <div>
                <label for="q">Nome da peça</label>
                <input type="search" id="q" name="q" value="<?= e($q) ?>" maxlength="100" placeholder="Ex.: vestido">
            </div>
            <div>
                <label for="colecao">Coleção</label>
                <select id="colecao" name="colecao">
                    <option value="">Todas</option>
<?php foreach ($colecoes as $colecao): ?>
                    <option value="<?= (int) $colecao['id'] ?>"<?= $colecao_id === (int) $colecao['id'] ? ' selected' : '' ?>><?= e($colecao['nome']) ?></option>
<?php endforeach; ?>
                </select>
            </div>
            <button class="btn" type="submit">Filtrar</button>
<?php if ($filtrado): ?>
            <a class="btn btn--linha" href="<?= e(url('admin/todas-pecas.php')) ?>">Limpar</a>
<?php endif; ?>
        </form>

        <p class="ajuda ajuda--lista"><?= count($pecas) ?> <?= count($pecas) === 1 ? 'peça encontrada' : 'peças encontradas' ?></p>
<?php if (!$pecas): ?>
        <p class="vazio"><?= $filtrado ? 'Nenhuma peça corresponde a esta pesquisa.' : 'Ainda não há peças.' ?></p>
<?php else: ?>
        <div class="tabela-rolagem">
        <table class="tabela">
            <thead>
                <tr><th>Capa</th><th>Nome</th><th>Coleção</th><th>Fotos</th><th>Ações</th></tr>
            </thead>
            <tbody>
<?php foreach ($pecas as $peca): ?>
                <tr>
                    <td><img src="<?= e(foto_url($peca['capa'], 'pecas')) ?>" alt=""></td>
                    <td><?= e($peca['nome']) ?></td>
                    <td><?= e($peca['colecao']) ?></td>
                    <td><?= (int) $peca['total'] ?></td>
                    <td>
                        <div class="acoes">
                            <a class="btn btn--linha btn--pequeno" href="<?= e(url('admin/peca-editar.php?id=' . (int) $peca['id'])) ?>">Editar</a>
                            <a class="btn btn--linha btn--pequeno" href="<?= e(url('peca.php?id=' . (int) $peca['id'])) ?>">Ver no site</a>
                        </div>
                    </td>
                </tr>
<?php endforeach; ?>
            </tbody>
        </table>
        </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/rodape-admin.php'; ?>
