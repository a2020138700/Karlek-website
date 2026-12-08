<?php
// Funções auxiliares usadas em todo o site.

// Escapa texto para HTML (proteção contra XSS). Usar em TODO o output.
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

// Caminho absoluto a partir da raiz do site (funciona em /karlek/ e em /karlek/admin/).
function url(string $caminho = ''): string
{
    $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $base = rtrim($base, '/');
    if (str_ends_with($base, '/admin')) {
        $base = substr($base, 0, -strlen('/admin'));
    }
    return $base . '/' . ltrim($caminho, '/');
}

// URL de uma foto enviada; sem ficheiro, devolve a imagem por defeito.
function foto_url(?string $ficheiro, string $pasta = 'pecas'): string
{
    if ($ficheiro === null || $ficheiro === '') {
        return url('assets/img/sem-foto.svg');
    }
    return url('uploads/' . $pasta . '/' . $ficheiro);
}

// Lê ?id=N do endereço; devolve null se não for um inteiro positivo.
function id_da_query(string $nome = 'id'): ?int
{
    $id = filter_input(INPUT_GET, $nome, FILTER_VALIDATE_INT);
    return ($id === false || $id === null || $id <= 0) ? null : $id;
}

function redirecionar(string $caminho): never
{
    header('Location: ' . url($caminho));
    exit;
}

function mostrar_404(): never
{
    http_response_code(404);
    require __DIR__ . '/../404.php';
    exit;
}

// Garante que a sessão está iniciada (com as opções seguras de sessao.php).
function iniciar_sessao_se_preciso(): void
{
    // Delega em iniciar_sessao_segura() para o cookie ter sempre HttpOnly e SameSite.
    require_once __DIR__ . '/sessao.php';
    iniciar_sessao_segura();
}

// Mensagem de uma só utilização (guardada na sessão). $tipo: 'sucesso' ou 'erro'.
function definir_flash(string $tipo, string $mensagem): void
{
    iniciar_sessao_se_preciso();
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function obter_flash(): ?array
{
    iniciar_sessao_se_preciso();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// Regista uma ação do administrador na tabela de atividade.
function registar_atividade(PDO $pdo, string $descricao): void
{
    $pedido = $pdo->prepare('INSERT INTO atividade (descricao) VALUES (?)');
    $pedido->execute([$descricao]);
}
