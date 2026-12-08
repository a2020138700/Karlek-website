<?php
// Criar (sem ?id) ou editar (com ?id) uma loja: o mesmo formulário serve os dois casos.
require_once __DIR__ . '/includes/so-admin.php';

$id = id_da_query('id');
$loja = ['nome' => '', 'morada' => '', 'cidade' => '', 'telefone' => '', 'coordenadas' => '', 'ativa' => 1];

if ($id !== null) {
    $pedido = $pdo->prepare('SELECT * FROM lojas WHERE id = ?');
    $pedido->execute([$id]);
    $existente = $pedido->fetch();
    if (!$existente) {
        definir_flash('erro', 'Loja não encontrada.');
        redirecionar('admin/lojas.php');
    }
    $loja = $existente;
    $loja['coordenadas'] = $existente['latitude'] . ', ' . $existente['longitude'];
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    // Os valores escritos ficam em $loja para voltarem ao formulário se houver erro.
    $loja['nome'] = trim((string) ($_POST['nome'] ?? ''));
    $loja['morada'] = trim((string) ($_POST['morada'] ?? ''));
    $loja['cidade'] = trim((string) ($_POST['cidade'] ?? ''));
    $loja['telefone'] = trim((string) ($_POST['telefone'] ?? ''));
    $loja['coordenadas'] = trim((string) ($_POST['coordenadas'] ?? ''));
    $loja['ativa'] = ($_POST['ativa'] ?? '') === '0' ? 0 : 1;
    $posicao = interpretar_coordenadas($loja['coordenadas']);

    if ($loja['nome'] === '') {
        $erro = 'O nome é obrigatório.';
    } elseif (mb_strlen($loja['nome']) > 120) {
        $erro = 'O nome pode ter no máximo 120 caracteres.';
    } elseif (mb_strlen($loja['morada']) > 200) {
        $erro = 'A morada pode ter no máximo 200 caracteres.';
    } elseif ($loja['cidade'] === '') {
        $erro = 'A cidade é obrigatória.';
    } elseif (mb_strlen($loja['cidade']) > 80) {
        $erro = 'A cidade pode ter no máximo 80 caracteres.';
    } elseif (mb_strlen($loja['telefone']) > 30 || !preg_match('/^[0-9+().\s-]*$/', $loja['telefone'])) {
        $erro = 'O telefone só pode ter números, espaços e os símbolos + ( ) . - (máximo 30 caracteres).';
    } elseif ($posicao === null) {
        $erro = 'As coordenadas não são válidas. Use o formato do Google Maps, por exemplo: 40.5373, -7.2675';
    }

    if ($erro === '') {
        [$latitude, $longitude] = $posicao;
        if ($id === null) {
            $guardar = $pdo->prepare(
                'INSERT INTO lojas (nome, morada, cidade, telefone, latitude, longitude, ativa) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $guardar->execute([$loja['nome'], $loja['morada'], $loja['cidade'], $loja['telefone'], $latitude, $longitude, $loja['ativa']]);
            registar_atividade($pdo, 'Criou loja "' . $loja['nome'] . '"');
        } else {
            $guardar = $pdo->prepare(
                'UPDATE lojas SET nome = ?, morada = ?, cidade = ?, telefone = ?, latitude = ?, longitude = ?, ativa = ? WHERE id = ?'
            );
            $guardar->execute([$loja['nome'], $loja['morada'], $loja['cidade'], $loja['telefone'], $latitude, $longitude, $loja['ativa'], $id]);
            registar_atividade($pdo, 'Editou loja "' . $loja['nome'] . '"');
        }
        definir_flash('sucesso', 'Loja guardada.');
        redirecionar('admin/lojas.php'); // POST-redirect-GET: evita reenviar o formulário ao atualizar
    }
}

$titulo_pagina = $id === null ? 'Nova loja' : 'Editar loja';
$menu_ativo = 'lojas';
require __DIR__ . '/includes/topo-admin.php';
?>
        <div class="titulo">
            <div>
                <h1><?= e($titulo_pagina) ?></h1>
                <p><a href="<?= e(url('admin/lojas.php')) ?>">&larr; Voltar às lojas</a></p>
            </div>
        </div>
<?php if ($erro !== ''): ?>
        <p class="flash flash--erro" role="alert"><?= e($erro) ?></p>
<?php endif; ?>
        <div class="painel form--largo">
            <form method="post" class="form" action="<?= e(url('admin/loja-editar.php' . ($id !== null ? '?id=' . $id : ''))) ?>">
                <?= csrf_campo() ?>
                <label for="nome">Nome da loja</label>
                <input type="text" id="nome" name="nome" maxlength="120" value="<?= e($loja['nome']) ?>" required>
                <label for="morada">Morada</label>
                <input type="text" id="morada" name="morada" maxlength="200" value="<?= e($loja['morada']) ?>" placeholder="Ex.: Rua das Flores, 12">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" name="cidade" maxlength="80" value="<?= e($loja['cidade']) ?>" required>
                <label for="telefone">Telefone (opcional)</label>
                <input type="text" id="telefone" name="telefone" maxlength="30" value="<?= e($loja['telefone']) ?>" placeholder="Ex.: 271 000 000">
                <label for="coordenadas">Posição no mapa (coordenadas)</label>
                <input type="text" id="coordenadas" name="coordenadas" value="<?= e((string) $loja['coordenadas']) ?>" placeholder="Ex.: 40.5373, -7.2675" required>
                <p class="ajuda">No Google Maps, clique com o botão direito no local da loja e carregue nos números que aparecem no topo do menu (copia as coordenadas). Cole-os aqui.</p>
                <label for="ativa">Mostrar no site</label>
                <select id="ativa" name="ativa">
                    <option value="1"<?= (int) $loja['ativa'] === 1 ? ' selected' : '' ?>>Sim, visível</option>
                    <option value="0"<?= (int) $loja['ativa'] === 0 ? ' selected' : '' ?>>Não, escondida</option>
                </select>
                <button class="btn" type="submit">Guardar</button>
            </form>
        </div>
<?php require __DIR__ . '/includes/rodape-admin.php'; ?>
