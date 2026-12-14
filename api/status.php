<?php
// GET api/status.php
// Situação ao vivo de todos os profissionais (usado pela seção "Ao vivo" do site).
require_once __DIR__ . '/../includes/agenda.php';

$profissionais = db()->query('SELECT id, nome, especialidade FROM profissionais WHERE ativo = 1 ORDER BY id')->fetchAll();

responderJson([
    'atualizado_em' => agora()->format('H:i:s'),
    'profissionais' => array_map('situacaoAoVivo', $profissionais),
]);
