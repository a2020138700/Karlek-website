-- Base de dados do site Kärlek em SQLite (versão equivalente a karlek.sql, que é MySQL).
-- Para abrir no DB Browser for SQLite: Ficheiro > Importar > Base de dados a partir de ficheiro SQL.
-- Datas em hora local (datetime('now','localtime')). Versão MySQL antiga: karlek.sql (já não usada).
PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS lojas;
DROP TABLE IF EXISTS tentativas_login;
DROP TABLE IF EXISTS atividade;
DROP TABLE IF EXISTS fotos;
DROP TABLE IF EXISTS pecas;
DROP TABLE IF EXISTS colecoes;
DROP TABLE IF EXISTS administradores;

CREATE TABLE administradores (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE,
    palavra_passe_hash TEXT NOT NULL,
    criado_em TEXT DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE colecoes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    estacao TEXT NOT NULL DEFAULT '',
    descricao TEXT,
    foto_capa TEXT,
    estado TEXT NOT NULL DEFAULT 'rascunho' CHECK (estado IN ('rascunho','publicada')),
    ordem INTEGER NOT NULL DEFAULT 0,
    criado_em TEXT DEFAULT (datetime('now', 'localtime')),
    atualizado_em TEXT DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE pecas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    colecao_id INTEGER NOT NULL,
    nome TEXT NOT NULL,
    descricao TEXT,
    ordem INTEGER NOT NULL DEFAULT 0,
    criado_em TEXT DEFAULT (datetime('now', 'localtime')),
    atualizado_em TEXT DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (colecao_id) REFERENCES colecoes(id) ON DELETE CASCADE
);

CREATE TABLE fotos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    peca_id INTEGER NOT NULL,
    ficheiro TEXT NOT NULL,
    e_capa INTEGER NOT NULL DEFAULT 0,
    ordem INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (peca_id) REFERENCES pecas(id) ON DELETE CASCADE
);

CREATE TABLE lojas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    morada TEXT NOT NULL DEFAULT '',
    cidade TEXT NOT NULL DEFAULT '',
    telefone TEXT NOT NULL DEFAULT '',
    latitude REAL NOT NULL CHECK (latitude BETWEEN -90 AND 90),
    longitude REAL NOT NULL CHECK (longitude BETWEEN -180 AND 180),
    ativa INTEGER NOT NULL DEFAULT 1 CHECK (ativa IN (0, 1)),
    criado_em TEXT DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE atividade (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    descricao TEXT NOT NULL,
    criado_em TEXT DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE tentativas_login (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ip TEXT NOT NULL,
    email TEXT NOT NULL DEFAULT '',
    criado_em TEXT DEFAULT (datetime('now', 'localtime'))
);
CREATE INDEX idx_tentativas_ip_data ON tentativas_login (ip, criado_em);

-- Dados (os mesmos de karlek.sql)
INSERT INTO colecoes (id, nome, estacao, descricao, foto_capa, estado, ordem) VALUES (1, 'Aura Urbana', 'Primavera / Verão 2027', 'Uma coleção inspirada na sofisticação urbana italiana, onde o conforto contemporâneo se encontra com a elegância da alfaiataria e a riqueza dos materiais nobres.', 'aura-urbana.webp', 'publicada', 1);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (1, 1, 'Vestido 1', 'Vestido da coleção Aura Urbana', 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (1, 'p1-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (1, 'p1-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (1, 'p1-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (1, 'p1-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (1, 'p1-5.webp', 0, 5);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (1, 'p1-6.webp', 0, 6);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (2, 1, 'Vestido 2', 'Vestido da coleção Aura Urbana', 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (2, 'p2-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (2, 'p2-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (2, 'p2-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (2, 'p2-4.webp', 0, 4);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (3, 1, 'Vestido 3', 'Vestido da coleção Aura Urbana', 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (3, 'p3-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (3, 'p3-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (3, 'p3-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (3, 'p3-4.webp', 0, 4);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (4, 1, 'Vestido 4', 'Vestido da coleção Aura Urbana', 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (4, 'p4-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (4, 'p4-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (4, 'p4-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (4, 'p4-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (4, 'p4-5.webp', 0, 5);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (5, 1, 'Vestido 5', 'Vestido da coleção Aura Urbana', 5);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (5, 'p5-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (5, 'p5-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (5, 'p5-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (5, 'p5-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (5, 'p5-5.webp', 0, 5);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (5, 'p5-6.webp', 0, 6);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (6, 1, 'Vestido 6', 'Vestido da coleção Aura Urbana', 6);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (6, 'p6-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (6, 'p6-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (6, 'p6-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (6, 'p6-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (6, 'p6-5.webp', 0, 5);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (7, 1, 'Vestido 7', 'Vestido da coleção Aura Urbana', 7);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (7, 'p7-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (7, 'p7-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (7, 'p7-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (7, 'p7-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (7, 'p7-5.webp', 0, 5);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (7, 'p7-6.webp', 0, 6);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (8, 1, 'Vestido 8', 'Vestido da coleção Aura Urbana', 8);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (8, 'p8-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (8, 'p8-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (8, 'p8-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (8, 'p8-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (8, 'p8-5.webp', 0, 5);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (9, 1, 'Vestido 9', 'Vestido da coleção Aura Urbana', 9);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (9, 'p9-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (9, 'p9-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (9, 'p9-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (9, 'p9-4.webp', 0, 4);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (10, 1, 'Vestido 10', 'Vestido da coleção Aura Urbana', 10);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (10, 'p10-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (10, 'p10-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (10, 'p10-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (10, 'p10-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (10, 'p10-5.webp', 0, 5);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (10, 'p10-6.webp', 0, 6);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (11, 1, 'Vestido 11', 'Vestido da coleção Aura Urbana', 11);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (11, 'p11-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (11, 'p11-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (11, 'p11-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (11, 'p11-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (11, 'p11-5.webp', 0, 5);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (12, 1, 'Vestido 12', 'Vestido da coleção Aura Urbana', 12);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (12, 'p12-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (12, 'p12-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (12, 'p12-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (12, 'p12-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (12, 'p12-5.webp', 0, 5);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (12, 'p12-6.webp', 0, 6);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (13, 1, 'Vestido 13', 'Vestido da coleção Aura Urbana', 13);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (13, 'p13-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (13, 'p13-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (13, 'p13-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (13, 'p13-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (13, 'p13-5.webp', 0, 5);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (14, 1, 'Vestido 14', 'Vestido da coleção Aura Urbana', 14);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (14, 'p14-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (14, 'p14-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (14, 'p14-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (14, 'p14-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (14, 'p14-5.webp', 0, 5);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (15, 1, 'Vestido 15', 'Vestido da coleção Aura Urbana', 15);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (15, 'p15-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (15, 'p15-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (15, 'p15-3.webp', 0, 3);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (16, 1, 'Vestido 16', 'Vestido da coleção Aura Urbana', 16);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (16, 'p16-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (16, 'p16-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (16, 'p16-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (16, 'p16-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (16, 'p16-5.webp', 0, 5);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (16, 'p16-6.webp', 0, 6);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (16, 'p16-7.webp', 0, 7);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (16, 'p16-8.webp', 0, 8);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (17, 1, 'Vestido 17', 'Vestido da coleção Aura Urbana', 17);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (17, 'p17-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (17, 'p17-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (17, 'p17-3.webp', 0, 3);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (18, 1, 'Vestido 18', 'Vestido da coleção Aura Urbana', 18);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (18, 'p18-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (18, 'p18-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (18, 'p18-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (18, 'p18-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (18, 'p18-5.webp', 0, 5);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (18, 'p18-6.webp', 0, 6);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (19, 1, 'Vestido 19', 'Vestido da coleção Aura Urbana', 19);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (19, 'p19-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (19, 'p19-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (19, 'p19-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (19, 'p19-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (19, 'p19-5.webp', 0, 5);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (19, 'p19-6.webp', 0, 6);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (20, 1, 'Vestido 20', 'Vestido da coleção Aura Urbana', 20);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (20, 'p20-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (20, 'p20-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (20, 'p20-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (20, 'p20-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (20, 'p20-5.webp', 0, 5);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (20, 'p20-6.webp', 0, 6);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (21, 1, 'Vestido 21', 'Vestido da coleção Aura Urbana', 21);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (21, 'p21-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (21, 'p21-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (21, 'p21-3.webp', 0, 3);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (22, 1, 'Vestido 22', 'Vestido da coleção Aura Urbana', 22);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (22, 'p22-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (22, 'p22-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (22, 'p22-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (22, 'p22-4.webp', 0, 4);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (23, 1, 'Vestido 23', 'Vestido da coleção Aura Urbana', 23);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (23, 'p23-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (23, 'p23-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (23, 'p23-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (23, 'p23-4.webp', 0, 4);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (23, 'p23-5.webp', 0, 5);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (24, 1, 'Vestido 24', 'Vestido da coleção Aura Urbana', 24);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (24, 'p24-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (24, 'p24-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (24, 'p24-3.webp', 0, 3);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (25, 1, 'Vestido 25', 'Vestido da coleção Aura Urbana', 25);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (25, 'p25-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (25, 'p25-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (25, 'p25-3.webp', 0, 3);
INSERT INTO pecas (id, colecao_id, nome, descricao, ordem) VALUES (26, 1, 'Vestido 26', 'Vestido da coleção Aura Urbana', 26);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (26, 'p26-1.webp', 1, 1);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (26, 'p26-2.webp', 0, 2);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (26, 'p26-3.webp', 0, 3);
INSERT INTO fotos (peca_id, ficheiro, e_capa, ordem) VALUES (26, 'p26-4.webp', 0, 4);
INSERT INTO administradores (email, palavra_passe_hash) VALUES ('admin@karlek.pt', '$2y$12$hLZ9lBC2jI8dbd919KVEn.IWgKu17xuD.O7nytJAdEsXSmWIzBxPm');

-- Lojas de EXEMPLO (fictícias): a dona da marca substitui-as pelas verdadeiras no painel (Lojas).
INSERT INTO lojas (nome, morada, cidade, telefone, latitude, longitude, ativa) VALUES ('Loja Exemplo Guarda (exemplo)', 'Rua de Exemplo, 10', 'Guarda', '', 40.5373, -7.2675, 1);
INSERT INTO lojas (nome, morada, cidade, telefone, latitude, longitude, ativa) VALUES ('Loja Exemplo Sabugal (exemplo)', 'Praça de Exemplo, 3', 'Sabugal', '', 40.3515, -7.0885, 1);
INSERT INTO lojas (nome, morada, cidade, telefone, latitude, longitude, ativa) VALUES ('Loja Exemplo Covilhã (exemplo)', 'Avenida de Exemplo, 25', 'Covilhã', '', 40.2810, -7.5040, 1);
