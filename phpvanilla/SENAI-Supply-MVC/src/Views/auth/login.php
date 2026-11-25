<?php

declare(strict_types=1);

use App\Core\Csrf;

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - SENAI Supply</title>
</head>
<body>
    <h1>SENAI Supply</h1>
    <h2>Entrar no sistema</h2>

    <?php if (!empty($_SESSION['erro'])): ?>
        <p>
            <?= htmlspecialchars(
                $_SESSION['erro'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </p>
        <?php unset($_SESSION['erro']); ?>
    <?php endif; ?>

    <form action="/login" method="POST">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(Csrf::token()) ?>"
        >

        <label for="email">E-mail:</label>
        <input
            type="email"
            id="email"
            name="email"
            required
        >

        <label for="senha">Senha:</label>
        <input
            type="password"
            id="senha"
            name="senha"
            required
        >

        <button type="submit">Entrar</button>
    </form>
</body>
</html>