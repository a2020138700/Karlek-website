<?php
// Modelo de configuração. Copiar para includes/config.php e ajustar.
// O config.php real está no .gitignore (nunca vai para o Git).

// A base de dados SQLite é um único ficheiro; aqui indica-se onde está.
define('DB_FICHEIRO', __DIR__ . '/../database/karlek.db');

define('EMAIL_CONTACTO', '');
define('INSTAGRAM_URL', 'https://www.instagram.com/karlek.pt/');

// true só durante o desenvolvimento: mostra o detalhe dos erros de ligação
define('MODO_DEBUG', false);
