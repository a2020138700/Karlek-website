<?php
// Só na linha de comandos: no browser não há nada para ver aqui (mesma proteção de criar-admin.php).
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Só pode ser executado na linha de comandos.');
}
// Mini-biblioteca de testes (sem frameworks): verificar() e terminar_testes().

$GLOBALS['falhas_testes'] = 0;

function verificar(bool $condicao, string $descricao): void
{
    if ($condicao) {
        echo "OK      $descricao\n";
    } else {
        echo "FALHOU  $descricao\n";
        $GLOBALS['falhas_testes']++;
    }
}

function terminar_testes(): never
{
    $falhas = $GLOBALS['falhas_testes'];
    echo $falhas === 0 ? "\nTodos os testes passaram.\n" : "\n$falhas teste(s) falharam.\n";
    exit($falhas === 0 ? 0 : 1);
}
