<?php
include "config.php";

if($_POST){
    if($_POST['user']==$admin_user && $_POST['pass']==$admin_pass){
        $_SESSION['admin']=true;
        header("Location: admin.php");
    } else {
        echo "Login inválido";
    }
}
?>

<form method="POST">
<h2>Login Admin</h2>
<input name="user" placeholder="Usuário"><br><br>
<input name="pass" type="password" placeholder="Senha"><br><br>
<button>Entrar</button>
</form>