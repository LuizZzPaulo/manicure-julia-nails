-- =========================================================
-- Migração: proteção contra spam no agendamento.
-- Importe no phpMyAdmin (banco "julia_nails" > Importar) depois dos outros .sql.
-- =========================================================
USE julia_nails;

-- Guarda uma linha a cada tentativa de agendar (bem-sucedida ou não), por IP.
-- Serve só para contar "quantas tentativas esse IP fez nos últimos minutos".
CREATE TABLE IF NOT EXISTS tentativas_agendamento (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  ip        VARCHAR(45) NOT NULL,   -- IPv4 ou IPv6
  criado_em DATETIME    NOT NULL,
  INDEX idx_ip_criado (ip, criado_em)
);
