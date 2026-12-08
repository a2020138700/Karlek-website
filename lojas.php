<?php
// Página pública "Lojas": mapa com as lojas ativas, lista e distância a partir da localização do visitante.
require_once __DIR__ . '/includes/funcoes.php';
require_once __DIR__ . '/includes/ligacao.php';

$lojas = $pdo->query(
    'SELECT id, nome, morada, cidade, telefone, latitude, longitude
     FROM lojas WHERE ativa = 1 ORDER BY cidade, nome'
)->fetchAll();

$titulo_pagina    = 'Lojas';
$descricao_pagina = 'Onde encontrar as peças Kärlek: mapa das lojas e distância até si.';
$pagina_ativa     = 'lojas';
require __DIR__ . '/includes/topo.php';
?>
<section class="cabecalho-pagina">
    <span class="etiqueta">Kärlek</span>
    <h1>Onde comprar</h1>
</section>
<?php if (!$lojas): ?>
<p class="vazio">As lojas vão ser anunciadas em breve.</p>
<?php else: ?>
<section class="lojas">
    <div class="lojas__mapa">
        <div id="mapa-lojas" role="region" aria-label="Mapa das lojas"></div>
        <p class="lojas__aviso" id="aviso-mapa" hidden>O mapa precisa de ligação à internet. A lista ao lado continua disponível.</p>
    </div>
    <div class="lojas__lado">
        <div class="localizacao">
            <button type="button" class="botao botao--escuro" id="usar-localizacao">Usar a minha localização</button>
            <p class="localizacao__estado" id="estado-localizacao" role="status">Veja a que distância fica cada loja.</p>
        </div>
        <ol class="lista-lojas" id="lista-lojas">
<?php foreach ($lojas as $loja): ?>
            <li class="loja"
                data-nome="<?= e($loja['nome']) ?>"
                data-morada="<?= e(trim($loja['morada'] . ', ' . $loja['cidade'], ', ')) ?>"
                data-lat="<?= e((string) $loja['latitude']) ?>"
                data-lon="<?= e((string) $loja['longitude']) ?>">
                <h2><?= e($loja['nome']) ?></h2>
                <p><?= e(trim($loja['morada'] . ', ' . $loja['cidade'], ', ')) ?></p>
<?php if ($loja['telefone'] !== ''): ?>
                <p><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $loja['telefone'])) ?>"><?= e($loja['telefone']) ?></a></p>
<?php endif; ?>
                <span class="loja__distancia" hidden></span>
                <div class="loja__acoes">
                    <button type="button" class="loja__ver">Ver no mapa</button>
                    <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= e((string) $loja['latitude']) ?>,<?= e((string) $loja['longitude']) ?>" target="_blank" rel="noopener noreferrer">Abrir no Google Maps</a>
                </div>
            </li>
<?php endforeach; ?>
        </ol>
    </div>
</section>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" defer></script>
<script src="<?= e(url('assets/js/lojas.js')) ?>?v=<?= (int) @filemtime(__DIR__ . '/assets/js/lojas.js') ?>" defer></script>
<?php endif; ?>
<?php require __DIR__ . '/includes/rodape.php'; ?>
