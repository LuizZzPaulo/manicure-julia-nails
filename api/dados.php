<?php
// GET api/dados.php
// Devolve o que o formulário de agendamento precisa: profissionais, serviços e dias abertos.
require_once __DIR__ . '/../includes/agenda.php';

$profissionais = db()->query('SELECT id, nome, especialidade FROM profissionais WHERE ativo = 1 ORDER BY id')->fetchAll();
$servicos = db()->query('SELECT id, nome, duracao_min, preco FROM servicos ORDER BY id')->fetchAll();

// Próximos dias em que ela atende
$nomesDias = ['', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'];
$dias = [];
$hoje = agora()->setTime(0, 0);
for ($i = 0; $i <= DIAS_ANTECEDENCIA; $i++) {
    $dia = $hoje->modify("+$i days");
    if (expedienteDoDia($dia) !== null) {
        $dias[] = [
            'data' => $dia->format('Y-m-d'),
            'semana' => $i === 0 ? 'Hoje' : ($i === 1 ? 'Amanhã' : $nomesDias[(int) $dia->format('N')]),
            'dia' => $dia->format('d/m'),
        ];
    }
}

responderJson([
    'profissionais' => $profissionais,
    'servicos' => array_map(fn ($s) => [
        'id' => (int) $s['id'],
        'nome' => $s['nome'],
        'duracao_min' => (int) $s['duracao_min'],
        'preco' => (float) $s['preco'],
    ], $servicos),
    'dias' => $dias,
]);
