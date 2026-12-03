CREATE DATABASE IF NOT EXISTS CapsulaDoTempo
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE CapsulaDoTempo;

CREATE TABLE IF NOT EXISTS Usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS Capsulas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_desbloqueio DATE NOT NULL,
    CONSTRAINT FK_Capsulas_Usuarios
        FOREIGN KEY (usuario_id) REFERENCES Usuarios(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Mensagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    capsula_id INT NOT NULL,
    conteudo TEXT NOT NULL,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT FK_Mensagens_Capsulas
        FOREIGN KEY (capsula_id) REFERENCES Capsulas(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Fotos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    capsula_id INT NOT NULL,
    nome_arquivo VARCHAR(255) NOT NULL,
    caminho_arquivo VARCHAR(500) NOT NULL,
    tipo_arquivo VARCHAR(100),
    tamanho_bytes BIGINT UNSIGNED,
    data_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT FK_Fotos_Capsulas
        FOREIGN KEY (capsula_id) REFERENCES Capsulas(id)
        ON DELETE CASCADE
);

CREATE INDEX IX_Capsulas_UsuarioId ON Capsulas(usuario_id);
CREATE INDEX IX_Mensagens_CapsulaId ON Mensagens(capsula_id);
CREATE INDEX IX_Fotos_CapsulaId ON Fotos(capsula_id);
