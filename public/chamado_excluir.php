<?php
require_once __DIR__ . '/../includes/bootstrap.php';
exigirLogin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metodo nao permitido.');
}
validarCsrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit('Chamado nao encontrado.');
}
$consulta = conectar()->prepare('SELECT * FROM tickets WHERE id = ?');
$consulta->execute([$id]);
$chamado = $consulta->fetch();
$usuario = $_SESSION['usuario'];
if (!$chamado) {
    http_response_code(404);
    exit('Chamado nao encontrado.');
}
if ($usuario['perfil'] === 'administrador') {
    $excluir = conectar()->prepare('DELETE FROM tickets WHERE id = ?');
    $excluir->execute([$id]);
} elseif ($usuario['perfil'] === 'funcionario'
    && (int) $chamado['user_id'] === $usuario['id']
    && $chamado['status'] === 'pendente') {
    $excluir = conectar()->prepare('DELETE FROM tickets WHERE id = ? AND user_id = ? AND status = "pendente"');
    $excluir->execute([$id, $usuario['id']]);
} else {
    http_response_code(403);
    exit('Operacao nao permitida.');
}
header('Location: painel.php');
exit;
