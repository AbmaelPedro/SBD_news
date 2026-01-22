-- sql/schema.sql

CREATE DATABASE IF NOT EXISTS sbd_news
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sbd_news;

-- Categorias
CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL UNIQUE,
  slug VARCHAR(120) NOT NULL UNIQUE,
  ativo TINYINT(1) DEFAULT 1
);

INSERT INTO categorias (nome, slug) VALUES
('Política','politica'),
('Saúde','saude'),
('Educação','educacao'),
('Esporte','esporte'),
('Comunidade','comunidade'),
('Serviços','servicos'),
('Cultura','cultura');

-- Usuários (admin)
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  usuario VARCHAR(60) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','editor') DEFAULT 'admin',
  ativo TINYINT(1) DEFAULT 1,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Notícias
CREATE TABLE noticias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(200) NOT NULL,
  slug VARCHAR(220) NOT NULL UNIQUE,
  resumo TEXT,
  conteudo LONGTEXT NOT NULL,
  imagem_url VARCHAR(255),
  categoria_id INT NOT NULL,
  autor_id INT,
  publicado TINYINT(1) DEFAULT 0,
  destaque TINYINT(1) DEFAULT 0,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  publicado_em DATETIME NULL,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id),
  FOREIGN KEY (autor_id) REFERENCES usuarios(id)
);

-- Comentários (opcional)
CREATE TABLE comentarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  noticia_id INT NOT NULL,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(160),
  mensagem TEXT NOT NULL,
  aprovado TINYINT(1) DEFAULT 0,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (noticia_id) REFERENCES noticias(id)
);

-- Configurações (links sociais, whatsapp, etc.)
CREATE TABLE configuracoes (
  chave VARCHAR(100) PRIMARY KEY,
  valor TEXT NOT NULL
);

INSERT INTO configuracoes (chave, valor) VALUES
('whatsapp_link', 'https://web.whatsapp.com/send?phone=55XXXXXXXXXX&text=Olá%20SBD%20NEWS'),
('instagram_handle', '@sbdadepressao_'),
('instagram_url', 'https://instagram.com/sbdadepressao_'),
('site_titulo', 'SBD NEWS');
