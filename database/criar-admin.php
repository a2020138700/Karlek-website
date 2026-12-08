<?php
// Cria ou atualiza um administrador. Uso: php criar-admin.php email palavra-passe
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Só pode ser executado na linha de comandos.');
}
if ($argc !== 3) {
    exit("Uso: php criar-admin.php email palavra-passe\n");
}

require_once __DIR__ . '/../includes/ligacao.php';

[, $email, $palavraPasse] = $argv;
$hash = password_hash($palavraPasse, PASSWORD_DEFAULT);

$consulta = $pdo->prepare('SELECT id FROM administradores WHERE email = ?');
$consulta->execute([$email]);

if ($consulta->fetch()) {
    $pdo->prepare('UPDATE administradores SET palavra_passe_hash = ? WHERE email = ?')
        ->execute([$hash, $email]);
    echo "Palavra-passe de $email atualizada.\n";
} else {
    $pdo->prepare('INSERT INTO administradores (email, palavra_passe_hash) VALUES (?, ?)')
        ->execute([$email, $hash]);
    echo "Administrador $email criado.\n";
}
