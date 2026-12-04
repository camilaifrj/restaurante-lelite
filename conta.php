<?php
session_start(); include "includes/conexao.php"; include "includes/funcoes.php"; protegerPagina();
$id = $_SESSION["usuario_id"];
$stmt = mysqli_prepare($conexao, "SELECT nome, email, foto FROM usuarios WHERE id = ?");
$caminhoFoto = "imagens/perfil-padrao.svg";

if (!empty($_SESSION["usuario_foto"])) {
    $nomeFoto = basename($_SESSION["usuario_foto"]);
    $arquivo = __DIR__ . "/uploads/perfis/" . $nomeFoto;
    if (file_exists($arquivo)) {
        $caminhoFoto = "uploads/perfis/" . rawurlencode($nomeFoto);
    }
}

mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt);
$usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $foto = $usuario["foto"];
    $senhaNova = $_POST["senha"];

    if (!empty($_FILES["foto"]["name"])) {
        $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        $permitidas = ["jpg", "jpeg", "png", "webp"];
        if (in_array($extensao, $permitidas) && $_FILES["foto"]["size"] <= 2 * 1024 * 1024) {
            $foto = "perfil_" . $id . "_" . time() . "." . $extensao;
            move_uploaded_file($_FILES["foto"]["tmp_name"], "uploads/perfis/" . $foto);
        } else { $erro = "Envie uma imagem JPG, PNG ou WEBP de até 2 MB."; }
    }

    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {

    $nomeFoto = time() . "_" . basename($_FILES["foto"]["name"]);

    $pasta = "uploads/perfis/";

    if (!is_dir($pasta)) {
        mkdir($pasta, 0777, true);
    }

    $destino = $pasta . $nomeFoto;

    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $destino)) {

        $sql = "UPDATE usuarios SET foto = ? WHERE id = ?";

        $stmt = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param($stmt, "si", $nomeFoto, $idUsuario);

        mysqli_stmt_execute($stmt);

        $_SESSION["usuario_foto"] = $nomeFoto;
    }
}

    if ($erro == "") {
        if ($senhaNova != "") {
            $hash = password_hash($senhaNova, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nome = ?, email = ?, senha = ?, foto = ? WHERE id = ?";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ssssi", $nome, $email, $hash, $foto, $id);
        } else {
            $sql = "UPDATE usuarios SET nome = ?, email = ?, foto = ? WHERE id = ?";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "sssi", $nome, $email, $foto, $id);
        }
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION["usuario_nome"] = $nome;
            $_SESSION["usuario_email"] = $email;
            $_SESSION["usuario_foto"] = $foto;
            header("Location: conta.php?salvo=1"); exit;
        } else { $erro = "Não foi possível atualizar seus dados. Verifique se o e-mail já está em uso."; }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Minha conta | Lelité</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>

<?php include "includes/cabecalho.php"; ?>

<main class="formulario-pagina">
<p class="sobretitulo">SEUS DADOS</p>
<h1>Minha conta</h1>
<?php if ($erro): ?>
    <p class="erro"> <?php echo htmlspecialchars($erro); ?> </p> 
<?php endif; ?>

<div class="perfil-atual">
    <img src="<?php echo htmlspecialchars($caminhoFoto); ?>" alt="Foto de perfil">
    <span>Foto atual da sua conta</span>
</div>

<?php if (isset($_GET["salvo"])): ?>
    <p class="sucesso">Dados atualizados com sucesso.</p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="formulario">
    <label>Foto de perfil<input type="file" name="foto" accept="image/png,image/jpeg,image/webp"></label>
    <label>Nome<input type="text" name="nome" value="<?php echo htmlspecialchars($usuario["nome"]); ?>" required></label>
    <label>E-mail<input type="email" name="email" value="<?php echo htmlspecialchars($usuario["email"]); ?>" required></label>
    <label>Nova senha <small>(deixe em branco para manter a atual)</small>
    <input type="password" name="senha" minlength="6"></label>
    <button class="botao botao-vinho">Salvar alterações</button>
</form>
</main>

</body>
</html>