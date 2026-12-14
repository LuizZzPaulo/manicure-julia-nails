<?php
// =========================================================
// Login do painel: sessão, checagem de senha e proteção de páginas.
// =========================================================
require_once __DIR__ . '/conexao.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Confere usuário e senha. Devolve os dados do usuário logado, ou null se errar.
function tentarLogin(string $usuario, string $senha): ?array
{
    $consulta = db()->prepare('SELECT * FROM usuarios WHERE usuario = ?');
    $consulta->execute([$usuario]);
    $dados = $consulta->fetch();

    // password_verify() confere a senha digitada contra o hash guardado no banco.
    // A senha de verdade nunca fica salva, só esse hash (não dá para "descriptografar").
    if (!$dados || !password_verify($senha, $dados['senha_hash'])) {
        return null;
    }

    $_SESSION['usuario_id'] = (int) $dados['id'];
    $_SESSION['usuario_nome'] = $dados['usuario'];
    $_SESSION['usuario_profissional_id'] = $dados['profissional_id'] !== null ? (int) $dados['profissional_id'] : null;

    return $dados;
}

function estaLogado(): bool
{
    return isset($_SESSION['usuario_id']);
}

// Chame no topo de toda página do painel: manda para o login quem não está logado
function exigirLogin(): void
{
    if (!estaLogado()) {
        header('Location: login.php');
        exit;
    }
}

function encerrarSessao(): void
{
    $_SESSION = [];
    session_destroy();
}

// null = administrador (vê todos os profissionais); número = só aquele profissional
function profissionalDoUsuarioLogado(): ?int
{
    return $_SESSION['usuario_profissional_id'] ?? null;
}
