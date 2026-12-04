<?php
session_start();
include "includes/conexao.php";
include "includes/funcoes.php"; protegerPagina();
$id = $_SESSION["usuario_id"];
$stmt = mysqli_prepare($conexao, "SELECT id, data_pedido, total, status FROM pedidos WHERE usuario_id = ? ORDER BY data_pedido DESC");
mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Meus pedidos | Lelité</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>

<?php include "includes/cabecalho.php"; ?>

<main class="pagina-conteudo">
<p class="sobretitulo">ACOMPANHE SEUS PEDIDOS</p>
<h1 class="titulo-pagina">Meus pedidos</h1>
<?php if (isset($_GET["pedido"])): ?>
    <p class="sucesso">Pedido realizado com sucesso!</p>
    <?php endif; ?>
<?php if (mysqli_num_rows($resultado) > 0): ?>
    <div class="tabela-responsiva">
        <table>
            <tr>
                <th>Pedido</th>
                <th>Data</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
<?php while ($pedido = mysqli_fetch_assoc($resultado)): ?><tr>
    <td>#<?php echo $pedido["id"]; ?></td>
    <td><?php echo date("d/m/Y H:i", strtotime($pedido["data_pedido"])); ?></td>
    <td><?php echo moeda($pedido["total"]); ?></td>
    <td><span class="status"><?php echo htmlspecialchars($pedido["status"]); ?></span>
</td>
</tr><?php endwhile; ?>
</table>
</div>
<?php else: ?>
    <p>Você ainda não fez nenhum pedido.</p>
    <?php endif; ?>
</main>

<?php include "includes/rodape.php"; ?>

</body>
</html>