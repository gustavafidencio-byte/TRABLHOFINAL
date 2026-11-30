<?php
require_once __DIR__ . '/../includes/bootstrap.php';
exigirLogin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit('Chamado nao encontrado.');
}
$consulta = conectar()->prepare('SELECT * FROM tickets WHERE id = ?');
$consulta->execute([$id]);
$chamado = $consulta->fetch();
$usuario = $_SESSION['usuario'];
if (!$chamado
    || $usuario['perfil'] !== 'funcionario'
    || (int) $chamado['user_id'] !== $usuario['id']
    || $chamado['status'] !== 'pendente') {
    http_response_code(403);
    exit('Operacao nao permitida.');
}
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria = $_POST['categoria'] ?? '';
    $prioridade = $_POST['prioridade'] ?? '';
    $categorias = ['hardware', 'software', 'rede', 'outros'];
    $prioridades = ['baixa', 'media', 'alta'];
    if ($titulo === '' || $descricao === '' || strlen($titulo) > 150
        || !in_array($categoria, $categorias, true)
        || !in_array($prioridade, $prioridades, true)) {
        $erro = 'Dados invalidos.';
    } else {
        $atualizar = conectar()->prepare(
            'UPDATE tickets SET titulo = ?, descricao = ?, categoria = ?, prioridade = ?
             WHERE id = ? AND user_id = ? AND status = "pendente"'
        );
        $atualizar->execute([$titulo, $descricao, $categoria, $prioridade, $id, $usuario['id']]);
        header('Location: chamado.php?id=' . $id);
        exit;
    }
}
require_once __DIR__ . '/../includes/cabecalho.php';
?>
<section class="caixa">
    <h2>Editar chamado pendente</h2>
    <?php if ($erro): ?><p class="erro"><?= escapar($erro) ?></p><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= escapar(csrfToken()) ?>">
        <label>Titulo</label>
        <input name="titulo" required maxlength="150" value="<?= escapar($chamado['titulo']) ?>">
        <label>Descricao</label>
        <textarea name="descricao" required><?= escapar($chamado['descricao']) ?></textarea>
        <label>Categoria</label>
        <select name="categoria">
            <?php foreach (['hardware', 'software', 'rede', 'outros'] as $categoria): ?>
                <option value="<?= $categoria ?>" <?= $chamado['categoria'] === $categoria ? 'selected' : '' ?>>
                    <?= ucfirst($categoria) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <label>Prioridade</label>
        <select name="prioridade">
            <?php foreach (['baixa', 'media', 'alta'] as $prioridade): ?>
                <option value="<?= $prioridade ?>" <?= $chamado['prioridade'] === $prioridade ? 'selected' : '' ?>>
                    <?= ucfirst($prioridade) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Salvar</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/rodape.php'; ?>
