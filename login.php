<?php
session_start();
include "includes/conexao.php";
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    $sql = "SELECT id, nome, email, senha, tipo, foto FROM usuarios WHERE email = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) == 1) {
        $usuario = mysqli_fetch_assoc($resultado);
        if (password_verify($senha, $usuario["senha"])) {
            session_regenerate_id(true);
            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["usuario_nome"] = $usuario["nome"];
            $_SESSION["usuario_email"] = $usuario["email"];
            $_SESSION["usuario_tipo"] = $usuario["tipo"];
            $_SESSION["usuario_foto"] = $usuario["foto"];
            header("Location: index.php");
            exit;
        }
    }
    $erro = "E-mail ou senha incorretos.";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Entrar | Lelité</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body class="pagina-form">

<?php include "includes/cabecalho.php"; ?>

<main class="formulario-pagina">
    <img src="imagens/logo-lelite.webp" class="logo-form" alt="Lelité">
    <p class="sobretitulo">BEM-VINDO DE VOLTA</p>
    <h1>Entrar na sua conta</h1>
    <?php if ($erro != ""): ?>
        <p class="erro"> <?php echo $erro; ?> </p>
        <?php endif; ?>
    <form method="POST" class="formulario">
        <label>E-mail<input type="email" name="email" required></label>
        <label>Senha<input type="password" name="senha" required></label>
        <button class="botao botao-vinho" type="submit">Entrar</button>
    </form>
    <p>Ainda não tem conta? <a href="cadastro.php"> Cadastre-se!! </a>.</p>
</main>

</body>
</html>