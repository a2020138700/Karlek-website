<?php
// Autenticação do administrador e limite de tentativas (contra força bruta).

const MAX_TENTATIVAS_LOGIN = 5;
const JANELA_LOGIN_MINUTOS = 15;
// Hash bcrypt (custo 12) de um texto qualquer; só serve para gastar o mesmo tempo.
const HASH_FALSO = '$2y$12$zKii0xAXYIrhYlpKhWXe9uTo5QCghip3vY8RpdHBZl8uH1ehGkHl.';

// Verdadeiro se este IP falhou 5 ou mais vezes nos últimos 15 minutos.
function login_bloqueado(PDO $pdo, string $ip): bool
{
    // O intervalo é calculado na BD (datetime('now', 'localtime')) para PHP e SQLite não discordarem na hora.
    $pedido = $pdo->prepare(
        "SELECT COUNT(*) FROM tentativas_login
         WHERE ip = ? AND criado_em > datetime('now', 'localtime', '-" . JANELA_LOGIN_MINUTOS . " minutes')"
    );
    $pedido->execute([$ip]);
    return (int) $pedido->fetchColumn() >= MAX_TENTATIVAS_LOGIN;
}

function registar_tentativa_falhada(PDO $pdo, string $ip, string $email): void
{
    $pedido = $pdo->prepare('INSERT INTO tentativas_login (ip, email) VALUES (?, ?)');
    $pedido->execute([$ip, mb_substr($email, 0, 190)]);
    // Limpeza: apaga tentativas com mais de 1 dia para a tabela não crescer sempre.
    $pdo->exec("DELETE FROM tentativas_login WHERE criado_em < datetime('now', 'localtime', '-1 day')");
}

// Chamar depois de um login com sucesso.
function limpar_tentativas(PDO $pdo, string $ip): void
{
    $pedido = $pdo->prepare('DELETE FROM tentativas_login WHERE ip = ?');
    $pedido->execute([$ip]);
}

// Devolve o id do administrador se as credenciais estiverem certas; senão null.
function verificar_credenciais(PDO $pdo, string $email, string $palavra_passe): ?int
{
    $pedido = $pdo->prepare('SELECT id, palavra_passe_hash FROM administradores WHERE email = ?');
    $pedido->execute([$email]);
    $admin = $pedido->fetch();
    // Se o email não existe, verifica na mesma contra um hash falso: o tempo de resposta
    // fica parecido e não se descobre que emails existem.
    $hash = $admin['palavra_passe_hash'] ?? HASH_FALSO;
    $certa = password_verify($palavra_passe, $hash);
    if (!$admin || !$certa) {
        return null;
    }
    return (int) $admin['id'];
}
