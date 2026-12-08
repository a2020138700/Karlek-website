<?php
// Testes de admin/includes/csrf.php. Correr com: php tests/teste-csrf.php
require __DIR__ . '/verificar.php';
require __DIR__ . '/../includes/funcoes.php';
require __DIR__ . '/../admin/includes/csrf.php';

$_SESSION = [];
$token = csrf_token();
verificar(strlen($token) === 64, 'csrf_token() tem 64 caracteres');
verificar(csrf_token() === $token, 'csrf_token() devolve o mesmo token na mesma sessão');
verificar(csrf_valido($token) === true, 'csrf_valido() aceita o token certo');
verificar(csrf_valido('x') === false, 'csrf_valido() recusa um token errado');
verificar(csrf_valido(null) === false, 'csrf_valido(null) recusa');
$campo = csrf_campo();
verificar(str_contains($campo, 'name="csrf"') && str_contains($campo, $token), 'csrf_campo() tem o nome e o token');

terminar_testes();
