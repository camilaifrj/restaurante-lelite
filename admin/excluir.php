<?php
session_start();
include "../includes/conexao.php";
include "../includes/funcoes.php";
protegerAdmin();
$id = (int)$_GET["id"];
$stmt = mysqli_prepare($conexao, "UPDATE produtos SET ativo = 0 WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
header("Location: cardapio.php");
exit;
?>