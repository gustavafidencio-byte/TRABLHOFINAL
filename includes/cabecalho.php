<?php $usuario = $_SESSION['usuario'] ?? null; ?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Chamados</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <h1>Sistema de Chamados</h1>
    <?php if ($usuario): ?>
        <nav>
            <a href="painel.php">Painel</a>
            <a href="chamado_novo.php">Novo chamado</a>
            <?php if ($usuario['perfil'] === 'administrador'): ?>
                <a href="administracao.php">Administracao</a>
            <?php endif; ?>
            <a href="logout.php">Sair</a>
        </nav>
    <?php endif; ?>
</header>
<main>
