<?php
// POST painel/acao.php — marca "atendido" ou "cancelado" e volta para a mesma tela.
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/agenda.php';
exigirLogin();

$voltar = 'index.php?' . http_build_query([
    'data' => $_POST['data'] ?? '',
    'profissional' => $_POST['profissional_filtro'] ?? '',
]);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $voltar");
    exit;
}

$id = (int) ($_POST['agendamento_id'] ?? 0);
$acao = (string) ($_POST['acao'] ?? '');
$novoStatus = $acao === 'atender' ? 'atendido' : ($acao === 'cancelar' ? 'cancelado' : null);

if ($id && $novoStatus) {
    // Um profissional comum só pode mexer nos próprios agendamentos (nunca nos dos colegas)
    $restricaoProfissional = profissionalDoUsuarioLogado();

    $sql = "UPDATE agendamentos SET status = ? WHERE id = ? AND status = 'agendado'";
    $parametros = [$novoStatus, $id];
    if ($restricaoProfissional !== null) {
        $sql .= ' AND profissional_id = ?';
        $parametros[] = $restricaoProfissional;
    }
    db()->prepare($sql)->execute($parametros);
}

header("Location: $voltar");
