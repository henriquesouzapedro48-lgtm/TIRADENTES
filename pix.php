<?php
include "config.php";
$id = $_GET['id'];

$result = $conn->query("SELECT * FROM produtos WHERE id=$id");
$row = $result->fetch_assoc();
?>

<h1>Pagamento PIX</h1>

<h2><?php echo $row['nome']; ?></h2>
<p>Valor: R$ <?php echo $row['preco']; ?></p>

<p>Chave PIX:</p>
<h3>henriquesouzapedro48@gmail.com</h3>

<p>Envie o comprovante para o Discord da Tiradentes.</p>