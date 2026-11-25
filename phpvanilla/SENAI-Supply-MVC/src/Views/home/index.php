<?php

use App\Core\Csrf;

$nome = $_SESSION['usuario']['nome'] ?? 'Usuário';
$perfil = $_SESSION['usuario']['perfil'] ?? '';

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Início - SENAI Supply</title>
</head>
<body>
    <h1>SENAI Supply</h1>

    <h2>
        Bem-vindo,
        <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>!
    </h2>

    <p>
        Perfil:
        <?= htmlspecialchars($perfil, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <h2>Resumo do estoque</h2>

    <p>
        Total de produtos:
        <?= (int) ($totalProdutos ?? 0) ?>
    </p>

    <p>
        Quantidade total em estoque:
        <?= (int) ($totalEstoque ?? 0) ?>
    </p>

    <a href="/produtos">Ver produtos</a>

    <form action="/sair" method="POST">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit">Sair</button>
    </form>
</body>
</html>