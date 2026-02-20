<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>Loja GTA RP</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1>🔥 LOJA TIRADENTES RP</h1>
  <a href="login.php" class="btn">Painel Admin</a>
</header>

<div class="produtos">
<?php
$result = $conn->query("SELECT * FROM produtos");
while($row = $result->fetch_assoc()){
    echo "
    <div class='card'>
        <h2>{$row['nome']}</h2>
        <p>{$row['descricao']}</p>
        <h3>R$ {$row['preco']}</h3>
        <a href='pix.php?id={$row['id']}' class='comprar'>Comprar via PIX</a>
    </div>
    ";
}
?>
</div>

</body>
</html>