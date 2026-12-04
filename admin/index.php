<?php
session_start();
include "../includes/conexao.php";
include "../includes/funcoes.php";
protegerAdmin();
$pedidos = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(*) AS total FROM pedidos"));
$produtos = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(*) AS total FROM produtos WHERE ativo = 1"));
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Administração | Lelité</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>

<header class="topo">
    <a href="../index.php" class="marca"> <img src="../imagens/logo-lelite.webp" alt="Lelité"> </a>
    <nav class="menu-topo">
        <a href="pedidos.php">Pedidos</a>
        <a href="cardapio.php">Cardápio</a>
        <a href="../index.php">Ver site</a>
    </nav>
    <a href="../logout.php" class="link-entrar">Sair</a>
</header>

<main class="pagina-conteudo">
    <p class="sobretitulo">ÁREA RESTRITA</p>
    <h1 class="titulo-pagina">Painel administrativo</h1>
<div class="painel-resumo">
    <div>
        <span>Pedidos cadastrados</span><strong><?php echo $pedidos["total"]; ?></strong>
    </div>
    <div>
        <span>Itens no cardápio</span>
        <strong><?php echo $produtos["total"]; ?></strong>
    </div>
</div>
<div class="atalhos-admin">
    <a href="pedidos.php">Gerenciar pedidos →</a>
    <a href="cardapio.php">Gerenciar cardápio →</a>
    <a href="adicionar.php">Adicionar prato →</a>
</div>
</main>

</body>
</html>