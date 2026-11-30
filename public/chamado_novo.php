<?php
require_once __DIR__ . '/../includes/bootstrap.php';
exigirLogin();
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria = $_POST['categoria'] ?? '';
    $prioridade = $_POST['prioridade'] ?? '';
    $categorias = ['hardware', 'software', 'rede', 'outros'];
    $prioridades = ['baixa', 'media', 'alta'];
    if ($titulo === '' || strlen($titulo) > 150 || $descricao === '') {
        $erro = 'Preencha titulo e descricao corretamente.';
    } elseif (!in_array($categoria, $categorias, true) || !in_array($prioridade, $prioridades, true)) {
        $erro = 'Categoria ou prioridade invalida.';
    } else {
        $inserir = conectar()->prepare(
            'INSERT INTO tickets (user_id, titulo, descricao, categoria, prioridade, status)
             VALUES (?, ?, ?, ?, ?, "pendente")'
        );
        $inserir->execute([$_SESSION['usuario']['id'], $titulo, $descricao, $categoria, $prioridade]);
        header('Location: painel.php');
        exit;
    }
}
require_once __DIR__ . '/../includes/cabecalho.php';
?>
<section class="caixa">
    <h2>Abrir chamado</h2>
    <?php if ($erro): ?><p class="erro"><?= escapar($erro) ?></p><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= escapar(csrfToken()) ?>">
        <label>Titulo</label>
        <input name="titulo" required maxlength="150">
        <label>Descricao</label>
        <textarea name="descricao" required></textarea>
        <label>Categoria</label>
        <select name="categoria" required>
            <option value="hardware">Hardware</option>
            <option value="software">Software</option>
            <option value="rede">Rede</option>
            <option value="outros">Outros</option>
        </select>
        <label>Prioridade</label>
        <select name="prioridade" required>
            <option value="baixa">Baixa</option>
            <option value="media">Media</option>
            <option value="alta">Alta</option>
        </select>
        <button type="submit">Abrir chamado</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/rodape.php'; ?>
