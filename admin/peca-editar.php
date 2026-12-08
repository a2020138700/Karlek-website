<?php
// Criar (?colecao=N) ou editar (?id=N) uma peça e enviar várias fotos de uma vez.
require_once __DIR__ . '/includes/so-admin.php';
require_once __DIR__ . '/includes/upload.php';

$id = id_da_query('id');
$peca = ['nome' => '', 'descricao' => '', 'colecao_id' => id_da_query('colecao')];

if ($id !== null) {
    $pedido = $pdo->prepare('SELECT * FROM pecas WHERE id = ?');
    $pedido->execute([$id]);
    $existente = $pedido->fetch();
    if (!$existente) {
        definir_flash('erro', 'Peça não encontrada.');
        redirecionar('admin/colecoes.php');
    }
    $peca = $existente;
}

$colecoes = $pdo->query('SELECT id, nome FROM colecoes ORDER BY ordem, id')->fetchAll();
$ids_colecoes = array_map('intval', array_column($colecoes, 'id'));
if ($id === null && !in_array((int) $peca['colecao_id'], $ids_colecoes, true)) {
    definir_flash('erro', 'Coleção não encontrada.');
    redirecionar('admin/colecoes.php');
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pedido grande demais: o PHP descarta $_POST (e o CSRF falharia), por isso verifica-se primeiro.
    if (pedido_excedeu_limite()) {
        $erro = 'Os ficheiros são demasiado grandes no total (limite do servidor: ' . ini_get('post_max_size') . ').';
    } else {
        csrf_verificar();
        $peca['nome'] = trim((string) ($_POST['nome'] ?? ''));
        $peca['descricao'] = trim((string) ($_POST['descricao'] ?? ''));
        $colecao_enviada = filter_var($_POST['colecao_id'] ?? '', FILTER_VALIDATE_INT);
        $peca['colecao_id'] = $colecao_enviada === false ? 0 : $colecao_enviada;

        if (!in_array($peca['colecao_id'], $ids_colecoes, true)) {
            $erro = 'Escolha uma coleção válida.';
        } elseif ($peca['nome'] === '') {
            $erro = 'O nome é obrigatório.';
        } elseif (mb_strlen($peca['nome']) > 120) {
            $erro = 'O nome pode ter no máximo 120 caracteres.';
        }

        if ($erro === '') {
            // 1.º: validar e converter cada foto (ficheiros novos ainda sem ligação à BD).
            $guardadas = [];
            $recusadas = [];
            $enviados = 0;
            // try/catch Throwable à volta de tudo: qualquer falha apaga as fotos já guardadas (sem órfãos).
            try {
                foreach (normalizar_ficheiros($_FILES['fotos'] ?? []) as $ficheiro) {
                    if (($ficheiro['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                        continue; // campo vazio: nada escolhido
                    }
                    $enviados++;
                    $motivo = validar_imagem($ficheiro);
                    if ($motivo === null) {
                        try {
                            $guardadas[] = guardar_imagem_webp($ficheiro['tmp_name'], 'pecas');
                        } catch (RuntimeException $excecao) {
                            $motivo = $excecao->getMessage(); // foto má: recusa só esta
                        }
                    }
                    if ($motivo !== null) {
                        $recusadas[] = $ficheiro['name'] . ' — ' . $motivo;
                    }
                }
            } catch (Throwable $excecao) {
                foreach ($guardadas as $nome_ficheiro) {
                    apagar_ficheiro_upload('pecas', $nome_ficheiro);
                }
                throw $excecao;
            }
            // O PHP já cortou os ficheiros a mais (max_file_uploads) antes de o código correr, por isso
            // não se sabe quantos faltam: se chegou exatamente o máximo, avisa-se que pode ter havido cortes.
            $limite_ficheiros = (int) ini_get('max_file_uploads');
            $cortadas = $limite_ficheiros > 0 && $enviados >= $limite_ficheiros;
            // 2.º: tudo na BD dentro de uma transação; se falhar, apagam-se os ficheiros novos.
            $criar = $id === null;
            try {
                $pdo->beginTransaction();
                if ($criar) {
                    $maximo = $pdo->prepare('SELECT COALESCE(MAX(ordem), 0) FROM pecas WHERE colecao_id = ?');
                    $maximo->execute([$peca['colecao_id']]);
                    $pdo->prepare('INSERT INTO pecas (colecao_id, nome, descricao, ordem) VALUES (?, ?, ?, ?)')
                        ->execute([$peca['colecao_id'], $peca['nome'], $peca['descricao'], (int) $maximo->fetchColumn() + 1]);
                    $id = (int) $pdo->lastInsertId();
                } else {
                    $pdo->prepare('UPDATE pecas SET colecao_id = ?, nome = ?, descricao = ? WHERE id = ?')
                        ->execute([$peca['colecao_id'], $peca['nome'], $peca['descricao'], $id]);
                }

                $estado = $pdo->prepare('SELECT COALESCE(MAX(ordem), 0), COALESCE(MAX(e_capa), 0) FROM fotos WHERE peca_id = ?');
                $estado->execute([$id]);
                [$ordem, $tem_capa] = array_map('intval', $estado->fetch(PDO::FETCH_NUM));

                $inserir = $pdo->prepare('INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (?, ?, ?, ?)');
                foreach ($guardadas as $nome_ficheiro) {
                    $ordem++;
                    $e_capa = $tem_capa === 0 ? 1 : 0; // a primeira foto de uma peça sem capa fica capa
                    $tem_capa = 1;
                    $inserir->execute([$id, $nome_ficheiro, $e_capa, $ordem]);
                }
                $pdo->commit();
            } catch (Throwable $excecao) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                foreach ($guardadas as $nome_ficheiro) {
                    apagar_ficheiro_upload('pecas', $nome_ficheiro);
                }
                throw $excecao;
            }

            registar_atividade($pdo, ($criar ? 'Criou peça "' : 'Editou peça "') . $peca['nome'] . '"');
            if (!$enviados) {
                $mensagem = 'Peça guardada.';
            } else {
                $mensagem = !$guardadas ? 'Nenhuma foto guardada' : count($guardadas) . (count($guardadas) === 1 ? ' foto guardada' : ' fotos guardadas');
                if ($recusadas) {
                    $mensagem .= '; ' . count($recusadas) . (count($recusadas) === 1 ? ' recusada: ' : ' recusadas: ') . implode('; ', $recusadas);
                } else {
                    $mensagem .= '.'; // com recusas a mensagem termina no motivo, que já tem ponto
                }
            }
            if ($cortadas) {
                $mensagem .= ' Só se podem enviar ' . $limite_ficheiros . ' fotos de cada vez; se escolheu mais, as restantes foram ignoradas.';
            }
            definir_flash($recusadas ? 'erro' : 'sucesso', $mensagem);
            redirecionar('admin/peca-editar.php?id=' . $id); // POST-redirect-GET
        }
    }
}

// Fotos atuais (a capa vem primeiro).
$fotos = [];
if ($id !== null) {
    $pedido = $pdo->prepare('SELECT id, ficheiro, e_capa FROM fotos WHERE peca_id = ? ORDER BY e_capa DESC, ordem, id');
    $pedido->execute([$id]);
    $fotos = $pedido->fetchAll();
}

$titulo_pagina = $id === null ? 'Nova peça' : 'Editar peça';
$menu_ativo = 'colecoes';
require __DIR__ . '/includes/topo-admin.php';
?>
        <div class="titulo">
            <div>
                <h1><?= e($titulo_pagina) ?></h1>
                <p><a href="<?= e(url('admin/pecas.php?colecao=' . (int) $peca['colecao_id'])) ?>">&larr; Voltar às peças</a><?php if ($id !== null): ?> · <a href="<?= e(url('peca.php?id=' . $id)) ?>">Ver no site</a><?php endif; ?></p>
            </div>
        </div>
<?php if ($erro !== ''): ?>
        <p class="flash flash--erro" role="alert"><?= e($erro) ?></p>
<?php endif; ?>
        <div class="painel form--largo">
            <form method="post" class="form" enctype="multipart/form-data" action="<?= e(url('admin/peca-editar.php' . ($id !== null ? '?id=' . $id : '?colecao=' . (int) $peca['colecao_id']))) ?>">
                <?= csrf_campo() ?>
                <label for="colecao_id">Coleção</label>
                <select id="colecao_id" name="colecao_id">
<?php foreach ($colecoes as $colecao): ?>
                    <option value="<?= (int) $colecao['id'] ?>"<?= (int) $peca['colecao_id'] === (int) $colecao['id'] ? ' selected' : '' ?>><?= e($colecao['nome']) ?></option>
<?php endforeach; ?>
                </select>
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" maxlength="120" value="<?= e($peca['nome']) ?>" required>
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" rows="5"><?= e($peca['descricao']) ?></textarea>

<?php if ($fotos): ?>
                <span class="rotulo">Fotos atuais</span>
                <div class="fotos">
<?php foreach ($fotos as $foto): ?>
                    <div class="foto<?= (int) $foto['e_capa'] === 1 ? ' foto--capa' : '' ?>">
                        <img src="<?= e(foto_url($foto['ficheiro'], 'pecas')) ?>" alt="Foto da peça">
<?php if ((int) $foto['e_capa'] === 1): ?>
                        <span class="foto__etiqueta">Capa</span>
<?php endif; ?>
                        <button class="foto__apagar" type="submit" form="apagar-<?= (int) $foto['id'] ?>" title="Apagar foto" aria-label="Apagar foto">&times;</button>
<?php if ((int) $foto['e_capa'] !== 1): ?>
                        <button class="btn btn--linha btn--pequeno" type="submit" form="capa-<?= (int) $foto['id'] ?>">Tornar capa</button>
<?php endif; ?>
                    </div>
<?php endforeach; ?>
                </div>
<?php endif; ?>

                <label class="zona-upload" for="fotos">
                    Arrastar fotos para aqui ou <u>escolher ficheiros</u>
                    <small>JPG, PNG ou WebP · máx. 5 MB cada · máx. <?= (int) ini_get('max_file_uploads') ?> fotos por envio · convertidas para WebP automaticamente</small>
                    <input type="file" id="fotos" name="fotos[]" multiple accept="image/jpeg,image/png,image/webp">
                </label>
                <div class="previas" id="previas"></div>
                <button class="btn" type="submit">Guardar</button>
            </form>
<?php // Formulários das fotos: ficam fora do formulário principal (HTML não permite formulários dentro de formulários); os botões ligam-se por form="..." ?>
<?php foreach ($fotos as $foto): ?>
            <form id="capa-<?= (int) $foto['id'] ?>" method="post" action="<?= e(url('admin/foto-acao.php')) ?>">
                <?= csrf_campo() ?>
                <input type="hidden" name="foto_id" value="<?= (int) $foto['id'] ?>">
                <input type="hidden" name="acao" value="capa">
            </form>
            <form id="apagar-<?= (int) $foto['id'] ?>" method="post" action="<?= e(url('admin/foto-acao.php')) ?>" data-confirmar="Tem a certeza que quer apagar esta foto?">
                <?= csrf_campo() ?>
                <input type="hidden" name="foto_id" value="<?= (int) $foto['id'] ?>">
                <input type="hidden" name="acao" value="apagar">
            </form>
<?php endforeach; ?>
        </div>
<?php require __DIR__ . '/includes/rodape-admin.php'; ?>
