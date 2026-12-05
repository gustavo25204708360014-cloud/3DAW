CREATE DATABASE IF NOT EXISTS albergue
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE albergue;

CREATE TABLE IF NOT EXISTS niveis_usuario (
    id_nivel INT AUTO_INCREMENT PRIMARY KEY,
    nome_nivel VARCHAR(50) NOT NULL
);

INSERT IGNORE INTO niveis_usuario (id_nivel, nome_nivel) VALUES
(1, 'Administrador'), (2, 'Cliente');

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_nivel INT NOT NULL,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(30),
    conta_ativa TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (id_nivel) REFERENCES niveis_usuario(id_nivel)
);

CREATE TABLE IF NOT EXISTS enderecos (
    id_endereco INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    cep VARCHAR(15),
    pais VARCHAR(80),
    estado VARCHAR(80),
    cidade VARCHAR(100),
    bairro VARCHAR(100),
    rua VARCHAR(150),
    numero VARCHAR(20),
    complemento VARCHAR(150),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

CREATE TABLE IF NOT EXISTS quartos (
    id_quarto INT AUTO_INCREMENT PRIMARY KEY,
    identificacao VARCHAR(30) NOT NULL UNIQUE,
    andar INT NOT NULL,
    descricao TEXT,
    valor_diaria DECIMAL(10,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS caracteristicas_quarto (
    id_caracteristica INT AUTO_INCREMENT PRIMARY KEY,
    id_quarto INT NOT NULL UNIQUE,
    banheiro TINYINT(1) NOT NULL DEFAULT 0,
    geladeira TINYINT(1) NOT NULL DEFAULT 0,
    acessivel TINYINT(1) NOT NULL DEFAULT 0,
    ar_condicionado TINYINT(1) NOT NULL DEFAULT 0,
    descricao TEXT,
    FOREIGN KEY (id_quarto) REFERENCES quartos(id_quarto)
);

CREATE TABLE IF NOT EXISTS camas (
    id_cama INT AUTO_INCREMENT PRIMARY KEY,
    id_quarto INT NOT NULL,
    identificacao VARCHAR(30) NOT NULL,
    status TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (id_quarto) REFERENCES quartos(id_quarto),
    UNIQUE (id_quarto, identificacao)
);

CREATE TABLE IF NOT EXISTS reservas (
    id_reserva INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    data_entrada DATE NOT NULL,
    data_saida DATE NOT NULL,
    valor_total DECIMAL(10,2) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'pendente',
    data_reserva DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

CREATE TABLE IF NOT EXISTS reserva_camas (
    id_reserva INT NOT NULL,
    id_cama INT NOT NULL,
    valor_diaria DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (id_reserva, id_cama),
    FOREIGN KEY (id_reserva) REFERENCES reservas(id_reserva),
    FOREIGN KEY (id_cama) REFERENCES camas(id_cama)
);

CREATE TABLE IF NOT EXISTS pagamentos (
    id_pagamento INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    forma_pagamento VARCHAR(50) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'aguardando',
    codigo_transacao VARCHAR(150) NULL,
    data_pagamento DATETIME NULL,
    FOREIGN KEY (id_reserva) REFERENCES reservas(id_reserva)
);
