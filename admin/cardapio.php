<?php
session_start();
include "../includes/conexao.php";
include "../includes/funcoes.php";
protegerAdmin();
$resultado = mysqli_query($conexao, "SELECT * FROM produtos ORDER BY categoria, nome");
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cardápio | Lelité</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>

<header class="topo">
    <a href="index.php" class="marca"><img src="../imagens/logo-lelite.webp" alt="Lelité">
</a><nav class="menu-topo">
    <a href="index.php">Painel</a>
    <a href="pedidos.php">Pedidos</a>
</nav>
<a href="../logout.php" class="link-entrar">Sair</a>
</header>

<main class="pagina-conteudo">
    <p class="sobretitulo">ÁREA ADMINISTRATIVA</p>
    <h1 class="titulo-pagina">Gerenciar cardápio</h1>
    <p><a href="adicionar.php" class="botao botao-vinho">+ Adicionar prato</a></p>
<div class="tabela-responsiva">
    <table>
        <tr>
            <th>Foto</th>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Preço</th>
            <th>Disponível</th>
            <th>Ações</th>
        </tr>
<?php while ($p = mysqli_fetch_assoc($resultado)): ?>
    <tr>
        <td>
            <img class="miniatura" src="../<?php echo htmlspecialchars(fotoProduto($p["foto"])); ?>" alt="">
        </td>
        <td>
            <?php echo htmlspecialchars($p["nome"]); ?>
        </td>
        <td>
            <?php echo htmlspecialchars($p["categoria"]); ?>
        </td>
        <td>
            <?php echo moeda($p["preco"]); ?>
        </td>
            <td>
                <?php echo $p["ativo"] ? "Sim" : "Não"; ?>
            </td>
            <td>
                <a href="editar.php?id=<?php echo $p["id"]; ?>">Editar</a> <a href="excluir.php?id=<?php echo $p["id"]; ?>" onclick="return confirm('Deseja remover este prato?')">Remover</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </table>
    </div>
</main>

</body>
</html>