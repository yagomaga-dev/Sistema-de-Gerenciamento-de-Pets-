CREATE DATABASE petshop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE petshop_db;

CREATE TABLE proprietarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    telefone VARCHAR(20) NOT NULL
);

CREATE TABLE pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    especie VARCHAR(100) NOT NULL,
    proprietario_id INT NOT NULL,
    FOREIGN KEY (proprietario_id) REFERENCES proprietarios(id)
);

CREATE TABLE agendamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT NOT NULL,
    data DATETIME NOT NULL,
    descricao VARCHAR(255),
    FOREIGN KEY (pet_id) REFERENCES pets(id)
);

-- Dados de exemplo
INSERT INTO proprietarios (nome, telefone) VALUES
('João Silva', '11999999999'),
('Maria Souza', '11888888888');

INSERT INTO pets (nome, especie, proprietario_id) VALUES
('Rex', 'Cachorro', 1),
('Mimi', 'Gato', 2);
