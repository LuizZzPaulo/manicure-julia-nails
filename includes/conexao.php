<?php
require_once __DIR__ . '/config.php';

// Devolve uma conexão PDO com o banco. "static" faz a conexão ser criada
// só uma vez por requisição, mesmo que a função seja chamada várias vezes.
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NOME . ';charset=utf8mb4',
            DB_USUARIO,
            DB_SENHA,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // erros viram exceções
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // resultados como array associativo
                PDO::ATTR_EMULATE_PREPARES => false,               // prepared statements de verdade
            ]
        );
    }

    return $pdo;
}
