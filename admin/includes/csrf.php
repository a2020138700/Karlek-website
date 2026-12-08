<?php
// Proteção CSRF: cada formulário leva um token secreto que só o nosso site conhece.
// A sessão tem de estar iniciada (iniciar_sessao_segura()) antes de usar estas funções.

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32)); // 32 bytes aleatórios = 64 caracteres hex
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valido(?string $enviado): bool
{
    if ($enviado === null || empty($_SESSION['csrf'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf'], $enviado); // comparação em tempo constante
}

// Chamar no início de qualquer página que processa um formulário POST.
function csrf_verificar(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $enviado = $_POST['csrf'] ?? null;
        if (!is_string($enviado) || !csrf_valido($enviado)) {
            http_response_code(400);
            echo 'Pedido inválido. Volte atrás, atualize a página e tente de novo.';
            exit;
        }
    }
}
