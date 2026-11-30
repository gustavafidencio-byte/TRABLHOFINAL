<?php
require_once __DIR__ . '/../includes/bootstrap.php';
exigirAdmin();
$pdo = conectar();
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';
    $resposta = trim($_POST['resposta'] ?? '');
    $statusPermitidos = ['pendente', 'em_atendimento', 'resolvido'];
    if (!$id || !in_array($status, $statusPermitidos, true)) {
        http_response_code(400);
        exit('Dados invalidos.');
    }
    $atualizar = $pdo->prepare(
        'UPDATE tickets SET status = ?, resposta = ? WHERE id = ?'
    );
    $atualizar->execute([$status, $resposta !== '' ? $resposta : null, $id]);
    $mensagem = 'Chamado atualizado.';
}

$chamados = $pdo->query(
    'SELECT tickets.*, users.nome AS autor
     FROM tickets JOIN users ON users.id = tickets.user_id
     ORDER BY tickets.created_at DESC'
)->fetchAll();
$chamadoSelecionado = null;
$idSelecionado = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($idSelecionado) {
    foreach ($chamados as $chamado) {
        if ((int) $chamado['id'] === $idSelecionado) {
            $chamadoSelecionado = $chamado;
            break;
        }
    }
}

require_once __DIR__ . '/../includes/cabecalho.php';
?>
<h2>Administracao</h2>
<?php if ($mensagem): ?><p class="sucesso"><?= escapar($mensagem) ?></p><?php endif; ?>
<?php if ($chamadoSelecionado): ?>
    <section class="caixa">
        <h3><?= escapar($chamadoSelecionado['titulo']) ?></h3>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= escapar(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= (int) $chamadoSelecionado['id'] ?>">
            <label>Status</label>
            <select name="status">
                <?php foreach (['pendente', 'em_atendimento', 'resolvido'] as $status): ?>
                    <option value="<?= $status ?>" <?= $chamadoSelecionado['status'] === $status ? 'selected' : '' ?>>
                        <?= ucfirst(str_replace('_', ' ', $status)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label>Resposta do administrador</label>
            <textarea name="resposta"><?= escapar($chamadoSelecionado['resposta'] ?? '') ?></textarea>
            <button type="submit">Atualizar chamado</button>
        </form>
    </section>
<?php endif; ?>
<table>
    <tr><th>Chamado</th><th>Autor</th><th>Prioridade</th><th>Status</th><th>Acao</th></tr>
    <?php foreach ($chamados as $chamado): ?>
        <tr>
            <td><?= escapar($chamado['titulo']) ?></td>
            <td><?= escapar($chamado['autor']) ?></td>
            <td><?= escapar($chamado['prioridade']) ?></td>
            <td><?= escapar(str_replace('_', ' ', $chamado['status'])) ?></td>
            <td>
                <a class="botao" href="administracao.php?id=<?= (int) $chamado['id'] ?>">Gerenciar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php require_once __DIR__ . '/../includes/rodape.php'; ?>
