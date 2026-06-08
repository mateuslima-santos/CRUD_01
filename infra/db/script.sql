-- Cria o banco de dados usado pela aplicação.
CREATE DATABASE sistema_simples_m1;

-- Seleciona o banco recém-criado para executar os próximos comandos.
USE sistema_simples_m1;

-- Armazena as credenciais dos usuários com senha preparada para hash.
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(87) NOT NULL,
    senha VARCHAR(255) NOT NULL
);

-- Usuário inicial para testes do sistema.
INSERT INTO usuarios (usuario, senha) VALUES ('admin', '$2y$10$sbpt/zp/VflNxusQJyXLtebApR6aHZ2KRAhXqiTR2bK/GOt2qIj1G');
