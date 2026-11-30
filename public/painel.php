<?php
require_once __DIR__ . '/../includes/bootstrap.php';
exigirLogin();
$pdo = conectar();
$usuario = $_SESSION['usuario'];

if ($usuario['perfil'] === 'administrador') {
    $base = '';
    $params = [];
} else {
    $base = ' WHERE user_id = ?';
    $params = [$usuario['id']];
}

$totais = $pdo->prepare(
    'SELECT
        SUM(status = "pendente") AS pendentes,
        SUM(status = "em_atendimento") AS atendimento,
        SUM(status = "resolvido") AS resolvidos
     FROM tickets' . $base
);
$totais->execute($params);
$contadores = $totais->fetch();

$consulta = $pdo->prepare(
    'SELECT tickets.*, users.nome AS autor
     FROM tickets JOIN users ON users.id = tickets.user_id' .
    ($usuario['perfil'] === 'administrador' ? '' : ' WHERE tickets.user_id = ?') .
    ' ORDER BY tickets.created_at DESC'
);
$consulta->execute($usuario['perfil'] === 'administrador' ? [] : [$usuario['id']]);
$chamados = $consulta->fetchAll();

require_once __DIR__ . '/../includes/cabecalho.php';
?>
<h2>Painel</h2>
<div class="cartoes">
    <div class="cartao">Pendentes<strong><?= (int) ($contadores['pendentes'] ?? 0) ?></strong></div>
    <div class="cartao">Em atendimento<strong><?= (int) ($contadores['atendimento'] ?? 0) ?></strong></div>
    <div class="cartao">Resolvidos<strong><?= (int) ($contadores['resolvidos'] ?? 0) ?></strong></div>
</div>
<table>
    <tr><th>Chamado</th><th>Prioridade</th><th>Status</th><th>Autor</th><th>Acoes</th></tr>
    <?php foreach ($chamados as $chamado): ?>
        <tr>
            <td><?= escapar($chamado['titulo']) ?></td>
            <td><?= escapar($chamado['prioridade']) ?></td>
            <td><?= escapar(str_replace('_', ' ', $chamado['status'])) ?></td>
            <td><?= escapar($chamado['autor']) ?></td>
            <td><a class="botao" href="chamado.php?id=<?= (int) $chamado['id'] ?>">Abrir</a></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php require_once __DIR__ . '/../includes/rodape.php'; ?>
