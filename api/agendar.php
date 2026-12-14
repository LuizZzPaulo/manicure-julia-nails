<?php
// POST api/agendar.php  (corpo em JSON)
// { "profissional": 1, "servico": 3, "data": "2026-12-15", "hora": "14:30",
//   "nome": "João", "telefone": "(11) 98888-7777" }
require_once __DIR__ . '/../includes/agenda.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJson(['erro' => 'Use o método POST.'], 405);
}

$entrada = json_decode(file_get_contents('php://input'), true) ?? [];

// ---------- 0. Proteção contra spam/robôs ----------
$ip = enderecoDoVisitante();

// Limite: no máximo 8 tentativas de agendar por IP a cada 10 minutos.
// Protege contra um robô lotando a agenda com pedidos falsos.
if (tentativasRecentes($ip, 10) >= 8) {
    responderJson(['erro' => 'Muitas tentativas em pouco tempo. Aguarde alguns minutos e tente de novo.'], 429);
}
registrarTentativaDeAgendamento($ip);

// "Campo-armadilha": invisível para uma pessoa, mas robôs simples costumam
// preencher todo campo que encontram. Se vier preenchido, finge sucesso sem
// gravar nada — assim o robô não percebe que foi barrado e não insiste mais.
if (trim((string) ($entrada['contato_empresa'] ?? '')) !== '') {
    responderJson(['ok' => true, 'agendamento' => ['quando' => 'em breve']], 201);
}

// A página de agendamento manda o horário (em milissegundos) em que ela
// terminou de carregar. Uma pessoa de verdade demora alguns segundos
// escolhendo serviço, profissional, dia e horário antes de confirmar; um robô
// que ataca a API direto costuma enviar tudo instantaneamente.
$carregadoEm = (float) ($entrada['carregado_em'] ?? 0);
$agoraMs = microtime(true) * 1000;
if ($carregadoEm <= 0 || ($agoraMs - $carregadoEm) < 1500) {
    responderJson(['erro' => 'Não deu tempo de confirmar os dados. Revise o formulário e envie novamente.'], 422);
}

// ---------- 1. Validação: nunca confie no que vem do navegador ----------
$profissional = buscarProfissional((int) ($entrada['profissional'] ?? 0));
$servico = buscarServico((int) ($entrada['servico'] ?? 0));
$dia = lerDataPermitida((string) ($entrada['data'] ?? ''));
$hora = (string) ($entrada['hora'] ?? '');
$nome = trim((string) ($entrada['nome'] ?? ''));
$telefone = preg_replace('/\D/', '', (string) ($entrada['telefone'] ?? '')); // só os números

$erros = [];
if (!$profissional) $erros[] = 'Escolha um profissional.';
if (!$servico) $erros[] = 'Escolha um serviço.';
if (!$dia) $erros[] = 'Escolha uma data válida.';
if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $hora)) $erros[] = 'Escolha um horário.';
if (mb_strlen($nome) < 2 || mb_strlen($nome) > 80) $erros[] = 'Informe seu nome.';
if (strlen($telefone) < 10 || strlen($telefone) > 11) $erros[] = 'Informe um telefone com DDD.';

if ($erros) {
    responderJson(['erro' => implode(' ', $erros)], 422);
}

$inicio = new DateTimeImmutable($dia->format('Y-m-d') . " $hora");
$fim = $inicio->modify('+' . $servico['duracao_min'] . ' minutes');

// ---------- 2. Gravação protegida contra "dois clientes no mesmo horário" ----------
$pdo = db();
$pdo->beginTransaction();
try {
    // Trava a linha do profissional: se duas pessoas confirmarem ao mesmo tempo,
    // a segunda espera a primeira terminar antes de conferir a agenda.
    $pdo->prepare('SELECT id FROM profissionais WHERE id = ? FOR UPDATE')->execute([$profissional['id']]);

    // Confere de novo, já com a trava, se o horário ainda está livre
    $livres = array_map(
        fn ($h) => $h->format('H:i'),
        horariosLivres((int) $profissional['id'], (int) $servico['duracao_min'], $dia)
    );
    if (!in_array($hora, $livres, true)) {
        $pdo->rollBack();
        responderJson(['erro' => 'Esse horário acabou de ser ocupado. Escolha outro, por favor.'], 409);
    }

    $insercao = $pdo->prepare(
        'INSERT INTO agendamentos (profissional_id, servico_id, cliente_nome, cliente_telefone, inicio, fim)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $insercao->execute([
        $profissional['id'],
        $servico['id'],
        $nome,
        $telefone,
        $inicio->format('Y-m-d H:i:s'),
        $fim->format('Y-m-d H:i:s'),
    ]);
    $id = (int) $pdo->lastInsertId();
    $pdo->commit();
} catch (Throwable $erro) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $erro; // o tratador de erros em agenda.php responde com mensagem genérica
}

responderJson([
    'ok' => true,
    'agendamento' => [
        'id' => $id,
        'profissional' => $profissional['nome'],
        'servico' => $servico['nome'],
        'preco' => (float) $servico['preco'],
        'quando' => descreverHorario($inicio),
        'data' => $inicio->format('d/m/Y'),
        'hora' => $inicio->format('H:i'),
    ],
], 201);
