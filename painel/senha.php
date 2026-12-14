<?php
require_once __DIR__ . '/../includes/auth.php';
exigirLogin();

$erro = null;
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $atual = (string) ($_POST['senha_atual'] ?? '');
    $nova = (string) ($_POST['senha_nova'] ?? '');
    $confirmacao = (string) ($_POST['senha_confirmacao'] ?? '');

    $consulta = db()->prepare('SELECT senha_hash FROM usuarios WHERE id = ?');
    $consulta->execute([$_SESSION['usuario_id']]);
    $hashAtual = $consulta->fetchColumn();

    if (!password_verify($atual, $hashAtual)) {
        $erro = 'A senha atual está incorreta.';
    } elseif (mb_strlen($nova) < 8) {
        $erro = 'A nova senha precisa ter pelo menos 8 caracteres.';
    } elseif ($nova !== $confirmacao) {
        $erro = 'A confirmação não é igual à nova senha.';
    } else {
        $novoHash = password_hash($nova, PASSWORD_DEFAULT);
        $atualizacao = db()->prepare('UPDATE usuarios SET senha_hash = ? WHERE id = ?');
        $atualizacao->execute([$novoHash, $_SESSION['usuario_id']]);
        $sucesso = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trocar senha | Painel</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="pagina-agendar">
  <header class="cabecalho">
    <div class="container cabecalho__conteudo">
      <a href="../index.html" class="logo">Julia<span>Ramos</span></a>
      <form method="post" action="logout.php"><button class="link-botao" type="submit">Sair (<?= htmlspecialchars($_SESSION['usuario_nome']) ?>)</button></form>
    </div>
  </header>

  <main class="secao">
    <div class="container agendar login">
      <p><a href="index.php" class="link-voltar">← Voltar para a agenda</a></p>
      <h1 class="secao__titulo">Trocar senha</h1>
      <p class="secao__subtitulo">Use uma senha com pelo menos 8 caracteres, que só você conheça.</p>

      <?php if ($sucesso): ?>
        <p class="confirmacao-curta">✔ Senha alterada com sucesso.</p>
      <?php elseif ($erro): ?>
        <p class="mensagem" role="alert"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>

      <form method="post">
        <label>Senha atual
          <input type="password" name="senha_atual" autocomplete="current-password" required>
        </label>
        <label>Nova senha
          <input type="password" name="senha_nova" autocomplete="new-password" minlength="8" required>
        </label>
        <label>Confirmar nova senha
          <input type="password" name="senha_confirmacao" autocomplete="new-password" minlength="8" required>
        </label>
        <button type="submit" class="botao botao--largo">Salvar nova senha</button>
      </form>
    </div>
  </main>
</body>
</html>
