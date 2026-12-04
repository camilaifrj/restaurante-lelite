<?php
session_start();
include "includes/conexao.php";
$erro = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    if (strlen($senha) < 6) {
        $erro = "A senha precisa ter pelo menos 6 caracteres.";
    } else {
        $verifica = mysqli_prepare($conexao, "SELECT id FROM usuarios WHERE email = ?");
        mysqli_stmt_bind_param($verifica, "s", $email);
        mysqli_stmt_execute($verifica);
        $resultado = mysqli_stmt_get_result($verifica);

        if (mysqli_num_rows($resultado) > 0) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, 'cliente')";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $nome, $email, $senhaHash);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?cadastro=ok");
                exit;
            } else {
                $erro = "Não foi possível realizar o cadastro.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Criar conta | Lelité</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body class="pagina-form">

<?php include "includes/cabecalho.php"; ?>

<main class="formulario-pagina">
    <img src="imagens/logo-lelite.webp" class="logo-form" alt="Lelité">
    <p class="sobretitulo">FAÇA PARTE DA LELITÉ</p>
    <h1>Criar sua conta</h1>
    <?php if ($erro != ""): ?>
        <p class="erro"> <?php echo htmlspecialchars($erro); ?> </p>
        <?php endif; ?>
    <form method="POST" class="formulario" id="formCadastro">
        <label>Nome completo<input type="text" name="nome" required></label>
        <label>E-mail<input type="email" name="email" required></label>
        <label>Senha<input type="password" name="senha" id="senhaCadastro" minlength="6" required></label>
        <button class="botao botao-vinho" type="submit">Criar conta</button>
    </form>
    <p>Já possui cadastro? <a href="login.php">Entrar</a>.</p>
</main>

<script src="js/script.js"> </script>

</body>
</html>