// Pede confirmação antes de enviar formulários marcados com data-confirmar.
document.querySelectorAll('form[data-confirmar]').forEach(function (formulario) {
    formulario.addEventListener('submit', function (evento) {
        if (!confirm(formulario.dataset.confirmar)) {
            evento.preventDefault(); // o utilizador cancelou: não envia
        }
    });
});

// Zona de envio de fotos: arrastar e largar + pré-visualização antes de guardar.
const zona = document.querySelector('.zona-upload');
const campoFotos = document.getElementById('fotos');
const previas = document.getElementById('previas');

// Mostra uma miniatura de cada ficheiro escolhido, pela ordem da lista.
// URL.createObjectURL cria um endereço temporário para o ficheiro (sem o ler todo para memória).
function mostrarPrevias() {
    previas.innerHTML = '';
    Array.from(campoFotos.files).forEach(function (ficheiro) {
        const imagem = document.createElement('img');
        imagem.src = URL.createObjectURL(ficheiro);
        imagem.alt = ficheiro.name;
        imagem.addEventListener('load', function () {
            URL.revokeObjectURL(imagem.src); // já carregou: liberta o endereço temporário
        });
        previas.appendChild(imagem);
    });
}

if (zona && campoFotos && previas) {
    campoFotos.addEventListener('change', mostrarPrevias);

    // Sem preventDefault o browser abriria a imagem em vez de a largar na zona.
    // Na janela toda: um ficheiro largado fora da zona também não abre no browser.
    ['dragover', 'drop'].forEach(function (nome) {
        window.addEventListener(nome, function (evento) {
            evento.preventDefault();
        });
    });

    ['dragenter', 'dragover'].forEach(function (nome) {
        zona.addEventListener(nome, function () {
            zona.classList.add('arrastar');
        });
    });
    zona.addEventListener('dragleave', function (evento) {
        // Passar por cima de um filho (texto, <small>) também dispara dragleave: só desliga se saiu da zona.
        if (!zona.contains(evento.relatedTarget)) {
            zona.classList.remove('arrastar');
        }
    });
    zona.addEventListener('drop', function (evento) {
        zona.classList.remove('arrastar');
        // DataTransfer permite montar uma lista de ficheiros e pô-la no input (o formulário envia-os normalmente).
        const lista = new DataTransfer();
        Array.from(campoFotos.files).forEach(function (f) { lista.items.add(f); });
        Array.from(evento.dataTransfer.files).forEach(function (f) {
            if (f.type.startsWith('image/')) { // ignora o que não for imagem
                lista.items.add(f);
            }
        });
        campoFotos.files = lista.files;
        mostrarPrevias();
    });
}
