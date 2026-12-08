<?php
// Testes de includes/funcoes.php. Correr com: php tests/teste-funcoes.php
require __DIR__ . '/verificar.php';
require __DIR__ . '/../includes/funcoes.php';

// e(): escapa HTML e aceita null
verificar(e('<b>"Kärlek"</b>') === '&lt;b&gt;&quot;Kärlek&quot;&lt;/b&gt;', 'e() escapa HTML e aspas');
verificar(e(null) === '', 'e(null) devolve texto vazio');

// url(): depende do script atual
$_SERVER['SCRIPT_NAME'] = '/karlek/peca.php';
verificar(url('assets/css/site.css') === '/karlek/assets/css/site.css', 'url() numa página pública');

$_SERVER['SCRIPT_NAME'] = '/karlek/admin/dashboard.php';
verificar(url('uploads/pecas/a.webp') === '/karlek/uploads/pecas/a.webp', 'url() dentro de /admin');

$_SERVER['SCRIPT_NAME'] = '/index.php';
verificar(url('sobre.php') === '/sobre.php', 'url() na raiz do servidor');

// foto_url()
$_SERVER['SCRIPT_NAME'] = '/karlek/peca.php';
verificar(str_ends_with(foto_url(null), 'assets/img/sem-foto.svg'), 'foto_url(null) usa a imagem por defeito');
verificar(str_ends_with(foto_url(''), 'assets/img/sem-foto.svg'), 'foto_url("") usa a imagem por defeito');
verificar(str_ends_with(foto_url('x.webp', 'colecoes'), 'uploads/colecoes/x.webp'), 'foto_url() com pasta indicada');
verificar(str_ends_with(foto_url('y.webp'), 'uploads/pecas/y.webp'), 'foto_url() pasta por defeito = pecas');

// id_da_query()
// filter_input lê o pedido real (não $_GET); em linha de comandos só testamos o caso sem parâmetro
verificar(id_da_query('nao_existe') === null, 'id_da_query() sem parâmetro devolve null');

// flash
definir_flash('sucesso', 'Guardado');
verificar(obter_flash() === ['tipo' => 'sucesso', 'mensagem' => 'Guardado'], 'obter_flash() devolve a mensagem');
verificar(obter_flash() === null, 'obter_flash() apaga ao ler');

terminar_testes();
