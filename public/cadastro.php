<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$mensagem = '';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmacao = $_POST['confirmacao'] ?? '';
    if ($nome === '' || strlen($nome) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Nome ou e-mail invalido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirmacao) {
        $erro = 'A confirmacao da senha nao confere.';
    } else {
        $consulta = conectar()->prepare('SELECT id FROM users WHERE email = ?');
        $consulta->execute([$email]);
        if ($consulta->fetch()) {
            $erro = 'Este e-mail ja esta cadastrado.';
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $inserir = conectar()->prepare(
                'INSERT INTO users (nome, email, password_hash, perfil) VALUES (?, ?, ?, ?)'
            );
            $inserir->execute([$nome, $email, $senhaHash, 'funcionario']);
            $mensagem = 'Cadastro realizado. Faca login.';
        }
    }
}
require_once __DIR__ . '/../includes/cabecalho.php';
?>
<section class="caixa">
    <h2>Cadastro de funcionario</h2>
    <?php if ($erro): ?><p class="erro"><?= escapar($erro) ?></p><?php endif; ?>
    <?php if ($mensagem): ?><p class="sucesso"><?= escapar($mensagem) ?></p><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= escapar(csrfToken()) ?>">
        <label>Nome</label>
        <input name="nome" required maxlength="100">
        <label>E-mail</label>
        <input type="email" name="email" required maxlength="150">
        <label>Senha</label>
        <input type="password" name="senha" required minlength="6">
        <label>Confirmacao da senha</label>
        <input type="password" name="confirmacao" required minlength="6">
        <button type="submit">Cadastrar</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/rodape.php'; ?>
