<?php
// Envio seguro de imagens: valida, reconverte para WebP e guarda com nome aleatório.

// IMPORTANTE: incluir sempre com require_once (com require, uma segunda inclusão
// dá erro fatal "Cannot redeclare function").

const TAMANHO_MAXIMO = 5 * 1024 * 1024; // 5 MB
const LARGURA_MAXIMA = 1600;            // píxeis
const QUALIDADE_WEBP = 80;
const MAX_PIXEIS = 25000000;            // 25 megapíxeis (~100 MB no GD)
const DIMENSAO_MAXIMA = 8000;           // píxeis (largura ou altura): evita bombas de descompressão
const PASTAS_UPLOAD = ['pecas', 'colecoes'];

// Pasta uploads/ calculada a partir da localização deste ficheiro
define('RAIZ_UPLOADS', dirname(__DIR__, 2) . '/uploads/');

/** Converte $_FILES['campo'] (múltiplo ou simples) numa lista de ficheiros. */
function normalizar_ficheiros(array $campo): array
{
    if (!isset($campo['name'])) {
        return [];
    }
    if (!is_array($campo['name'])) {
        return [$campo];
    }
    $lista = [];
    foreach (array_keys($campo['name']) as $i) {
        $lista[] = [
            'name'     => $campo['name'][$i],
            'type'     => $campo['type'][$i],
            'tmp_name' => $campo['tmp_name'][$i],
            'error'    => $campo['error'][$i],
            'size'     => $campo['size'][$i],
        ];
    }
    return $lista;
}

/** Devolve null se a imagem for válida, ou a mensagem de erro em português. */
function validar_imagem(array $ficheiro, bool $verificar_envio = true): ?string
{
    $erro = $ficheiro['error'] ?? UPLOAD_ERR_NO_FILE;
    $tamanho = $ficheiro['size'] ?? 0;

    if ($erro === UPLOAD_ERR_INI_SIZE || $erro === UPLOAD_ERR_FORM_SIZE) {
        return 'Ficheiro demasiado grande (máx. 5 MB).';
    }
    if ($erro !== UPLOAD_ERR_OK) {
        return 'Erro no envio.';
    }
    if ($tamanho > TAMANHO_MAXIMO) {
        return 'Ficheiro demasiado grande (máx. 5 MB).';
    }
    $caminho = $ficheiro['tmp_name'] ?? '';
    if ($verificar_envio && !is_uploaded_file($caminho)) {
        return 'Erro no envio.';
    }

    // Tipo real do conteúdo (não confiar na extensão nem no tipo enviado pelo browser)
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($caminho);
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return 'Tipo de ficheiro não permitido.';
    }
    // Confirma que é mesmo uma imagem decodificável
    $dimensoes = @getimagesize($caminho);
    if ($dimensoes === false) {
        return 'Tipo de ficheiro não permitido.';
    }
    // Uma imagem pequena em bytes pode ter milhares de píxeis e esgotar a memória ao abrir
    if ($dimensoes[0] > DIMENSAO_MAXIMA || $dimensoes[1] > DIMENSAO_MAXIMA) {
        return 'Imagem com dimensões demasiado grandes (máx. 8000 px).';
    }
    if ($dimensoes[0] * $dimensoes[1] > MAX_PIXEIS) {
        return 'Imagem com demasiados píxeis (máx. 25 megapíxeis).';
    }
    return null;
}

/** Roda/vira a imagem GD conforme a orientação EXIF (3, 6 ou 8); outros valores são ignorados. */
function aplicar_orientacao_exif(GdImage $imagem, int $orientacao): GdImage
{
    // imagerotate roda no sentido contrário ao dos ponteiros do relógio
    $angulo = match ($orientacao) {
        3 => 180,
        6 => -90, // 90° no sentido dos ponteiros
        8 => 90,  // 90° no sentido contrário
        default => 0,
    };
    if ($angulo === 0) {
        return $imagem;
    }
    $rodada = imagerotate($imagem, $angulo, 0);
    return $rodada === false ? $imagem : $rodada;
}

/** Reconverte a imagem para WebP e guarda-a em uploads/$pasta/. Devolve o nome do ficheiro. */
function guardar_imagem_webp(string $caminho_origem, string $pasta): string
{
    if (!in_array($pasta, PASTAS_UPLOAD, true)) {
        throw new InvalidArgumentException('Pasta de upload inválida.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($caminho_origem);
    // @ evita avisos do GD com imagens corrompidas; tratamos o erro com a exceção abaixo
    $origem = match ($mime) {
        'image/jpeg' => @imagecreatefromjpeg($caminho_origem),
        'image/png'  => @imagecreatefrompng($caminho_origem),
        'image/webp' => @imagecreatefromwebp($caminho_origem),
        default      => false,
    };
    if ($origem === false) {
        throw new RuntimeException('Não foi possível ler a imagem (ficheiro corrompido ou não suportado).');
    }

    // Fotos de telemóvel: corrigir a rotação guardada nos metadados EXIF (só se a extensão existir)
    if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
        $exif = @exif_read_data($caminho_origem);
        if (is_array($exif) && isset($exif['Orientation'])) {
            $origem = aplicar_orientacao_exif($origem, (int) $exif['Orientation']);
        }
    }

    $largura = imagesx($origem);
    $altura = imagesy($origem);
    $nova_largura = min($largura, LARGURA_MAXIMA);
    $nova_altura = max(1, (int) round($altura * $nova_largura / $largura));

    // Tela nova com fundo champanhe (substitui a transparência)
    $destino = imagecreatetruecolor($nova_largura, $nova_altura);
    imagefill($destino, 0, 0, imagecolorallocate($destino, 0xf6, 0xf1, 0xea));
    imagecopyresampled($destino, $origem, 0, 0, 0, 0, $nova_largura, $nova_altura, $largura, $altura);

    $pasta_destino = RAIZ_UPLOADS . $pasta . '/';
    if (!is_dir($pasta_destino) && !mkdir($pasta_destino, 0755, true) && !is_dir($pasta_destino)) {
        throw new RuntimeException('Não foi possível criar a pasta de destino.');
    }

    $nome = bin2hex(random_bytes(16)) . '.webp';
    if (!@imagewebp($destino, $pasta_destino . $nome, QUALIDADE_WEBP)) {
        if (is_file($pasta_destino . $nome)) {
            unlink($pasta_destino . $nome); // não deixar ficheiro parcial
        }
        throw new RuntimeException('Não foi possível guardar a imagem.');
    }
    return $nome;
}

/** Apaga um ficheiro de uploads/$pasta/, recusando nomes com caminhos (../). */
function apagar_ficheiro_upload(string $pasta, string $ficheiro): void
{
    if (!in_array($pasta, PASTAS_UPLOAD, true) || $ficheiro === '' || basename($ficheiro) !== $ficheiro) {
        return;
    }
    $caminho = RAIZ_UPLOADS . $pasta . '/' . $ficheiro;
    if (is_file($caminho)) {
        unlink($caminho);
    }
}

/** True quando o pedido POST ultrapassou post_max_size (o PHP descarta $_POST e $_FILES). */
function pedido_excedeu_limite(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
        && empty($_POST)
        && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;
}
