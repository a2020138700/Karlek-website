</main>
<?php
// Rodapé comum a todas as páginas públicas; fecha <main>, <body> e <html>.
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/funcoes.php';
?>
<footer class="rodape">
    <div class="rodape__colunas">
        <div>
            <img class="rodape__monograma" src="<?= e(url('assets/img/logo-karlek.svg')) ?>" alt="" width="70" height="46">
            <img src="<?= e(url('assets/img/karlek-nome.png')) ?>" alt="Kärlek" width="330" height="110">
            <p>Elegância com alma portuguesa.<br>Moda feminina criada no Soito, Sabugal.</p>
        </div>
        <div>
            <h4>Explorar</h4>
            <a href="<?= e(url('colecoes.php')) ?>">Coleções</a>
            <a href="<?= e(url('lojas.php')) ?>">Onde comprar</a>
            <a href="<?= e(url('sobre.php')) ?>">Sobre Nós</a>
            <a href="<?= e(url('contactos.php')) ?>">Contactos</a>
        </div>
        <div>
            <h4>Visite-nos</h4>
            <p>Centro de Negócios Transfronteiriço do Soito<br>6320-624 Soito, Sabugal</p>
        </div>
        <div>
            <h4>Siga-nos</h4>
            <a href="<?= e(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer">Instagram @karlek.pt</a>
        </div>
    </div>
    <div class="rodape__base">
        <span>© <?= e(date('Y')) ?> Kärlek. Todos os direitos reservados.</span>
        <span>Feito em Portugal</span>
    </div>
</footer>
<script src="<?= e(url('assets/js/site.js')) ?>" defer></script>
</body>
</html>
