<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/agenda.php';
exigirLogin();

$restricaoProfissional = profissionalDoUsuarioLogado(); // null = admin, vê todos

// ---------- Filtros da tela (data e, se for admin, qual profissional) ----------
$data = lerDataSimples((string) ($_GET['data'] ?? '')) ?? agora()->format('Y-m-d');
$filtroProfissional = $restricaoProfissional ?? (isset($_GET['profissional']) && $_GET['profissional'] !== '' ? (int) $_GET['profissional'] : null);

$profissionais = db()->query('SELECT id, nome FROM profissionais WHERE ativo = 1 ORDER BY nome')->fetchAll();

// ---------- Busca os agendamentos do dia (com filtro opcional de profissional) ----------
$sql = "SELECT a.id, a.cliente_nome, a.cliente_telefone, a.inicio, a.fim, a.status,
               b.nome AS profissional, s.nome AS servico, s.preco
          FROM agendamentos a
          JOIN profissionais b ON b.id = a.profissional_id
          JOIN servicos s  ON s.id = a.servico_id
         WHERE DATE(a.inicio) = ?";
$parametros = [$data];
if ($filtroProfissional) {
    $sql .= ' AND a.profissional_id = ?';
    $parametros[] = $filtroProfissional;
}
$sql .= ' ORDER BY a.inicio';

$consulta = db()->prepare($sql);
$consulta->execute($parametros);
$agendamentos = $consulta->fetchAll();

$rotulosStatus = ['agendado' => 'Agendado', 'atendido' => 'Atendido', 'cancelado' => 'Cancelado'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel | Julia Ramos Nail Designer</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="pagina-agendar">
  <header class="cabecalho">
    <div class="container cabecalho__conteudo">
      <a href="../index.html" class="logo">Julia<span>Ramos</span></a>
      <div class="cabecalho__acoes">
        <a href="senha.php" class="link-botao">Trocar senha</a>
        <form method="post" action="logout.php"><button class="link-botao" type="submit">Sair (<?= htmlspecialchars($_SESSION['usuario_nome']) ?>)</button></form>
      </div>
    </div>
  </header>

  <main class="secao">
    <div class="container painel">
      <h1 class="secao__titulo">Agenda do dia</h1>

      <form method="get" class="painel__filtros">
        <label>Dia
          <input type="date" name="data" value="<?= htmlspecialchars($data) ?>" onchange="this.form.submit()">
        </label>
        <?php if ($restricaoProfissional === null): ?>
          <label>Profissional
            <select name="profissional" onchange="this.form.submit()">
              <option value="">Todos</option>
              <?php foreach ($profissionais as $b): ?>
                <option value="<?= $b['id'] ?>" <?= $filtroProfissional === (int) $b['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($b['nome']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </label>
        <?php endif; ?>
      </form>

      <?php if (!$agendamentos): ?>
        <p class="aviso">Nenhum agendamento para este dia.</p>
      <?php endif; ?>

      <div class="painel__lista">
        <?php foreach ($agendamentos as $a): ?>
          <article class="painel__item painel__item--<?= $a['status'] ?>">
            <div class="painel__hora"><?= (new DateTimeImmutable($a['inicio']))->format('H:i') ?></div>
            <div class="painel__info">
              <strong><?= htmlspecialchars($a['cliente_nome']) ?></strong>
              <span><?= htmlspecialchars($a['servico']) ?> · R$ <?= number_format($a['preco'], 0, ',', '.') ?></span>
              <?php if ($restricaoProfissional === null): ?><span><?= htmlspecialchars($a['profissional']) ?></span><?php endif; ?>
              <a href="https://wa.me/55<?= htmlspecialchars($a['cliente_telefone']) ?>" target="_blank" rel="noopener">
                <?= htmlspecialchars($a['cliente_telefone']) ?>
              </a>
            </div>
            <div class="painel__status">
              <span class="profissional__estado"><?= $rotulosStatus[$a['status']] ?></span>
              <?php if ($a['status'] === 'agendado'): ?>
                <form method="post" action="acao.php">
                  <input type="hidden" name="agendamento_id" value="<?= $a['id'] ?>">
                  <input type="hidden" name="data" value="<?= htmlspecialchars($data) ?>">
                  <input type="hidden" name="profissional_filtro" value="<?= htmlspecialchars((string) $filtroProfissional) ?>">
                  <button type="submit" name="acao" value="atender" class="botao botao--pequeno">Atendido</button>
                  <button type="submit" name="acao" value="cancelar" class="botao botao--pequeno botao--perigo">Cancelar</button>
                </form>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </main>
</body>
</html>
