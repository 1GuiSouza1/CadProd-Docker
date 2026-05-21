<?php
include "conexao.php";

$nome = $_POST["nome"];
$preco = $_POST["preco"];

$sql = "INSERT INTO produtos (nome, preco) VALUES ('$nome', '$preco')";

$conn->query($sql);

header("Location: index.php");
exit;
?>