<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $consulta = conectar()->prepare('SELECT * FROM users WHERE email = ?');
    $consulta->execute([$email]);
    $usuario = $consulta->fetch();
    if ($usuario && password_verify($senha, $usuario['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id' => (int) $usuario['id'],
            'nome' => $usuario['nome'],
            'perfil' => $usuario['perfil'],
        ];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: painel.php');
        exit;
    }
    $erro = 'E-mail ou senha invalidos.';
}
require_once __DIR__ . '/../includes/cabecalho.php';
?>
<section class="caixa">
    <h2>Login</h2>
    <?php if ($erro): ?><p class="erro"><?= escapar($erro) ?></p><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= escapar(csrfToken()) ?>">
        <label>E-mail</label>
        <input type="email" name="email" required maxlength="150">
        <label>Senha</label>
        <input type="password" name="senha" required>
        <button type="submit">Entrar</button>
    </form>
    <p><a href="cadastro.php">Criar conta de funcionario</a></p>
</section>
<?php require_once __DIR__ . '/../includes/rodape.php'; ?>
