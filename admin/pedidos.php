<?php
session_start();
include "../includes/conexao.php";
include "../includes/funcoes.php";
protegerAdmin();
$sql = "SELECT p.id, p.data_pedido, p.total, p.status, u.nome, u.email FROM pedidos p INNER JOIN usuarios u ON p.usuario_id = u.id ORDER BY p.data_pedido DESC";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pedidos | Lelité</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>

<header class="topo">
    <a href="index.php" class="marca">
        <img src="../imagens/logo-lelite.webp" alt="Lelité">
    </a>
    <nav class="menu-topo">
        <a href="index.php">Painel</a>
        <a href="cardapio.php">Cardápio</a>
    </nav>
    <a href="../logout.php" class="link-entrar">Sair</a>
</header>

<main class="pagina-conteudo">
    <p class="sobretitulo">ÁREA ADMINISTRATIVA</p>
    <h1 class="titulo-pagina">Pedidos recebidos</h1>
<div class="tabela-responsiva">
    <table>
        <tr>
            <th>Pedido</th>
            <th>Cliente</th>
            <th>Data</th>
            <th>Total</th>
            <th>Status</th>
            <th>Ação</th>
        </tr>
<?php while ($pedido = mysqli_fetch_assoc($resultado)): ?>
<tr>
    <td>
        #<?php echo $pedido["id"]; ?></td><td><?php echo htmlspecialchars($pedido["nome"]); ?>
        <br>
        <small><?php echo htmlspecialchars($pedido["email"]); ?></small>
    </td>
    <td>
        <?php echo date("d/m/Y H:i", strtotime($pedido["data_pedido"])); ?>
    </td>
    <td>
        <?php echo moeda($pedido["total"]); ?>
    </td>
    <td>
        <?php echo htmlspecialchars($pedido["status"]); ?>
    </td>
    <td>
<form method="POST" action="atualizar_pedido.php" class="acao-status">
    <input type="hidden" name="id" value="<?php echo $pedido["id"]; ?>">
    <select name="status">
        <option>Recebido</option>
        <option>Em preparo</option>
        <option>Pronto</option>
        <option>Cancelado</option>
    </select>
    <button class="botao-pequeno">Atualizar</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
</main>

</body>
</html>