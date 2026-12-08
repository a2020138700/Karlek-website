<?php
// Alterar a palavra-passe do administrador autenticado.
require_once __DIR__ . '/includes/so-admin.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $atual = (string) ($_POST['atual'] ?? '');
    $nova = (string) ($_POST['nova'] ?? '');
    $confirmar = (string) ($_POST['confirmar'] ?? '');

    $pedido = $pdo->prepare('SELECT palavra_passe_hash FROM administradores WHERE id = ?');
    $pedido->execute([$_SESSION['admin_id']]);
    $hash_atual = $pedido->fetchColumn();

    if (!is_string($hash_atual) || !password_verify($atual, $hash_atual)) {
        $erro = 'A palavra-passe atual está incorreta.';
    } elseif (mb_strlen($nova) < 10) {
        $erro = 'A nova palavra-passe deve ter pelo menos 10 caracteres.';
    } elseif ($nova !== $confirmar) {
        $erro = 'A confirmação não coincide com a nova palavra-passe.';
    } else {
        $atualizar = $pdo->prepare('UPDATE administradores SET palavra_passe_hash = ? WHERE id = ?');
        $atualizar->execute([password_hash($nova, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
        registar_atividade($pdo, 'Alterou a palavra-passe');
        definir_flash('sucesso', 'Palavra-passe alterada.');
        redirecionar('admin/palavra-passe.php');
    }
}

$titulo_pagina = 'Palavra-passe';
$menu_ativo = 'palavra-passe';
require __DIR__ . '/includes/topo-admin.php';
?>
        <div class="titulo">
            <div>
                <h1>Palavra-passe</h1>
                <p>Altere a palavra-passe de acesso ao painel.</p>
            </div>
        </div>
<?php if ($erro !== ''): ?>
        <p class="flash flash--erro" role="alert"><?= e($erro) ?></p>
<?php endif; ?>
        <div class="painel painel--estreito">
            <form method="post" class="form" action="<?= e(url('admin/palavra-passe.php')) ?>">
                <?= csrf_campo() ?>
                <label for="atual">Palavra-passe atual</label>
                <input type="password" id="atual" name="atual" autocomplete="current-password" required>
                <label for="nova">Nova palavra-passe (mínimo 10 caracteres)</label>
                <input type="password" id="nova" name="nova" autocomplete="new-password" minlength="10" required>
                <label for="confirmar">Confirmar nova palavra-passe</label>
                <input type="password" id="confirmar" name="confirmar" autocomplete="new-password" minlength="10" required>
                <button class="btn" type="submit">Guardar</button>
            </form>
        </div>
<?php require __DIR__ . '/includes/rodape-admin.php'; ?>
