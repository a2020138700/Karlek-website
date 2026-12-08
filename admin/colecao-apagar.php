<?php
// Apagar uma coleção (só por POST). As peças e fotos saem da BD por ON DELETE CASCADE;
// os ficheiros no disco têm de ser apagados à mão antes.
require_once __DIR__ . '/includes/so-admin.php';
require_once __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método não permitido.');
}
csrf_verificar();

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$pedido = $pdo->prepare('SELECT nome, foto_capa FROM colecoes WHERE id = ?');
$pedido->execute([$id === false ? 0 : $id]);
$colecao = $pedido->fetch();
if (!$colecao) {
    definir_flash('erro', 'Coleção não encontrada.');
    redirecionar('admin/colecoes.php');
}

// Nomes das fotos de todas as peças da coleção (ler antes do DELETE, senão já não existem).
$fotos = $pdo->prepare(
    'SELECT f.ficheiro FROM fotos f JOIN pecas p ON p.id = f.peca_id WHERE p.colecao_id = ?'
);
$fotos->execute([$id]);
$ficheiros = $fotos->fetchAll(PDO::FETCH_COLUMN);

$pdo->prepare('DELETE FROM colecoes WHERE id = ?')->execute([$id]);

foreach ($ficheiros as $ficheiro) {
    apagar_ficheiro_upload('pecas', $ficheiro);
}
if (!empty($colecao['foto_capa'])) {
    apagar_ficheiro_upload('colecoes', $colecao['foto_capa']);
}

registar_atividade($pdo, 'Apagou coleção "' . $colecao['nome'] . '"');
definir_flash('sucesso', 'Coleção apagada.');
redirecionar('admin/colecoes.php');
