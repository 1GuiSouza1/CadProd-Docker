<?php
include "conexao.php";

$resultado = $conn->query("SELECT * FROM produtos");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produtos</title>
</head>
<body>

<h1>Cadastro de Produtos</h1>

<form action="salvar.php" method="POST">
    <input type="text" name="nome" placeholder="Nome do produto" required>
    <input type="number" step="0.01" name="preco" placeholder="Preço" required>
    <button type="submit">Salvar</button>
</form>

<h2>Produtos cadastrados</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Preço</th>
    </tr>

    <?php while ($produto = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?= $produto["id"] ?></td>
            <td><?= $produto["nome"] ?></td>
            <td>R$ <?= number_format($produto["preco"], 2, ",", ".") ?></td>
        </tr>
    <?php } ?>
</table>

</body>
</html>