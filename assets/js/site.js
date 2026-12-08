// site.js — comportamento do site público.

// Menu hambúrguer (telemóvel): o botão abre/fecha o menu e atualiza o aria-expanded.
(function () {
    var botao = document.querySelector('.botao-menu');
    var menu = document.querySelector('.menu');
    if (!botao || !menu) {
        return;
    }

    function definirAberto(aberto) {
        menu.classList.toggle('aberto', aberto);
        botao.setAttribute('aria-expanded', aberto ? 'true' : 'false');
        botao.setAttribute('aria-label', aberto ? 'Fechar menu' : 'Abrir menu');
    }

    botao.addEventListener('click', function () {
        definirAberto(botao.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('keydown', function (evento) {
        if (evento.key === 'Escape' && botao.getAttribute('aria-expanded') === 'true') {
            definirAberto(false);
            botao.focus();
        }
    });

    // Ao passar a um ecrã largo, o menu volta ao estado fechado.
    var ecraLargo = window.matchMedia("(min-width: 769px)");
    ecraLargo.addEventListener("change", function (evento) {
        if (evento.matches) {
            definirAberto(false);
        }
    });
})();

// Página da peça: miniaturas trocam a foto grande; a foto grande abre o lightbox.
(function () {
    var principal = document.querySelector('.foto-grande img');
    var abrir = document.querySelector('.abrir-lightbox');
    var lightbox = document.querySelector('.lightbox');
    if (!principal || !abrir || !lightbox) {
        return;
    }

    var miniaturas = Array.prototype.slice.call(document.querySelectorAll('.miniaturas img'));
    var imagemLightbox = lightbox.querySelector('img');
    var botaoFechar = lightbox.querySelector('.lightbox__fechar');
    var botaoAnterior = lightbox.querySelector('.lightbox__anterior');
    var botaoSeguinte = lightbox.querySelector('.lightbox__seguinte');
    var atual = 0;
    var gatilho = null; // elemento que abriu o lightbox (para devolver o foco)

    // Mostra a foto n na foto grande e marca a miniatura ativa.
    function mostrar(n) {
        if (miniaturas.length === 0) {
            return;
        }
        atual = (n + miniaturas.length) % miniaturas.length;
        principal.src = miniaturas[atual].src;
        imagemLightbox.src = miniaturas[atual].src;
        miniaturas.forEach(function (img, i) {
            img.classList.toggle('ativa', i === atual);
        });
    }

    miniaturas.forEach(function (img, i) {
        img.parentNode.addEventListener('click', function () {
            mostrar(i);
        });
    });

    function abrirLightbox() {
        gatilho = document.activeElement;
        lightbox.classList.add('aberta');
        botaoFechar.focus();
    }

    function fecharLightbox() {
        lightbox.classList.remove('aberta');
        if (gatilho) {
            gatilho.focus();
        }
    }

    abrir.addEventListener('click', abrirLightbox);
    botaoFechar.addEventListener('click', fecharLightbox);
    if (botaoAnterior) {
        botaoAnterior.addEventListener('click', function () { mostrar(atual - 1); });
        botaoSeguinte.addEventListener('click', function () { mostrar(atual + 1); });
    }

    // Clicar no fundo escuro (fora da imagem e dos botões) fecha.
    lightbox.addEventListener('click', function (evento) {
        if (evento.target === lightbox) {
            fecharLightbox();
        }
    });

    document.addEventListener('keydown', function (evento) {
        if (!lightbox.classList.contains('aberta')) {
            return;
        }
        if (evento.key === 'Escape') {
            fecharLightbox();
        } else if (evento.key === 'ArrowLeft') {
            mostrar(atual - 1);
        } else if (evento.key === 'ArrowRight') {
            mostrar(atual + 1);
        } else if (evento.key === 'Tab') {
            // Mantém o foco dentro do lightbox.
            var botoes = Array.prototype.slice.call(lightbox.querySelectorAll('button'));
            var primeiro = botoes[0];
            var ultimo = botoes[botoes.length - 1];
            if (evento.shiftKey && document.activeElement === primeiro) {
                evento.preventDefault();
                ultimo.focus();
            } else if (!evento.shiftKey && document.activeElement === ultimo) {
                evento.preventDefault();
                primeiro.focus();
            }
        }
    });
})();
