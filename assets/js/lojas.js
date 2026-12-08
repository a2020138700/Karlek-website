// Página "Lojas": mapa (Leaflet + OpenStreetMap), distância em linha reta e ordenação por proximidade.

// Distância em km entre dois pontos da Terra (fórmula de Haversine).
// A Terra é quase uma esfera de raio 6371 km; a fórmula usa o ângulo entre os dois pontos.
function distanciaKm(lat1, lon1, lat2, lon2) {
    var raioTerra = 6371;
    var paraRadianos = function (graus) { return graus * Math.PI / 180; };
    var dLat = paraRadianos(lat2 - lat1);
    var dLon = paraRadianos(lon2 - lon1);
    var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(paraRadianos(lat1)) * Math.cos(paraRadianos(lat2)) *
        Math.sin(dLon / 2) * Math.sin(dLon / 2);
    return raioTerra * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

// "a 650 m", "a 4,3 km", "a 18 km" (vírgula decimal, como em português).
function textoDistancia(km) {
    if (km < 1) {
        return 'a ' + Math.round(km * 1000 / 10) * 10 + ' m';
    }
    if (km < 9.95) { // 9,95 ou mais arredonda para 10: passa ao formato sem decimais
        return 'a ' + km.toFixed(1).replace('.', ',') + ' km';
    }
    return 'a ' + Math.round(km) + ' km';
}

// Permite testar as funções acima com Node (não faz nada no browser).
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { distanciaKm: distanciaKm, textoDistancia: textoDistancia };
}

(function () {
    if (typeof document === 'undefined') {
        return; // a correr em Node (testes): só as funções acima interessam
    }
    var lista = document.getElementById('lista-lojas');
    if (!lista) {
        return; // não estamos na página das lojas
    }

    var estado = document.getElementById('estado-localizacao');
    var botao = document.getElementById('usar-localizacao');
    var elementoMapa = document.getElementById('mapa-lojas');
    var aviso = document.getElementById('aviso-mapa');

    // Uma entrada por loja: o <li>, a posição e (se o mapa carregar) o marcador.
    var lojas = Array.prototype.map.call(lista.querySelectorAll('li.loja'), function (li) {
        return {
            li: li,
            nome: li.dataset.nome,
            morada: li.dataset.morada,
            lat: parseFloat(li.dataset.lat),
            lon: parseFloat(li.dataset.lon),
            marcador: null
        };
    });

    // ----- Mapa -----
    // Se não houver internet, o Leaflet não carrega (typeof L === 'undefined'): fica só a lista.
    var mapa = null;
    if (typeof L !== 'undefined' && elementoMapa) {
        mapa = L.map(elementoMapa, { scrollWheelZoom: false });
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(mapa);

        var pontos = [];
        lojas.forEach(function (loja) {
            // O conteúdo do popup é montado com textContent (nunca innerHTML), por segurança.
            var conteudo = document.createElement('div');
            var titulo = document.createElement('strong');
            titulo.textContent = loja.nome;
            var morada = document.createElement('div');
            morada.textContent = loja.morada;
            conteudo.appendChild(titulo);
            conteudo.appendChild(morada);
            loja.marcador = L.marker([loja.lat, loja.lon]).addTo(mapa).bindPopup(conteudo);
            pontos.push([loja.lat, loja.lon]);
        });
        mapa.fitBounds(pontos, { padding: [40, 40], maxZoom: 13 });
    } else if (aviso) {
        elementoMapa.hidden = true;
        aviso.hidden = false;
    }

    // "Ver no mapa": centra o mapa na loja e abre o popup.
    lojas.forEach(function (loja) {
        var ver = loja.li.querySelector('.loja__ver');
        if (!mapa) {
            ver.hidden = true;
            return;
        }
        ver.addEventListener('click', function () {
            mapa.setView([loja.lat, loja.lon], 15);
            loja.marcador.openPopup();
            elementoMapa.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    // ----- Localização do visitante -----
    var marcadorUtilizador = null;

    function mostrarDistancias(lat, lon) {
        lojas.forEach(function (loja) {
            loja.km = distanciaKm(lat, lon, loja.lat, loja.lon);
            var etiqueta = loja.li.querySelector('.loja__distancia');
            etiqueta.textContent = textoDistancia(loja.km);
            etiqueta.hidden = false;
        });
        // Ordena a lista da mais perto para a mais longe (appendChild move o elemento).
        lojas.slice().sort(function (a, b) { return a.km - b.km; }).forEach(function (loja) {
            lista.appendChild(loja.li);
        });
        if (mapa) {
            if (marcadorUtilizador) {
                mapa.removeLayer(marcadorUtilizador);
            }
            marcadorUtilizador = L.circleMarker([lat, lon], { radius: 8, color: '#9a7b4f', fillColor: '#9a7b4f', fillOpacity: 0.9 })
                .addTo(mapa).bindPopup('A sua localização');
            var pontos = lojas.map(function (loja) { return [loja.lat, loja.lon]; });
            pontos.push([lat, lon]);
            mapa.fitBounds(pontos, { padding: [40, 40], maxZoom: 13 });
        }
        var maisPerto = lojas.reduce(function (a, b) { return a.km <= b.km ? a : b; });
        estado.textContent = 'A loja mais próxima é ' + maisPerto.nome + ', ' + textoDistancia(maisPerto.km) + ' (em linha reta).';
    }

    botao.addEventListener('click', function () {
        if (!navigator.geolocation) {
            estado.textContent = 'O seu browser não consegue obter a localização.';
            return;
        }
        estado.textContent = 'A obter a sua localização…';
        navigator.geolocation.getCurrentPosition(
            function (posicao) {
                mostrarDistancias(posicao.coords.latitude, posicao.coords.longitude);
            },
            function (erro) {
                // erro.code 1 = o visitante recusou a autorização
                estado.textContent = erro.code === 1
                    ? 'Sem autorização para usar a localização. Pode ativá-la nas definições do browser.'
                    : 'Não foi possível obter a sua localização.';
            },
            { enableHighAccuracy: false, timeout: 10000, maximumAge: 300000 }
        );
    });
})();
