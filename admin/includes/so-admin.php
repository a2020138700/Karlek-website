<?php
// Porteiro: incluir no início de TODAS as páginas do admin (exceto entrar.php).
require_once __DIR__ . '/../../includes/ligacao.php';
require_once __DIR__ . '/../../includes/funcoes.php';
require_once __DIR__ . '/../../includes/sessao.php';
require_once __DIR__ . '/csrf.php';

iniciar_sessao_segura();

if (empty($_SESSION['admin_id'])) {
    redirecionar('admin/entrar.php');
}

// Sessão expira ao fim de 30 minutos sem atividade.
if (time() - ($_SESSION['ultima_atividade'] ?? 0) > TEMPO_SESSAO_SEGUNDOS) {
    terminar_sessao_admin();
    redirecionar('admin/entrar.php?expirou=1');
}
$_SESSION['ultima_atividade'] = time();
