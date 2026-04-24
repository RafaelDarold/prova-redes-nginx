-- ============================================
--  ClienteBase — Script SQL
--  Banco: crud_clientes
--  Compatível com MySQL 8+ e MariaDB 10.5+
-- ============================================

-- 1. Criar e selecionar o banco de dados
CREATE DATABASE IF NOT EXISTS crud_clientes
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE crud_clientes;

-- 2. Criar usuário do sistema (ajuste a senha!)
CREATE USER IF NOT EXISTS 'crud_user'@'localhost'
    IDENTIFIED BY 'SuaSenhaAqui123';

GRANT ALL PRIVILEGES ON crud_clientes.* TO 'crud_user'@'localhost';
FLUSH PRIVILEGES;

-- 3. Criar tabela de clientes
CREATE TABLE IF NOT EXISTS clientes (
    id         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    nome       VARCHAR(120)    NOT NULL,
    email      VARCHAR(180)    NOT NULL UNIQUE,
    telefone   VARCHAR(20)     DEFAULT NULL,
    cpf        VARCHAR(14)     DEFAULT NULL UNIQUE,
    endereco   VARCHAR(255)    DEFAULT NULL,
    cidade     VARCHAR(100)    DEFAULT NULL,
    estado     CHAR(2)         DEFAULT NULL,
    ativo      TINYINT(1)      NOT NULL DEFAULT 1,
    criado_em  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
                               ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_nome  (nome),
    INDEX idx_ativo (ativo)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- 4. Dados de exemplo (opcional — remova se não quiser)
INSERT INTO clientes (nome, email, telefone, cpf, endereco, cidade, estado, ativo) VALUES
('Ana Paula Souza',    'ana.souza@email.com',    '(69) 99123-4567', '123.456.789-00', 'Av. Lauro Sodré, 100',   'Porto Velho', 'RO', 1),
('Carlos Eduardo Lima','carlos.lima@email.com',  '(69) 98765-4321', '234.567.890-11', 'Rua das Flores, 42',     'Porto Velho', 'RO', 1),
('Mariana Costa',     'mariana.costa@email.com', '(92) 91234-5678', '345.678.901-22', 'Rua Álvaro Braga, 200',  'Manaus',      'AM', 1),
('Roberto Ferreira',  'roberto.f@email.com',     NULL,              NULL,             'Av. Castelo Branco, 10', 'Rio Branco',  'AC', 0);

-- 5. Verificar resultado
SELECT id, nome, email, cidade, estado, ativo, criado_em
FROM clientes
ORDER BY nome;
