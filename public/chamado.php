<?php
require_once __DIR__ . '/../includes/bootstrap.php';
exigirLogin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit('Chamado nao encontrado.');
}
$consulta = conectar()->prepare(
    'SELECT tickets.*, users.nome AS autor
     FROM tickets JOIN users ON users.id = tickets.user_id
     WHERE tickets.id = ?'
);
$consulta->execute([$id]);
$chamado = $consulta->fetch();
if (!$chamado) {
    http_response_code(404);
    exit('Chamado nao encontrado.');
}
$usuario = $_SESSION['usuario'];
if ($usuario['perfil'] !== 'administrador' && (int) $chamado['user_id'] !== $usuario['id']) {
    http_response_code(403);
    exit('Acesso negado.');
}
$podeEditarExcluir = $usuario['perfil'] !== 'administrador'
    && $chamado['status'] === 'pendente'
    && (int) $chamado['user_id'] === $usuario['id'];
require_once __DIR__ . '/../includes/cabecalho.php';
?>
<section class="caixa">
    <h2><?= escapar($chamado['titulo']) ?></h2>
    <p><strong>Autor:</strong> <?= escapar($chamado['autor']) ?></p>
    <p><strong>Categoria:</strong> <?= escapar($chamado['categoria']) ?></p>
    <p><strong>Prioridade:</strong> <?= escapar($chamado['prioridade']) ?></p>
    <p><strong>Status:</strong> <?= escapar(str_replace('_', ' ', $chamado['status'])) ?></p>
    <p><strong>Descricao:</strong><br><?= nl2br(escapar($chamado['descricao'])) ?></p>
    <?php if ($chamado['resposta'] !== null): ?>
        <p><strong>Resposta:</strong><br><?= nl2br(escapar($chamado['resposta'])) ?></p>
    <?php endif; ?>
    <?php if ($podeEditarExcluir): ?>
        <a class="botao" href="chamado_editar.php?id=<?= (int) $chamado['id'] ?>">Editar</a>
        <form method="post" action="chamado_excluir.php" style="display:inline">
            <input type="hidden" name="csrf_token" value="<?= escapar(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">
            <button type="submit" onclick="return confirm('Excluir chamado?')">Excluir</button>
        </form>
    <?php endif; ?>
    <?php if ($usuario['perfil'] === 'administrador'): ?>
        <a class="botao" href="administracao.php?id=<?= (int) $chamado['id'] ?>">Gerenciar</a>
        <form method="post" action="chamado_excluir.php" style="display:inline">
            <input type="hidden" name="csrf_token" value="<?= escapar(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">
            <button type="submit" onclick="return confirm('Excluir chamado?')">Excluir</button>
        </form>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/../includes/rodape.php'; ?>
