<?php
// Testes de includes/sessao.php (parte do estado; em CLI a sessão real não arranca). Correr com: php tests/teste-sessao.php
require __DIR__ . '/verificar.php';
require __DIR__ . '/../includes/sessao.php';

$_SESSION = ['csrf' => 'antigo', 'outro' => 1];
iniciar_login_admin(7);
verificar($_SESSION['admin_id'] === 7, 'iniciar_login_admin() guarda admin_id');
verificar(abs($_SESSION['ultima_atividade'] - time()) <= 2, 'iniciar_login_admin() define ultima_atividade');
verificar(!isset($_SESSION['csrf']), 'iniciar_login_admin() apaga o token CSRF');

terminar_sessao_admin();
verificar($_SESSION === [], 'terminar_sessao_admin() limpa $_SESSION');

terminar_testes();
