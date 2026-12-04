<?php

// IMPORTANTE !!!
// Execute este arquivo uma única vez pelo navegador e depois apague, pois serve para criar a conta do adm

include "includes/conexao.php";
$email = "admin@lelite.com";
$consulta = mysqli_prepare($conexao, "SELECT id FROM usuarios WHERE email = ?");
mysqli_stmt_bind_param($consulta, "s", $email);
mysqli_stmt_execute($consulta);

if (mysqli_num_rows(mysqli_stmt_get_result($consulta)) == 0) {
    $nome = "Administrador Lelité";
    $senha = password_hash("admin123", PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conexao, "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, 'admin')");
    mysqli_stmt_bind_param($stmt, "sss", $nome, $email, $senha);
    if (mysqli_stmt_execute($stmt)) {
        echo "Administrador criado! E-mail: admin@lelite.com | Senha: admin123. Apague criar_admin.php agora.";
    } else { echo "Não foi possível criar o administrador."; }
} else { echo "Já existe uma conta com esse e-mail. Apague criar_admin.php."; }
?>