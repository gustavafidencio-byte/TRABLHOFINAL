<?php
require_once __DIR__ . '/../config/database.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $pdo->exec('CREATE DATABASE IF NOT EXISTS chamados CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE chamados');
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    $partes = array_filter(array_map('trim', explode(';', $schema)));
    foreach ($partes as $parte) {
        if (stripos($parte, 'CREATE DATABASE') !== false
            || stripos($parte, 'USE chamados') !== false) {
            continue;
        }
        $pdo->exec($parte);
    }

    $usuarios = [
        ['Carlos', 'carlos@empresa.local', '123456', 'funcionario'],
        ['Mariana', 'mariana@empresa.local', '123456', 'funcionario'],
        ['Roberto', 'roberto@empresa.local', '123456', 'administrador'],
    ];
    $inserir = $pdo->prepare(
        'INSERT INTO users (nome, email, password_hash, perfil) VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE nome = VALUES(nome)'
    );
    foreach ($usuarios as $usuario) {
        $inserir->execute([$usuario[0], $usuario[1], password_hash($usuario[2], PASSWORD_DEFAULT), $usuario[3]]);
    }

    $carlos = $pdo->query("SELECT id FROM users WHERE email = 'carlos@empresa.local'")->fetchColumn();
    $mariana = $pdo->query("SELECT id FROM users WHERE email = 'mariana@empresa.local'")->fetchColumn();
    $count = $pdo->query('SELECT COUNT(*) FROM tickets')->fetchColumn();
    if ((int) $count === 0) {
        $chamado = $pdo->prepare(
            'INSERT INTO tickets (user_id, titulo, descricao, categoria, prioridade, status)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $chamado->execute([$carlos, 'Impressora indisponivel', 'A impressora nao imprime.', 'hardware', 'alta', 'pendente']);
        $chamado->execute([$mariana, 'Falha de conexao', 'Nao consigo acessar a rede.', 'rede', 'media', 'em_atendimento']);
        $chamado->execute([$carlos, 'Computador lento', 'O computador demora para iniciar.', 'hardware', 'media', 'pendente']);
        $chamado->execute([$mariana, 'Instalacao de software', 'Solicito a instalacao do editor.', 'software', 'baixa', 'resolvido']);
    }
    echo "Banco inicializado com sucesso.\n";
} catch (Exception $erro) {
    echo "Erro: " . $erro->getMessage() . "\n";
}
