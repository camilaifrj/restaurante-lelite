<?php
session_start();
include "../includes/conexao.php";
include "../includes/funcoes.php";
protegerAdmin();

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$stmt = mysqli_prepare($conexao, "SELECT * FROM produtos WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$produto = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$produto) {
    die("Prato não encontrado.");
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $descricao = trim($_POST["descricao"]);
    $preco = str_replace(",", ".", $_POST["preco"]);
    $categoria = $_POST["categoria"];
    $foto = $produto["foto"];
    $pastaFotos = __DIR__ . "/../uploads/pratos/";

    if (!is_dir($pastaFotos)) {
        mkdir($pastaFotos, 0777, true);
    }

    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] != 4) {
        if ($_FILES["foto"]["error"] != 0) {
            $erro = "Ocorreu um erro no envio da foto. Tente uma imagem menor.";
        } else {
            $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
            $tiposPermitidos = ["jpg", "jpeg", "png", "webp"];

            if (!in_array($extensao, $tiposPermitidos)) {
                $erro = "Formato inválido. Escolha uma foto JPG, PNG ou WEBP.";
            } elseif ($_FILES["foto"]["size"] > 3 * 1024 * 1024) {
                $erro = "A foto deve ter no máximo 3 MB.";
            } elseif (getimagesize($_FILES["foto"]["tmp_name"]) === false) {
                $erro = "O arquivo enviado não é uma imagem válida.";
            } else {
                $novaFoto = "prato_" . uniqid() . "." . $extensao;
                $destino = $pastaFotos . $novaFoto;

                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $destino)) {
                    $foto = $novaFoto;
                } else {
                    $erro = "Não foi possível salvar a foto. Verifique a pasta uploads/pratos.";
                }
            }
        }
    }

    if ($erro == "") {
        $stmt = mysqli_prepare($conexao, "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, categoria = ?, foto = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssdssi", $nome, $descricao, $preco, $categoria, $foto, $id);

        if (mysqli_stmt_execute($stmt)) {
            // Apaga a foto antiga somente depois de salvar a nova no banco.
            if ($foto != $produto["foto"] && !empty($produto["foto"])) {
                $fotoAntiga = $pastaFotos . $produto["foto"];
                if (file_exists($fotoAntiga)) {
                    unlink($fotoAntiga);
                }
            }
            header("Location: cardapio.php");
            exit;
        } else {
            $erro = "Não foi possível atualizar o prato.";
            if ($foto != $produto["foto"] && file_exists($pastaFotos . $foto)) {
                unlink($pastaFotos . $foto);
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
    <title>Editar prato | Lelité</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header class="topo">
    <a href="index.php" class="marca"><img src="../imagens/logo-lelite.webp" alt="Lelité"></a>
    <a href="cardapio.php" class="link-entrar">Voltar</a>
</header>
<main class="formulario-pagina">
    <p class="sobretitulo">CARDÁPIO</p>
    <h1>Editar prato</h1>
    <?php if ($erro): ?><p class="erro"><?php echo htmlspecialchars($erro); ?></p><?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="formulario">
        <label>Nome
            <input type="text" name="nome" value="<?php echo htmlspecialchars($produto["nome"]); ?>" required>
        </label>
        <label>Descrição
            <textarea name="descricao" rows="4" required><?php echo htmlspecialchars($produto["descricao"]); ?></textarea>
        </label>
        <label>Preço
            <input type="number" name="preco" min="0.01" step="0.01" value="<?php echo htmlspecialchars($produto["preco"]); ?>" required>
        </label>
        <label>Categoria
            <select name="categoria">
                <?php foreach (["Entradas", "Pratos principais", "Pizzas artesanais", "Sobremesas"] as $cat): ?>
                    <option <?php if ($produto["categoria"] == $cat) echo "selected"; ?>><?php echo $cat; ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Trocar foto (opcional — JPG, PNG ou WEBP até 3 MB)
            <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        </label>
        <button class="botao botao-vinho">Salvar alterações</button>
    </form>
</main>
</body>
</html>
