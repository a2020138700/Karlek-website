<?php
require_once __DIR__ . '/includes/config.php';
$titulo_pagina    = 'Contactos';
$descricao_pagina = 'Contactos da Kärlek: morada no Soito, Sabugal, e redes sociais.';
$pagina_ativa     = 'contactos';
require __DIR__ . '/includes/topo.php';
?>
<section class="texto-pagina texto-pagina--largo">
    <h1>Entre em Contacto</h1>
    <p>
        Tem alguma questão sobre as nossas coleções
        ou gostaria de saber mais sobre a Kärlek?
        Estamos disponíveis para ajudar.
    </p>

    <div class="contactos-grelha">
    <div class="contactos-info">
    <h2>Onde Estamos</h2>
    <p>
        Centro de Negócios Transfronteiriço do Soito<br>
        Avenida de São Cristóvão, n.º 144<br>
        6320-624 Soito, Sabugal<br>
        Portugal
    </p>
    <p>
        <a href="https://www.google.com/maps/search/?api=1&amp;query=Centro+de+Negocios+Transfronteirico+do+Soito"
           target="_blank"
           rel="noopener noreferrer">Como chegar</a>
    </p>

    <h2>Redes Sociais</h2>
    <p>
        Acompanha as novidades e coleções da Kärlek
        através das nossas redes sociais.
    </p>
    <p>
        <a href="<?= e(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer" class="ligacao-icone">
            <img src="<?= e(url('assets/img/instagram.svg')) ?>" alt="Instagram" width="24" height="24">
            @karlek.pt
        </a>
    </p>

    <h2>Email</h2>
<?php if (EMAIL_CONTACTO !== ''): ?>
    <p><a href="mailto:<?= e(EMAIL_CONTACTO) ?>"><?= e(EMAIL_CONTACTO) ?></a></p>
<?php else: ?>
    <p>Em breve disponível.</p>
<?php endif; ?>
    </div>
    <?php // imagem fixa do site (não depende das fotos geridas no painel) ?>
    <img src="<?= e(url('assets/img/contactos.webp')) ?>" alt="Moda feminina Kärlek" width="800" height="1200" loading="lazy" class="foto-pagina">
    </div>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
