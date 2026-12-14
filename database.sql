-- =========================================================
-- Banco de dados — Julia Ramos Nail Designer (EXEMPLO)
-- Dados de serviços, horários e contato ainda são PLACEHOLDERS
-- (a confirmar com a Julia). Veja CLAUDE.md > "O que é exemplo".
-- =========================================================

DROP DATABASE IF EXISTS julia_nails;
CREATE DATABASE julia_nails CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE julia_nails;

CREATE TABLE profissionais (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nome          VARCHAR(60)  NOT NULL,
  especialidade VARCHAR(80)  NOT NULL,
  ativo         TINYINT(1)   NOT NULL DEFAULT 1
);

CREATE TABLE servicos (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  nome         VARCHAR(60)   NOT NULL,
  duracao_min  INT           NOT NULL,
  preco        DECIMAL(6,2)  NOT NULL
);

CREATE TABLE agendamentos (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  profissional_id   INT          NOT NULL,
  servico_id        INT          NOT NULL,
  cliente_nome      VARCHAR(80)  NOT NULL,
  cliente_telefone  VARCHAR(20)  NOT NULL,
  inicio            DATETIME     NOT NULL,
  fim               DATETIME     NOT NULL,
  status            ENUM('agendado', 'atendido', 'cancelado') NOT NULL DEFAULT 'agendado',
  criado_em         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (profissional_id) REFERENCES profissionais(id),
  FOREIGN KEY (servico_id)      REFERENCES servicos(id),
  INDEX idx_profissional_inicio (profissional_id, inicio)
);

CREATE TABLE usuarios (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  usuario        VARCHAR(40)  NOT NULL UNIQUE,
  senha_hash     VARCHAR(255) NOT NULL,
  profissional_id INT NULL,
  FOREIGN KEY (profissional_id) REFERENCES profissionais(id)
);

-- EXEMPLO: só a Julia atende por enquanto
INSERT INTO profissionais (nome, especialidade) VALUES
  ('Julia Ramos', 'Nail Designer');

-- PLACEHOLDER: nomes, duração e preços de exemplo — confirmar com ela
INSERT INTO servicos (nome, duracao_min, preco) VALUES
  ('Manicure',          50, 35.00),
  ('Pedicure',          60, 40.00),
  ('Manicure + Pedicure', 100, 70.00),
  ('Esmaltação em gel',  40, 30.00),
  ('Alongamento em gel', 120, 120.00);

-- Login padrão do painel (trocar a senha assim que possível, em "Trocar senha")
INSERT INTO usuarios (usuario, senha_hash, profissional_id) VALUES
  ('julia', '$2y$12$fuq3CFC0AhYRvLyFb9qG5u1hWvt91h3v9LWTi4ztQ6GcB7jvrPlvm', 1);
-- senha padrão: barbearia123 (mesmo hash de exemplo do projeto da barbearia)
