<?php
// Terminar sessão: só aceita POST com token CSRF (um simples link poderia ser acionado por outro site).
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/sessao.php';
require_once __DIR__ . '/includes/csrf.php';

iniciar_sessao_segura();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('admin/dashboard.php');
}
csrf_verificar();
terminar_sessao_admin();
redirecionar('admin/entrar.php');
