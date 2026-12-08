<?php
// Ações sobre uma foto (só por POST): "capa" (tornar capa) ou "apagar".
require_once __DIR__ . '/includes/so-admin.php';
require_once __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método não permitido.');
}
csrf_verificar();

$foto_id = filter_var($_POST['foto_id'] ?? '', FILTER_VALIDATE_INT);
$acao = $_POST['acao'] ?? '';

$pedido = $pdo->prepare(
    'SELECT f.id, f.peca_id, f.ficheiro, f.e_capa, p.nome
     FROM fotos f JOIN pecas p ON p.id = f.peca_id WHERE f.id = ?'
);
$pedido->execute([$foto_id === false ? 0 : $foto_id]);
$foto = $pedido->fetch();
if (!$foto || !in_array($acao, ['capa', 'apagar'], true)) {
    definir_flash('erro', 'Foto não encontrada.');
    redirecionar('admin/colecoes.php');
}
$peca_id = (int) $foto['peca_id'];

// Transação: ou todos os passos são gravados, ou nenhum (a peça nunca fica com 0 ou 2 capas por engano).
$pdo->beginTransaction();
try {
    if ($acao === 'capa') {
        $pdo->prepare('UPDATE fotos SET e_capa = 0 WHERE peca_id = ?')->execute([$peca_id]);
        $pdo->prepare('UPDATE fotos SET e_capa = 1 WHERE id = ?')->execute([$foto['id']]);
    } else {
        $pdo->prepare('DELETE FROM fotos WHERE id = ?')->execute([$foto['id']]);
        if ((int) $foto['e_capa'] === 1) {
            // Era a capa: a foto restante de menor ordem passa a capa.
            $pdo->prepare(
                'UPDATE fotos SET e_capa = 1 WHERE id = (
                     SELECT id FROM (SELECT id FROM fotos WHERE peca_id = ? ORDER BY ordem, id LIMIT 1) AS primeira
                 )'
            )->execute([$peca_id]);
        }
    }
    $pdo->commit();
} catch (Throwable $excecao) {
    $pdo->rollBack();
    throw $excecao;
}

if ($acao === 'apagar') {
    apagar_ficheiro_upload('pecas', $foto['ficheiro']); // só depois de a BD estar gravada
    registar_atividade($pdo, 'Apagou uma foto da peça "' . $foto['nome'] . '"');
    definir_flash('sucesso', 'Foto apagada.');
} else {
    registar_atividade($pdo, 'Mudou a capa da peça "' . $foto['nome'] . '"');
    definir_flash('sucesso', 'Capa atualizada.');
}
redirecionar('admin/peca-editar.php?id=' . $peca_id);
