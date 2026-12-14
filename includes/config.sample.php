<?php
// =========================================================
// Configurações gerais do sistema
// =========================================================

// Fuso horário do Brasil (sem isso, o PHP pode usar o horário de Londres)
date_default_timezone_set('America/Sao_Paulo');

// No computador (XAMPP), mostra os erros na tela para ajudar a corrigir.
// Num site publicado, esconde os erros do visitante e só grava no log do servidor
// (mostrar erro técnico para quem visita o site é uma falha de segurança comum).
$ehComputadorLocal = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true);
ini_set('display_errors', $ehComputadorLocal ? '1' : '0');
error_reporting(E_ALL);

// =========================================================
// Dados do banco MySQL.
// No XAMPP (seu computador) os valores abaixo já funcionam.
// Ao publicar numa hospedagem, troque os 4 valores pelos dados que o
// PAINEL DA HOSPEDAGEM vai te dar (host, nome do banco, usuário e senha).
// =========================================================
const DB_HOST = 'localhost';
const DB_NOME = 'julia_nails';
const DB_USUARIO = 'root';
const DB_SENHA = '';

// Horário de funcionamento. Chave = dia da semana (1 = segunda ... 7 = domingo).
// null = fechado.
// PLACEHOLDER: terça a sábado, 9h às 19h, fechado domingo e segunda.
// Confirmar com a Julia e ajustar.
const HORARIO_FUNCIONAMENTO = [
    1 => null,
    2 => ['09:00', '19:00'],
    3 => ['09:00', '19:00'],
    4 => ['09:00', '19:00'],
    5 => ['09:00', '19:00'],
    6 => ['09:00', '19:00'],
    7 => null,
];

// De quantos em quantos minutos os horários são oferecidos (09:00, 09:15, 09:30...)
const INTERVALO_MIN = 15;

// Até quantos dias à frente o cliente pode agendar
const DIAS_ANTECEDENCIA = 14;
