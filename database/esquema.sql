-- ATENÇÃO: versão MySQL antiga, já não usada. O site usa SQLite (database/karlek.db, criado a partir de karlek-sqlite.sql).
SET NAMES utf8mb4;
-- Esquema da base de dados do site Kärlek (MySQL / MariaDB).
CREATE DATABASE IF NOT EXISTS karlek DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE karlek;

-- Apagar por ordem inversa das chaves estrangeiras, para se poder importar de novo.
DROP TABLE IF EXISTS tentativas_login;
DROP TABLE IF EXISTS atividade;
DROP TABLE IF EXISTS fotos;
DROP TABLE IF EXISTS pecas;
DROP TABLE IF EXISTS colecoes;
DROP TABLE IF EXISTS administradores;

CREATE TABLE administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL UNIQUE,
    palavra_passe_hash VARCHAR(255) NOT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE colecoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    estacao VARCHAR(80) NOT NULL DEFAULT '',
    descricao TEXT,
    foto_capa VARCHAR(255) NULL,
    estado ENUM('rascunho','publicada') NOT NULL DEFAULT 'rascunho',
    ordem INT NOT NULL DEFAULT 0,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pecas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    colecao_id INT NOT NULL,
    nome VARCHAR(120) NOT NULL,
    descricao TEXT,
    ordem INT NOT NULL DEFAULT 0,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (colecao_id) REFERENCES colecoes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE fotos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    peca_id INT NOT NULL,
    ficheiro VARCHAR(255) NOT NULL,
    e_capa TINYINT(1) NOT NULL DEFAULT 0,
    ordem INT NOT NULL DEFAULT 0,
    FOREIGN KEY (peca_id) REFERENCES pecas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE atividade (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(255) NOT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tentativas_login (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45) NOT NULL,
    email VARCHAR(190) NOT NULL DEFAULT '',
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX (ip, criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
