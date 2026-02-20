<?php
session_start();

$conn = new mysqli("localhost", "root", "", "loja_rp");

if ($conn->connect_error) {
    die("Erro na conexão");
}

$admin_user = "admin";
$admin_pass = "123456";
?>