<?php
// Apagar uma loja (só por POST).
require_once __DIR__ . '/includes/so-admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método não permitido.');
}
csrf_verificar();

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$pedido = $pdo->prepare('SELECT nome FROM lojas WHERE id = ?');
$pedido->execute([$id === false ? 0 : $id]);
$loja = $pedido->fetch();
if (!$loja) {
    definir_flash('erro', 'Loja não encontrada.');
    redirecionar('admin/lojas.php');
}

$pdo->prepare('DELETE FROM lojas WHERE id = ?')->execute([$id]);

registar_atividade($pdo, 'Apagou loja "' . $loja['nome'] . '"');
definir_flash('sucesso', 'Loja apagada.');
redirecionar('admin/lojas.php');
