<?php
session_start();
include "../includes/conexao.php";
include "../includes/funcoes.php";
protegerAdmin();

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $descricao = trim($_POST["descricao"]);
    $preco = str_replace(",", ".", $_POST["preco"]);
    $categoria = $_POST["categoria"];
    $foto = "";
    $pastaFotos = __DIR__ . "/../uploads/pratos/";

    if (!is_dir($pastaFotos)) {
        mkdir($pastaFotos, 0777, true);
    }

    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        $tiposPermitidos = ["jpg", "jpeg", "png", "webp"];

        if (!in_array($extensao, $tiposPermitidos)) {
            $erro = "Formato inválido. Escolha uma foto JPG, PNG ou WEBP.";
        } elseif ($_FILES["foto"]["size"] > 3 * 1024 * 1024) {
            $erro = "A foto deve ter no máximo 3 MB.";
        } elseif (getimagesize($_FILES["foto"]["tmp_name"]) === false) {
            $erro = "O arquivo enviado não é uma imagem válida.";
        } else {
            $foto = "prato_" . uniqid() . "." . $extensao;
            $destino = $pastaFotos . $foto;

            if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $destino)) {
                $erro = "Não foi possível salvar a foto. Verifique a pasta uploads/pratos.";
                $foto = "";
            }
        }
    } else {
        $erro = "Selecione uma foto para o prato.";
        if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] != 4) {
            $erro = "Ocorreu um erro no envio da foto. Tente uma imagem menor.";
        }
    }

    if ($erro == "") {
        $stmt = mysqli_prepare($conexao, "INSERT INTO produtos (nome, descricao, preco, categoria, foto, ativo) VALUES (?, ?, ?, ?, ?, 1)");
        mysqli_stmt_bind_param($stmt, "ssdss", $nome, $descricao, $preco, $categoria, $foto);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: cardapio.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar prato no banco de dados.";
            if ($foto != "" && file_exists($pastaFotos . $foto)) {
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
    <title>Adicionar prato | Lelité</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header class="topo">
    <a href="index.php" class="marca"><img src="../imagens/logo-lelite.webp" alt="Lelité"></a>
    <a href="cardapio.php" class="link-entrar">Voltar</a>
</header>
<main class="formulario-pagina">
    <p class="sobretitulo">CARDÁPIO</p>
    <h1>Adicionar prato</h1>
    <?php if ($erro): ?><p class="erro"><?php echo htmlspecialchars($erro); ?></p><?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="formulario">
        <label>Nome do prato
            <input type="text" name="nome" required>
        </label>
        <label>Descrição
            <textarea name="descricao" rows="4" required></textarea>
        </label>
        <label>Preço (ex.: 39.90)
            <input type="number" name="preco" min="0.01" step="0.01" required>
        </label>
        <label>Categoria
            <select name="categoria" required>
                <option>Entradas</option>
                <option>Pratos principais</option>
                <option>Pizzas artesanais</option>
                <option>Sobremesas</option>
            </select>
        </label>
        <label>Foto do prato (JPG, PNG ou WEBP — até 3 MB)
            <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
        </label>
        <button class="botao botao-vinho">Salvar prato</button>
    </form>
</main>
</body>
</html>
