<?php
require_once __DIR__ . '/../includes/auth.php';

if (estaLogado()) {
    header('Location: index.php');
    exit;
}

$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim((string) ($_POST['usuario'] ?? ''));
    $senha = (string) ($_POST['senha'] ?? '');

    if (tentarLogin($usuario, $senha)) {
        header('Location: index.php');
        exit;
    }
    $erro = 'Usuário ou senha incorretos.';
}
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
    </div>
  </header>

  <main class="secao">
    <div class="container agendar login">
      <h1 class="secao__titulo">Painel</h1>
      <p class="secao__subtitulo">Acesso para profissionais e administração.</p>

      <?php if ($erro): ?>
        <p class="mensagem" role="alert"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>

      <form method="post">
        <label>Usuário
          <input type="text" name="usuario" autocomplete="username" required autofocus>
        </label>
        <label>Senha
          <input type="password" name="senha" autocomplete="current-password" required>
        </label>
        <button type="submit" class="botao botao--largo">Entrar</button>
      </form>
    </div>
  </main>
</body>
</html>
