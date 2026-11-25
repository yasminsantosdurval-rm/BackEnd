<?php

use App\Core\Csrf;

$perfil = $_SESSION['usuario']['perfil'] ?? '';

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Produtos - SENAI Supply</title>
</head>
<body>
    <h1>Produtos cadastrados</h1>

    <a href="/">Voltar ao início</a>

    <?php if (!empty($_SESSION['mensagem'])): ?>
        <p>
            <?= htmlspecialchars($_SESSION['mensagem'], ENT_QUOTES, 'UTF-8') ?>
        </p>
        <?php unset($_SESSION['mensagem']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['erro'])): ?>
        <p>
            <?= htmlspecialchars($_SESSION['erro'], ENT_QUOTES, 'UTF-8') ?>
        </p>
        <?php unset($_SESSION['erro']); ?>
    <?php endif; ?>

    <table border="1">
        <tr>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Preço</th>
            <th>Estoque</th>
        </tr>

        <?php foreach ($produtos as $produto): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?>
                </td>

                <td>
                    <?= htmlspecialchars($produto['categoria'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                </td>

                <td>
                    <?php if (isset($produto['preco'])): ?>
                        R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>

                <td><?= (int) $produto['estoque'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if (in_array($perfil, ['admin', 'almoxarife'], true)): ?>
        <h2>Registrar movimentação</h2>

        <form action="/movimentacoes" method="POST">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="produto_id">Produto:</label>
            <select name="produto_id" id="produto_id" required>
                <?php foreach ($produtos as $produto): ?>
                    <option value="<?= (int) $produto['id'] ?>">
                        <?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="tipo">Tipo:</label>
            <select name="tipo" id="tipo" required>
                <option value="entrada">Entrada</option>
                <option value="saida">Saída</option>
            </select>

            <label for="quantidade">Quantidade:</label>
            <input
                type="number"
                name="quantidade"
                id="quantidade"
                min="1"
                required
            >

            <label for="motivo">Motivo:</label>
            <input
                type="text"
                name="motivo"
                id="motivo"
                required
            >

            <button type="submit">Registrar</button>
        </form>
    <?php endif; ?>
</body>
</html>