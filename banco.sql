CREATE DATABASE IF NOT EXISTS raiz_local CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE raiz_local;

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL UNIQUE,
    descricao VARCHAR(255) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255) NOT NULL,
    categoria VARCHAR(255) NOT NULL,
    desconto INT DEFAULT 0,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS mensagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    assunto VARCHAR(100) NOT NULL,
    mensagem TEXT,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO produtos (nome, descricao, preco, imagem, categoria, desconto) VALUES
('Café Artesanal', 'Café produzido por pequenos produtores locais, com grãos selecionados e torra artesanal.', 28.90, 'imagens/cafe_artesanal.jpg', 'Alimentos', 15),
('Mel Orgânico', 'Mel orgânico produzido por pequenos apicultores, sem adição de conservantes ou outros ingredientes.', 24.90, 'imagens/mel_organico.jpg', 'Alimentos', 0),
('Geleia de Morango', 'Geleia artesanal preparada com morangos selecionados e ingredientes naturais, produzida em pequena escala.', 18.50, 'imagens/geleia_morango.jpg', 'Alimentos', 10),
('Chá de Ervas', 'Mistura de ervas selecionadas de pequenos produtores, preparada para uma infusão aromática e natural.', 16.90, 'imagens/cha_ervas.jpg', 'Alimentos', 0),
('Sabonete Natural', 'Sabonete produzido artesanalmente com ingredientes naturais e embalagem de baixo impacto ambiental.', 12.90, 'imagens/sabonete_natural.jpg', 'Higiene', 5),
('Granola Artesanal', 'Granola preparada em pequena escala com cereais, sementes e frutas selecionadas, sem conservantes artificiais.', 22.90, 'imagens/granola_artesanal.jpg', 'Alimentos', 0),
('Vela de Cera Vegetal', 'Vela produzida com cera vegetal e fragrâncias selecionadas, utilizando recipiente que pode ser reutilizado.', 29.90, 'imagens/vela_vegetal.jpg', 'Decoração', 20),
('Cesta Local', 'Seleção de produtos artesanais de pequenos produtores locais reunidos em uma única cesta.', 59.90, 'imagens/cesta_local.jpg', 'Alimentos', 12);

INSERT INTO usuarios (nome, email, senha) VALUES
('Admin Raiz Local', 'admin@raizlocal.com', '$2y$12$wnoOfAbpGNM8zghGGUZ3COfPqGWzgJBwCa6xzz9YZMa9I6gZz1HnO');