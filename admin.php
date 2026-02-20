<?php
include "config.php";
if(!isset($_SESSION['admin'])) header("Location: login.php");
?>

<h1>Painel Admin</h1>
<a href="logout.php">Sair</a>

<h2>Adicionar Produto</h2>

<form action="salvar_produto.php" method="POST">
Nome:<br>
<input name="nome"><br><br>
Descrição:<br>
<textarea name="descricao"></textarea><br><br>
Preço:<br>
<input name="preco"><br><br>
<button>Salvar Produto</button>
</form>