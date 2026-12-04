<?php
session_start(); include "../includes/conexao.php"; include "../includes/funcoes.php"; protegerAdmin();
$id = (int)$_POST["id"];
$status = $_POST["status"];
$permitidos = ["Recebido", "Em preparo", "Pronto", "Cancelado"];
if (in_array($status, $permitidos)) {
    $stmt = mysqli_prepare($conexao, "UPDATE pedidos SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    mysqli_stmt_execute($stmt);
}
header("Location: pedidos.php");
exit;
?>