<?php
// Cria a ligação à base de dados SQLite em $pdo. A base é um único ficheiro (database/karlek.db).
require_once __DIR__ . '/config.php';

try {
    // Se o ficheiro não existir, o PDO criava uma base vazia sem avisar; por isso verifica-se antes.
    if (!is_file(DB_FICHEIRO)) {
        throw new PDOException('Ficheiro da base de dados não encontrado: ' . DB_FICHEIRO);
    }
    $pdo = new PDO(
        'sqlite:' . DB_FICHEIRO,
        null,
        null,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    // No SQLite as chaves estrangeiras vêm desligadas: sem isto o ON DELETE CASCADE não funciona.
    $pdo->exec('PRAGMA foreign_keys = ON');
} catch (PDOException $erro) {
    http_response_code(500);
    // O detalhe do erro pode revelar dados sensíveis: só em modo debug.
    echo MODO_DEBUG ? e_debug($erro->getMessage()) : 'Não foi possível ligar à base de dados.';
    exit;
}

function e_debug(string $mensagem): string
{
    return htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8');
}
