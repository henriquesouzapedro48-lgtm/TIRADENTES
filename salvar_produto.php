<?php
include "config.php";

$nome = $_POST['nome'];
$desc = $_POST['descricao'];
$preco = $_POST['preco'];

$conn->query("INSERT INTO produtos (nome, descricao, preco) 
VALUES ('$nome','$desc','$preco')");

header("Location: admin.php");
?>