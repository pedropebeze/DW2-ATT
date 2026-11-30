CREATE DATABASE IF NOT EXISTS barreentregas;
USE barreentregas;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(64) NOT NULL,
    tipo VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS entregas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_consumidor INT NOT NULL,
    id_entregador INT DEFAULT NULL,
    largura DECIMAL(10,2) NOT NULL,
    altura DECIMAL(10,2) NOT NULL,
    profundidade DECIMAL(10,2) NOT NULL,
    peso DECIMAL(10,2) NOT NULL,
    sensivel VARCHAR(3) NOT NULL,
    status VARCHAR(20) NOT NULL
);

INSERT IGNORE INTO usuarios (nome, email, senha, tipo)
VALUES ('Gerente', 'gerente@email.com', SHA2('123', 256), 'gerente');
