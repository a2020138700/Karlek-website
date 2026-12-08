<?php
// Login do administrador.
require_once __DIR__ . '/../includes/ligacao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/sessao.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/autenticacao.php';

iniciar_sessao_segura();

// Quem já entrou (e não expirou) vai direto ao dashboard.
if (!empty($_SESSION['admin_id']) && time() - ($_SESSION['ultima_atividade'] ?? 0) <= TEMPO_SESSAO_SEGUNDOS) {
    redirecionar('admin/dashboard.php');
}

$erro = '';
$email = '';
if (isset($_GET['expirou'])) {
    $erro = 'A sessão expirou por inatividade.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $email = trim((string) ($_POST['email'] ?? ''));
    $palavra_passe = (string) ($_POST['palavra_passe'] ?? '');
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';

    // Primeiro vê-se o bloqueio; só depois se verificam as credenciais.
    if (login_bloqueado($pdo, $ip)) {
        $erro = 'Demasiadas tentativas. Tente novamente dentro de 15 minutos.';
    } else {
        $id_admin = verificar_credenciais($pdo, $email, $palavra_passe);
        if ($id_admin !== null) {
            iniciar_login_admin($id_admin);
            limpar_tentativas($pdo, $ip);
            registar_atividade($pdo, 'Entrou no painel');
            redirecionar('admin/dashboard.php');
        }
        registar_tentativa_falhada($pdo, $ip, $email);
        $erro = 'Email ou palavra-passe incorretos.';
    }
}

// Fotografia ao lado do formulário: a capa da primeira coleção, se existir.
$capa = $pdo->query('SELECT foto_capa FROM colecoes WHERE foto_capa IS NOT NULL AND foto_capa <> \'\' ORDER BY ordem, id LIMIT 1')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Entrar | Administração Kärlek</title>
    <link rel="icon" type="image/svg+xml" href="<?= e(url('assets/img/favicon.svg')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body class="admin">
<div class="login<?= $capa ? '' : ' login--sem-foto' ?>">
<?php if ($capa): ?>
    <img src="<?= e(foto_url($capa, 'colecoes')) ?>" alt="">
<?php endif; ?>
    <form method="post" action="<?= e(url('admin/entrar.php')) ?>" class="form">
        <img src="<?= e(url('assets/img/karlek-nome.png')) ?>" alt="Kärlek" class="login__logo">
        <h1>Área de gestão</h1>
<?php if ($erro !== ''): ?>
        <p class="flash flash--erro" role="alert"><?= e($erro) ?></p>
<?php endif; ?>
        <?= csrf_campo() ?>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required>
        <label for="palavra_passe">Palavra-passe</label>
        <input type="password" id="palavra_passe" name="palavra_passe" autocomplete="current-password" required>
        <button class="btn" type="submit">Entrar</button>
        <a class="login__voltar" href="<?= e(url('index.php')) ?>">← Voltar ao site</a>
    </form>
</div>
</body>
</html>
