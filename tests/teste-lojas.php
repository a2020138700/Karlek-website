<?php
// Testes da secção Lojas. Correr com: php tests/teste-lojas.php
require __DIR__ . '/verificar.php';
require __DIR__ . '/../includes/funcoes.php';

// interpretar_coordenadas(): formatos aceites
verificar(interpretar_coordenadas('40.5373, -7.2675') === [40.5373, -7.2675], 'coordenadas no formato do Google Maps');
verificar(interpretar_coordenadas('40.5373,-7.2675') === [40.5373, -7.2675], 'coordenadas sem espaço depois da vírgula');
verificar(interpretar_coordenadas('  40.5 -7.2 ') === [40.5, -7.2], 'coordenadas separadas por espaço, com espaços nas pontas');
verificar(interpretar_coordenadas('-33.8688; 151.2093') === [-33.8688, 151.2093], 'ponto e vírgula e valores negativos');

// interpretar_coordenadas(): formatos recusados
verificar(interpretar_coordenadas('') === null, 'texto vazio é recusado');
verificar(interpretar_coordenadas('abc') === null, 'texto sem números é recusado');
verificar(interpretar_coordenadas('40.5373') === null, 'só um número é recusado');
verificar(interpretar_coordenadas('40.5, -7.2, 3') === null, 'três números são recusados');
verificar(interpretar_coordenadas('91, 0') === null, 'latitude acima de 90 é recusada');
verificar(interpretar_coordenadas('0, 181') === null, 'longitude acima de 180 é recusada');
verificar(interpretar_coordenadas('<script>, 1') === null, 'texto perigoso é recusado');

// Esquema: corre o ficheiro .sql inteiro numa base de dados em memória (não mexe em karlek.db).
$bd = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$bd->exec(file_get_contents(__DIR__ . '/../database/karlek-sqlite.sql'));
$total = (int) $bd->query('SELECT COUNT(*) FROM lojas')->fetchColumn();
verificar($total === 3, 'karlek-sqlite.sql cria a tabela lojas com 3 lojas de exemplo');
verificar((int) $bd->query("SELECT COUNT(*) FROM lojas WHERE nome LIKE '%(exemplo)%'")->fetchColumn() === 3, 'as lojas de exemplo estão marcadas como exemplo');

// As restrições da tabela recusam valores impossíveis.
function recusa(PDO $bd, string $sql): bool
{
    try {
        $bd->exec($sql);
        return false;
    } catch (PDOException $excecao) {
        return true;
    }
}
verificar(recusa($bd, "INSERT INTO lojas (nome, latitude, longitude) VALUES ('X', 95, 0)"), 'a base recusa latitude fora de -90..90');
verificar(recusa($bd, "INSERT INTO lojas (nome, latitude, longitude) VALUES ('X', 0, 200)"), 'a base recusa longitude fora de -180..180');
verificar(recusa($bd, "INSERT INTO lojas (nome, latitude, longitude, ativa) VALUES ('X', 0, 0, 5)"), 'a base recusa ativa diferente de 0 ou 1');
verificar(recusa($bd, 'INSERT INTO lojas (nome, latitude) VALUES (\'X\', 0)'), 'a base recusa loja sem longitude');

// karlek.db (a base real) já tem a tabela.
$real = new PDO('sqlite:' . __DIR__ . '/../database/karlek.db');
verificar((int) $real->query('SELECT COUNT(*) FROM lojas')->fetchColumn() >= 0, 'karlek.db tem a tabela lojas');

terminar_testes();
