<?php
// Ferramenta de uso único (já executada): migrou os dados do SQLite antigo (karlek.db)
// para database/karlek.sql e copiou as fotos para uploads/. O karlek.db e a pasta Imagens/
// já não estão no repositório, por isso este script já não corre; fica como registo.
// Uso (histórico): php database/ferramentas/gerar-dados.php
if (PHP_SAPI !== 'cli') {
    exit('Só pode ser executado na linha de comandos.');
}

$raiz = dirname(__DIR__, 2);
$origem = new PDO('sqlite:' . $raiz . '/karlek.db', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// Escapa texto para um literal de MySQL (barra invertida e aspas simples).
function literal(string $texto): string
{
    return "'" . str_replace(["\\", "'"], ["\\\\", "\\'"], $texto) . "'";
}

@mkdir($raiz . '/uploads/pecas', 0777, true);
@mkdir($raiz . '/uploads/colecoes', 0777, true);

$descricaoColecao = 'Uma coleção inspirada na sofisticação urbana italiana, '
    . 'onde o conforto contemporâneo se encontra com a '
    . 'elegância da alfaiataria e a riqueza dos materiais nobres.';

copy($raiz . '/Imagens/DSC01810.webp', $raiz . '/uploads/colecoes/aura-urbana.webp');

$sql = file_get_contents(__DIR__ . '/../esquema.sql') . "\n-- Dados migrados\n";
$sql .= 'INSERT INTO colecoes (id, nome, estacao, descricao, foto_capa, estado, ordem) VALUES (1, '
    . literal('Aura Urbana') . ', ' . literal('Primavera / Verão 2027') . ', '
    . literal($descricaoColecao) . ', ' . literal('aura-urbana.webp') . ", 'publicada', 1);\n";

$vestidos = $origem->query('SELECT id, nome, descricao, imagem FROM vestidos ORDER BY id')->fetchAll();
$totalPecas = 0;
$totalFotos = 0;
$consultaFotos = $origem->prepare('SELECT imagem FROM imagens_vestido WHERE vestido_id = ? ORDER BY id');

foreach ($vestidos as $vestido) {
    $pecaId = (int) $vestido['id'];
    $sql .= 'INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES ('
        . $pecaId . ', 1, ' . literal((string) $vestido['nome']) . ', '
        . literal((string) $vestido['descricao']) . ', ' . $pecaId . ");\n";
    $totalPecas++;

    $consultaFotos->execute([$pecaId]);
    $imagens = array_column($consultaFotos->fetchAll(), 'imagem');

    // A capa é a foto igual a vestidos.imagem; se nenhuma igualar, a primeira.
    $indiceCapa = array_search($vestido['imagem'], $imagens, true);
    if ($indiceCapa === false) {
        $indiceCapa = 0;
    }

    foreach ($imagens as $i => $imagem) {
        $n = $i + 1;
        $ficheiro = "p{$pecaId}-{$n}.webp";
        copy($raiz . '/' . $imagem, $raiz . '/uploads/pecas/' . $ficheiro);
        $sql .= 'INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES ('
            . $pecaId . ', ' . literal($ficheiro) . ', ' . ($i === $indiceCapa ? 1 : 0) . ', ' . $n . ");\n";
        $totalFotos++;
    }
}

// Administrador de demonstração: só o hash vai para o SQL.
$hash = password_hash('Karlek-Demo-2027', PASSWORD_DEFAULT);
$sql .= 'INSERT INTO administradores (email, palavra_passe_hash) VALUES ('
    . literal('admin@karlek.pt') . ', ' . literal($hash) . ");\n";

// Escreve em UTF-8 sem BOM.
file_put_contents(__DIR__ . '/../karlek.sql', $sql);
echo "$totalPecas peças, $totalFotos fotos\n";
