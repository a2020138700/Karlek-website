<?php
// Criar (sem ?id) ou editar (com ?id) uma coleção: o mesmo formulário serve os dois casos.
require_once __DIR__ . '/includes/so-admin.php';
require_once __DIR__ . '/includes/upload.php';

$id = id_da_query('id');
$colecao = ['nome' => '', 'estacao' => '', 'descricao' => '', 'estado' => 'rascunho', 'ordem' => 0, 'foto_capa' => null];

if ($id !== null) {
    $pedido = $pdo->prepare('SELECT * FROM colecoes WHERE id = ?');
    $pedido->execute([$id]);
    $existente = $pedido->fetch();
    if (!$existente) {
        definir_flash('erro', 'Coleção não encontrada.');
        redirecionar('admin/colecoes.php');
    }
    $colecao = $existente;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pedido grande demais: o PHP descarta $_POST (e o CSRF falharia), por isso verifica-se primeiro.
    if (pedido_excedeu_limite()) {
        $erro = 'O ficheiro enviado é demasiado grande.';
    } else {
        csrf_verificar();
        // Os valores escritos ficam em $colecao para voltarem ao formulário se houver erro.
        $colecao['nome'] = trim((string) ($_POST['nome'] ?? ''));
        $colecao['estacao'] = trim((string) ($_POST['estacao'] ?? ''));
        $colecao['descricao'] = trim((string) ($_POST['descricao'] ?? ''));
        $colecao['estado'] = ($_POST['estado'] ?? '') === 'publicada' ? 'publicada' : 'rascunho';
        $ordem_enviada = trim((string) ($_POST['ordem'] ?? '0'));
        $ordem = filter_var($ordem_enviada === '' ? '0' : $ordem_enviada, FILTER_VALIDATE_INT, ['options' => ['min_range' => -1000000, 'max_range' => 1000000]]);

        $capa = $_FILES['foto_capa'] ?? ['error' => UPLOAD_ERR_NO_FILE];
        $enviou_capa = ($capa['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        if ($colecao['nome'] === '') {
            $erro = 'O nome é obrigatório.';
        } elseif (mb_strlen($colecao['nome']) > 120) {
            $erro = 'O nome pode ter no máximo 120 caracteres.';
        } elseif (mb_strlen($colecao['estacao']) > 80) {
            $erro = 'A estação pode ter no máximo 80 caracteres.';
        } elseif ($ordem === false) {
            $erro = 'A ordem tem de ser um número inteiro entre -1000000 e 1000000.';
        } elseif ($enviou_capa && ($erro_imagem = validar_imagem($capa)) !== null) {
            $erro = $erro_imagem;
        }
        // A ordem escrita volta ao formulário mesmo que haja erro.
        $colecao['ordem'] = $ordem === false ? $ordem_enviada : $ordem;

        if ($erro === '') {
            try {
                $nova_capa = $enviou_capa ? guardar_imagem_webp($capa['tmp_name'], 'colecoes') : null;
            } catch (RuntimeException $excecao) {
                $erro = $excecao->getMessage();
            }
        }

        if ($erro === '') {
            $capa_final = $nova_capa ?? $colecao['foto_capa'];
            $criar = $id === null;
            // Só a escrita na BD está no try: se falhar, apaga-se a capa nova (ficava órfã).
            try {
                if ($criar) {
                    $guardar = $pdo->prepare(
                        'INSERT INTO colecoes (nome, estacao, descricao, foto_capa, estado, ordem) VALUES (?, ?, ?, ?, ?, ?)'
                    );
                    $guardar->execute([$colecao['nome'], $colecao['estacao'], $colecao['descricao'], $capa_final, $colecao['estado'], $colecao['ordem']]);
                    $id = (int) $pdo->lastInsertId(); // id gerado pela base de dados
                } else {
                    $guardar = $pdo->prepare(
                        'UPDATE colecoes SET nome = ?, estacao = ?, descricao = ?, foto_capa = ?, estado = ?, ordem = ? WHERE id = ?'
                    );
                    $guardar->execute([$colecao['nome'], $colecao['estacao'], $colecao['descricao'], $capa_final, $colecao['estado'], $colecao['ordem'], $id]);
                }
            } catch (Throwable $excecao) {
                if ($nova_capa !== null) {
                    apagar_ficheiro_upload('colecoes', $nova_capa);
                }
                throw $excecao;
            }
            // Escrita feita: agora já é seguro apagar a capa antiga e registar a atividade.
            if ($criar) {
                registar_atividade($pdo, 'Criou coleção "' . $colecao['nome'] . '"');
            } else {
                if ($nova_capa !== null && !empty($existente['foto_capa'])) {
                    apagar_ficheiro_upload('colecoes', $existente['foto_capa']);
                }
                registar_atividade($pdo, 'Editou coleção "' . $colecao['nome'] . '"');
            }
            definir_flash('sucesso', 'Coleção guardada.');
            redirecionar('admin/colecoes.php'); // POST-redirect-GET: evita reenviar o formulário ao atualizar
        }
    }
}

$titulo_pagina = $id === null ? 'Nova coleção' : 'Editar coleção';
$menu_ativo = 'colecoes';
require __DIR__ . '/includes/topo-admin.php';
?>
        <div class="titulo">
            <div>
                <h1><?= e($titulo_pagina) ?></h1>
                <p><a href="<?= e(url('admin/colecoes.php')) ?>">&larr; Voltar às coleções</a></p>
            </div>
        </div>
<?php if ($erro !== ''): ?>
        <p class="flash flash--erro" role="alert"><?= e($erro) ?></p>
<?php endif; ?>
        <div class="painel form--largo">
            <form method="post" class="form" enctype="multipart/form-data" action="<?= e(url('admin/colecao-editar.php' . ($id !== null ? '?id=' . $id : ''))) ?>">
                <?= csrf_campo() ?>
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" maxlength="120" value="<?= e($colecao['nome']) ?>" required>
                <label for="estacao">Estação</label>
                <input type="text" id="estacao" name="estacao" maxlength="80" value="<?= e($colecao['estacao']) ?>" placeholder="Ex.: Primavera/Verão 2027">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" rows="5"><?= e($colecao['descricao']) ?></textarea>
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="rascunho"<?= $colecao['estado'] === 'rascunho' ? ' selected' : '' ?>>Rascunho</option>
                    <option value="publicada"<?= $colecao['estado'] === 'publicada' ? ' selected' : '' ?>>Publicada</option>
                </select>
                <label for="ordem">Ordem</label>
                <input type="number" id="ordem" name="ordem" min="-1000000" max="1000000" value="<?= e((string) $colecao['ordem']) ?>">
                <label for="foto_capa">Foto de capa<?= $id !== null ? ' (deixe vazio para manter a atual)' : '' ?></label>
<?php if (!empty($colecao['foto_capa'])): ?>
                <img class="capa-atual" src="<?= e(foto_url($colecao['foto_capa'], 'colecoes')) ?>" alt="Capa atual">
<?php endif; ?>
                <input type="file" id="foto_capa" name="foto_capa" accept="image/jpeg,image/png,image/webp">
                <button class="btn" type="submit">Guardar</button>
            </form>
        </div>
<?php require __DIR__ . '/includes/rodape-admin.php'; ?>
