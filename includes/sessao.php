<?php
// Sessão segura: cookie inacessível ao JavaScript e não enviado em pedidos de outros sites.

const TEMPO_SESSAO_SEGUNDOS = 1800; // 30 minutos sem atividade

function iniciar_sessao_segura(): void
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_set_cookie_params([
            'httponly' => true,   // o JavaScript não consegue ler o cookie (protege contra XSS)
            'samesite' => 'Lax',  // o browser não envia o cookie em pedidos POST vindos de outros sites
            'path' => '/',
        ]);
        ini_set('session.gc_maxlifetime', (string) TEMPO_SESSAO_SEGUNDOS); // o servidor guarda a sessão pelo menos 30 min
        session_start();
    }
}

// Chamar UMA vez, quando o login do administrador é aceite (Tarefa 8).
// Muda o identificador da sessão (evita fixação de sessão), marca o admin como autenticado,
// começa a contagem de inatividade e apaga o token CSRF para ser gerado um novo.
function iniciar_login_admin(int $id_admin): void
{
    iniciar_sessao_segura();
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
    $_SESSION['admin_id'] = $id_admin;
    $_SESSION['ultima_atividade'] = time();
    unset($_SESSION['csrf']);
}

// Termina a sessão: limpa os dados, expira o cookie no browser e destrói a sessão no servidor.
// Usada no logout e quando a sessão expira por inatividade.
function terminar_sessao_admin(): void
{
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        if (!headers_sent()) {
            $c = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => $c['path'],
                'domain' => $c['domain'],
                'secure' => $c['secure'],
                'httponly' => $c['httponly'],
                'samesite' => $c['samesite'],
            ]);
        }
        session_destroy();
    }
}
