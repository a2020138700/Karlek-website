<?php
// Apagar uma peça (só por POST). As fotos saem da BD por ON DELETE CASCADE;
// os ficheiros no disco apagam-se depois da linha.
require_once __DIR__ . '/includes/so-admin.php';
require_once __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método não permitido.');
}
csrf_verificar();

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$pedido = $pdo->prepare('SELECT nome, colecao_id FROM pecas WHERE id = ?');
$pedido->execute([$id === false ? 0 : $id]);
$peca = $pedido->fetch();
if (!$peca) {
    definir_flash('erro', 'Peça não encontrada.');
    redirecionar('admin/colecoes.php');
}

// Nomes das fotos (ler antes do DELETE, senão já não existem).
$fotos = $pdo->prepare('SELECT ficheiro FROM fotos WHERE peca_id = ?');
$fotos->execute([$id]);
$ficheiros = $fotos->fetchAll(PDO::FETCH_COLUMN);

$pdo->prepare('DELETE FROM pecas WHERE id = ?')->execute([$id]);

foreach ($ficheiros as $ficheiro) {
    apagar_ficheiro_upload('pecas', $ficheiro);
}

registar_atividade($pdo, 'Apagou peça "' . $peca['nome'] . '"');
definir_flash('sucesso', 'Peça apagada.');
redirecionar('admin/pecas.php?colecao=' . (int) $peca['colecao_id']);
