<?php
// GET api/horarios.php?profissional=1&servico=3&data=2026-12-15
// Devolve os horários livres de um profissional, para um serviço, em um dia.
require_once __DIR__ . '/../includes/agenda.php';

$profissional = buscarProfissional((int) ($_GET['profissional'] ?? 0));
$servico = buscarServico((int) ($_GET['servico'] ?? 0));
$dia = lerDataPermitida((string) ($_GET['data'] ?? ''));

if (!$profissional || !$servico || !$dia) {
    responderJson(['erro' => 'Escolha um profissional, um serviço e uma data válidos.'], 400);
}

$livres = horariosLivres((int) $profissional['id'], (int) $servico['duracao_min'], $dia);

responderJson([
    'horarios' => array_map(fn ($h) => $h->format('H:i'), $livres),
]);
