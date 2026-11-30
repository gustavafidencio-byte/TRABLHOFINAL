<?php

session_start();
require_once __DIR__ . '/../config/database.php';

function conectar()
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
    return $pdo;
}

function csrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validarCsrf()
{
    $enviado = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $enviado)) {
        http_response_code(403);
        exit('Requisicao invalida.');
    }
}

function escapar($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function usuarioLogado()
{
    return isset($_SESSION['usuario']);
}

function exigirLogin()
{
    if (!usuarioLogado()) {
        header('Location: login.php');
        exit;
    }
}

function exigirAdmin()
{
    exigirLogin();
    if ($_SESSION['usuario']['perfil'] !== 'administrador') {
        http_response_code(403);
        exit('Acesso negado.');
    }
}
