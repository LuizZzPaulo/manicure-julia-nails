<?php
// =========================================================
// Regras da agenda: horário de funcionamento, horários livres,
// conflitos e situação "ao vivo" de cada profissional.
// =========================================================
require_once __DIR__ . '/conexao.php';

// Se acontecer um erro inesperado (ex.: MySQL desligado), registra no log do
// Apache e responde uma mensagem genérica, sem expor detalhes internos.
set_exception_handler(function (Throwable $erro) {
    error_log('[julia-nails] ' . $erro->getMessage());
    responderJson(['erro' => 'Sistema indisponível no momento. Tente novamente em instantes.'], 500);
});

// Envia uma resposta JSON e encerra o script.
// (Sem a dica de tipo ": never" de propósito: ela exige PHP 8.1+, e algumas
// hospedagens gratuitas só oferecem versões mais antigas do PHP.)
function responderJson(array $dados, int $codigoHttp = 200)
{
    http_response_code($codigoHttp);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store'); // dados ao vivo: nunca guardar em cache
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

function agora(): DateTimeImmutable
{
    return new DateTimeImmutable('now');
}

// Devolve [abertura, fechamento] do dia, ou null se a profissional fecha nesse dia
function expedienteDoDia(DateTimeImmutable $dia): ?array
{
    $horario = HORARIO_FUNCIONAMENTO[(int) $dia->format('N')] ?? null;
    if ($horario === null) {
        return null;
    }
    $data = $dia->format('Y-m-d');
    return [
        new DateTimeImmutable("$data {$horario[0]}"),
        new DateTimeImmutable("$data {$horario[1]}"),
    ];
}

// Agendamentos ativos de um profissional em um dia, em ordem de horário
function agendamentosDoDia(int $profissionalId, DateTimeImmutable $dia): array
{
    $sql = "SELECT a.inicio, a.fim, s.nome AS servico
              FROM agendamentos a
              JOIN servicos s ON s.id = a.servico_id
             WHERE a.profissional_id = ?
               AND a.status = 'agendado'
               AND DATE(a.inicio) = ?
             ORDER BY a.inicio";
    $consulta = db()->prepare($sql);
    $consulta->execute([$profissionalId, $dia->format('Y-m-d')]);

    return array_map(fn ($linha) => [
        'inicio' => new DateTimeImmutable($linha['inicio']),
        'fim' => new DateTimeImmutable($linha['fim']),
        'servico' => $linha['servico'],
    ], $consulta->fetchAll());
}

// Dois intervalos se sobrepõem quando um começa antes do outro terminar
function temConflito(DateTimeImmutable $inicio, DateTimeImmutable $fim, array $agendamentos): bool
{
    foreach ($agendamentos as $ag) {
        if ($inicio < $ag['fim'] && $fim > $ag['inicio']) {
            return true;
        }
    }
    return false;
}

// Lista os horários (DateTimeImmutable) em que um serviço de $duracaoMin cabe na agenda
function horariosLivres(int $profissionalId, int $duracaoMin, DateTimeImmutable $dia): array
{
    $expediente = expedienteDoDia($dia);
    if ($expediente === null) {
        return [];
    }
    [$abre, $fecha] = $expediente;

    $agendamentos = agendamentosDoDia($profissionalId, $dia);
    $agora = agora();
    $livres = [];

    for ($inicio = $abre; $inicio < $fecha; $inicio = $inicio->modify('+' . INTERVALO_MIN . ' minutes')) {
        $fim = $inicio->modify("+$duracaoMin minutes");

        if ($fim > $fecha) {
            break;                 // o serviço passaria do horário de fechar
        }
        if ($inicio <= $agora) {
            continue;              // horário que já passou
        }
        if (!temConflito($inicio, $fim, $agendamentos)) {
            $livres[] = $inicio;
        }
    }

    return $livres;
}

// Primeiro horário livre a partir de agora (procura até 7 dias à frente)
function proximoHorarioLivre(int $profissionalId, int $duracaoMin): ?DateTimeImmutable
{
    $dia = agora()->setTime(0, 0);
    for ($i = 0; $i < 7; $i++) {
        $livres = horariosLivres($profissionalId, $duracaoMin, $dia->modify("+$i days"));
        if ($livres) {
            return $livres[0];
        }
    }
    return null;
}

// Situação ao vivo de um profissional: atendendo agora? quantos na fila hoje? próximo livre?
function situacaoAoVivo(array $profissional): array
{
    $agora = agora();
    $hoje = agendamentosDoDia((int) $profissional['id'], $agora);
    $expediente = expedienteDoDia($agora);

    $atual = null;
    $fila = 0;
    foreach ($hoje as $ag) {
        if ($ag['inicio'] <= $agora && $agora < $ag['fim']) {
            $atual = $ag;
        } elseif ($ag['inicio'] > $agora) {
            $fila++;
        }
    }

    $aberto = $expediente !== null && $agora >= $expediente[0] && $agora < $expediente[1];
    $proximo = proximoHorarioLivre((int) $profissional['id'], 30); // 30 min = um corte

    if (!$aberto) {
        $estado = 'fechado';
    } elseif ($atual) {
        $estado = 'atendendo';
    } else {
        $estado = 'livre';
    }

    return [
        'id' => (int) $profissional['id'],
        'nome' => $profissional['nome'],
        'especialidade' => $profissional['especialidade'],
        'estado' => $estado,
        'atendendo_ate' => $atual ? $atual['fim']->format('H:i') : null,
        'fila_hoje' => $fila,
        'proximo_livre' => $proximo ? descreverHorario($proximo) : null,
    ];
}

// Transforma uma data em texto amigável: "agora", "hoje às 14:30", "amanhã às 09:00", "sex 19/12 às 09:00"
function descreverHorario(DateTimeImmutable $quando): string
{
    $agora = agora();
    $minutos = ($quando->getTimestamp() - $agora->getTimestamp()) / 60;
    if ($minutos <= INTERVALO_MIN) {
        return 'agora';
    }

    $hora = $quando->format('H:i');
    $hoje = $agora->format('Y-m-d');
    if ($quando->format('Y-m-d') === $hoje) {
        return "hoje às $hora";
    }
    if ($quando->format('Y-m-d') === $agora->modify('+1 day')->format('Y-m-d')) {
        return "amanhã às $hora";
    }
    $dias = ['', 'seg', 'ter', 'qua', 'qui', 'sex', 'sáb', 'dom'];
    return $dias[(int) $quando->format('N')] . ' ' . $quando->format('d/m') . " às $hora";
}

// Lê uma data "AAAA-MM-DD" sem limite de período (usado no painel, que também vê o passado)
function lerDataSimples(string $texto): ?string
{
    $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $texto);
    return ($dia && $dia->format('Y-m-d') === $texto) ? $texto : null;
}

// =========================================================
// Proteção contra spam no agendamento (ver api/agendar.php).
// =========================================================

// O endereço de quem está fazendo a requisição (para o limite de tentativas)
function enderecoDoVisitante(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

// Grava uma tentativa (bem-sucedida ou não) para contar no limite por IP
function registrarTentativaDeAgendamento(string $ip): void
{
    db()->prepare('INSERT INTO tentativas_agendamento (ip, criado_em) VALUES (?, NOW())')->execute([$ip]);
    // Aproveita para limpar tentativas de mais de 1 dia, pra tabela não crescer à toa
    db()->exec("DELETE FROM tentativas_agendamento WHERE criado_em < NOW() - INTERVAL 1 DAY");
}

// Quantas tentativas esse IP fez nos últimos $minutos minutos
function tentativasRecentes(string $ip, int $minutos): int
{
    $consulta = db()->prepare(
        'SELECT COUNT(*) FROM tentativas_agendamento WHERE ip = ? AND criado_em > NOW() - INTERVAL ? MINUTE'
    );
    $consulta->execute([$ip, $minutos]);
    return (int) $consulta->fetchColumn();
}

function buscarProfissional(int $id): ?array
{
    $consulta = db()->prepare('SELECT id, nome, especialidade FROM profissionais WHERE id = ? AND ativo = 1');
    $consulta->execute([$id]);
    return $consulta->fetch() ?: null;
}

function buscarServico(int $id): ?array
{
    $consulta = db()->prepare('SELECT id, nome, duracao_min, preco FROM servicos WHERE id = ?');
    $consulta->execute([$id]);
    return $consulta->fetch() ?: null;
}

// Lê uma data "AAAA-MM-DD" e garante que está dentro do período permitido
function lerDataPermitida(string $texto): ?DateTimeImmutable
{
    $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $texto);
    if (!$dia || $dia->format('Y-m-d') !== $texto) {
        return null;
    }
    $hoje = agora()->setTime(0, 0);
    if ($dia < $hoje || $dia > $hoje->modify('+' . DIAS_ANTECEDENCIA . ' days')) {
        return null;
    }
    return $dia;
}
