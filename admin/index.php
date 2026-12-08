<?php
// A raiz do painel leva sempre ao dashboard (que, sem sessão, reencaminha para o login).
require_once __DIR__ . '/../includes/funcoes.php';
redirecionar('admin/dashboard.php');
