<?php
// Testes de admin/includes/upload.php. Correr com: php tests/teste-upload.php
require __DIR__ . '/verificar.php';
require_once __DIR__ . '/../admin/includes/upload.php';

$pasta_teste = __DIR__ . '/ficheiros';
if (!is_dir($pasta_teste)) {
    mkdir($pasta_teste, 0777, true);
}

// Gerar imagens de teste com GD
$jpg = $pasta_teste . '/grande.jpg';
$img = imagecreatetruecolor(3000, 2000);
imagefill($img, 0, 0, imagecolorallocate($img, 200, 80, 80));
imagejpeg($img, $jpg, 85);

$png = $pasta_teste . '/transparente.png';
$img = imagecreatetruecolor(400, 400);
imagealphablending($img, false);
imagesavealpha($img, true);
imagefill($img, 0, 0, imagecolorallocatealpha($img, 0, 0, 0, 127));
imagepng($img, $png);

$falso = $pasta_teste . '/falso.jpg';
file_put_contents($falso, '<?php echo 1;');

function ficheiro_de_teste(string $caminho, string $tipo, int $erro = UPLOAD_ERR_OK, ?int $tamanho = null): array
{
    return ['name' => basename($caminho), 'type' => $tipo, 'tmp_name' => $caminho,
            'error' => $erro, 'size' => $tamanho ?? (int) filesize($caminho)];
}

$criados = [];

try {

// JPG grande válido
$f = ficheiro_de_teste($jpg, 'image/jpeg');
verificar(validar_imagem($f, false) === null, 'JPG válido passa na validação');
$nome = guardar_imagem_webp($jpg, 'pecas');
$criados[] = 'pecas/' . $nome;
verificar(preg_match('/^[0-9a-f]{32}\.webp$/', $nome) === 1, 'nome aleatório de 32 hex + .webp');
$info = getimagesize(RAIZ_UPLOADS . 'pecas/' . $nome);
verificar($info !== false && $info[2] === IMAGETYPE_WEBP, 'o ficheiro guardado é WebP');
verificar($info !== false && $info[0] === 1600, 'largura reduzida para 1600');

// PNG transparente pequeno
$nome2 = guardar_imagem_webp($png, 'pecas');
$criados[] = 'pecas/' . $nome2;
$info2 = getimagesize(RAIZ_UPLOADS . 'pecas/' . $nome2);
verificar($info2 !== false && $info2[0] === 400, 'PNG pequeno mantém a largura 400');

// Fundo champanhe no PNG transparente (tolerância ±2 por canal, WebP tem perdas)
$im = imagecreatefromwebp(RAIZ_UPLOADS . 'pecas/' . $nome2);
$cor = imagecolorat($im, 200, 200);
$r = ($cor >> 16) & 0xFF; $g = ($cor >> 8) & 0xFF; $b = $cor & 0xFF;
verificar(abs($r - 0xf6) <= 2 && abs($g - 0xf1) <= 2 && abs($b - 0xea) <= 2, 'transparência do PNG fica com fundo #f6f1ea');

// Ficheiro falso
verificar(validar_imagem(ficheiro_de_teste($falso, 'image/jpeg'), false) === 'Tipo de ficheiro não permitido.', 'texto renomeado .jpg é rejeitado');

// Demasiado grande
verificar(validar_imagem(ficheiro_de_teste($jpg, 'image/jpeg', UPLOAD_ERR_OK, 6 * 1024 * 1024), false) === 'Ficheiro demasiado grande (máx. 5 MB).', 'ficheiro de 6 MB é rejeitado');

// Dimensões enormes (8001x1 cabe em poucos bytes)
$larga = $pasta_teste . '/larga.png';
imagepng(imagecreatetruecolor(8001, 1), $larga);
verificar(validar_imagem(ficheiro_de_teste($larga, 'image/png'), false) === 'Imagem com dimensões demasiado grandes (máx. 8000 px).', 'imagem com 8001 px de largura é rejeitada');

// Demasiados píxeis no total (6000x5000 = 30 MP, cada lado dentro do limite)
$mp = $pasta_teste . '/megapixeis.png';
imagepng(imagecreatetruecolor(6000, 5000), $mp);
verificar(validar_imagem(ficheiro_de_teste($mp, 'image/png'), false) === 'Imagem com demasiados píxeis (máx. 25 megapíxeis).', 'imagem de 30 megapíxeis é rejeitada');

// Erro de envio
verificar(validar_imagem(ficheiro_de_teste($jpg, 'image/jpeg', UPLOAD_ERR_PARTIAL), false) === 'Erro no envio.', 'UPLOAD_ERR_PARTIAL dá "Erro no envio."');

// Path traversal
file_put_contents(RAIZ_UPLOADS . 'teste-fora.txt', 'x');
apagar_ficheiro_upload('pecas', '../teste-fora.txt');
verificar(file_exists(RAIZ_UPLOADS . 'teste-fora.txt'), 'apagar_ficheiro_upload recusa ../');
unlink(RAIZ_UPLOADS . 'teste-fora.txt');

// apagar legítimo
apagar_ficheiro_upload('pecas', $nome2);
verificar(!file_exists(RAIZ_UPLOADS . 'pecas/' . $nome2), 'apagar_ficheiro_upload apaga nome válido');

// normalizar
$multi = ['name' => ['a.jpg', 'b.jpg'], 'type' => ['image/jpeg', 'image/jpeg'], 'tmp_name' => ['/t/a', '/t/b'],
          'error' => [0, 0], 'size' => [10, 20]];
$lista = normalizar_ficheiros($multi);
verificar(count($lista) === 2 && $lista[1]['name'] === 'b.jpg' && $lista[1]['size'] === 20, 'normalizar_ficheiros com 2 ficheiros');
$simples = ['name' => 'a.jpg', 'type' => 'image/jpeg', 'tmp_name' => '/t/a', 'error' => 0, 'size' => 10];
verificar(count(normalizar_ficheiros($simples)) === 1, 'normalizar_ficheiros aceita campo simples');

// pedido_excedeu_limite
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = [];
$_SERVER['CONTENT_LENGTH'] = '9999999';
verificar(pedido_excedeu_limite() === true, 'pedido_excedeu_limite deteta POST vazio com corpo');
$_SERVER['REQUEST_METHOD'] = 'GET';
verificar(pedido_excedeu_limite() === false, 'pedido_excedeu_limite falso em GET');


// Imagem corrompida: cabeçalho JPEG válido + lixo -> exceção sem avisos
$corrupta = $pasta_teste . '/corrupta.jpg';
file_put_contents($corrupta, "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00" . random_bytes(200));
$excecao = false;
ob_start();
try {
    $lixo = guardar_imagem_webp($corrupta, 'pecas');
    $criados[] = 'pecas/' . $lixo;
} catch (RuntimeException $e) {
    $excecao = true;
}
$saida = ob_get_clean();
verificar($excecao && $saida === '', 'imagem corrompida lança RuntimeException sem avisos');

// Pasta inválida
$invalida = false;
try {
    guardar_imagem_webp($jpg, 'outra');
} catch (InvalidArgumentException $e) {
    $invalida = true;
}
verificar($invalida, "pasta 'outra' lança InvalidArgumentException");

// Guardar em colecoes
$nome3 = guardar_imagem_webp($png, 'colecoes');
$criados[] = 'colecoes/' . $nome3;
verificar(is_file(RAIZ_UPLOADS . 'colecoes/' . $nome3), "guardar em 'colecoes' funciona");

// Imagem muito fina (altura arredondada nunca é 0)
$fina = $pasta_teste . '/fina.png';
imagepng(imagecreatetruecolor(3000, 1), $fina);
$nome4 = guardar_imagem_webp($fina, 'pecas');
$criados[] = 'pecas/' . $nome4;
$info4 = getimagesize(RAIZ_UPLOADS . 'pecas/' . $nome4);
verificar($info4 !== false && $info4[1] >= 1, 'imagem 3000x1 não rebenta (altura mínima 1)');

// Orientação EXIF: 6 = 90° no sentido dos ponteiros (2x1 passa a 1x2)
$base = imagecreatetruecolor(2, 1);
verificar(imagesx(aplicar_orientacao_exif($base, 6)) === 1 && imagesy(aplicar_orientacao_exif($base, 6)) === 2, 'EXIF 6 roda 90° (2x1 -> 1x2)');
verificar(imagesx(aplicar_orientacao_exif($base, 8)) === 1, 'EXIF 8 roda 90°');
verificar(imagesx(aplicar_orientacao_exif($base, 3)) === 2, 'EXIF 3 roda 180° (dimensões iguais)');
verificar(aplicar_orientacao_exif($base, 1) === $base, 'EXIF 1 não altera a imagem');

// Segunda inclusão com require_once é silenciosa
ob_start();
require_once __DIR__ . '/../admin/includes/upload.php';
$saida_inclusao = ob_get_clean();
verificar($saida_inclusao === '', 'require_once repetido de upload.php não dá erros');

} finally {
    // Limpeza (só o que o teste criou)
    foreach ($criados as $c) {
        @unlink(RAIZ_UPLOADS . $c);
    }
}
terminar_testes();
