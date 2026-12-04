<?php
session_start();
include "includes/conexao.php";
include "includes/funcoes.php";
protegerPagina();

if (empty($_SESSION["carrinho"])) {
    header("Location: carrinho.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $total = 0;
    $itens = [];
    foreach ($_SESSION["carrinho"] as $id => $quantidade) {
        $stmt = mysqli_prepare($conexao, "SELECT id, nome, preco FROM produtos WHERE id = ? AND ativo = 1");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        if ($produto = mysqli_fetch_assoc($resultado)) {
            $produto["quantidade"] = $quantidade;
            $total += $produto["preco"] * $quantidade;
            $itens[] = $produto;
        }
    }

    mysqli_begin_transaction($conexao);
    $usuarioId = $_SESSION["usuario_id"];
    $sqlPedido = "INSERT INTO pedidos (usuario_id, total, status) VALUES (?, ?, 'Recebido')";
    $stmtPedido = mysqli_prepare($conexao, $sqlPedido);
    mysqli_stmt_bind_param($stmtPedido, "id", $usuarioId, $total);

    if (mysqli_stmt_execute($stmtPedido)) {
        $pedidoId = mysqli_insert_id($conexao);
        $ok = true;
        foreach ($itens as $item) {
            $sqlItem = "INSERT INTO pedido_itens (pedido_id, produto_id, nome_produto, quantidade, preco) VALUES (?, ?, ?, ?, ?)";
            $stmtItem = mysqli_prepare($conexao, $sqlItem);
            mysqli_stmt_bind_param($stmtItem, "iisid", $pedidoId, $item["id"], $item["nome"], $item["quantidade"], $item["preco"]);
            if (!mysqli_stmt_execute($stmtItem)) { $ok = false; }
        }
        if ($ok) {
            mysqli_commit($conexao);
            $_SESSION["carrinho"] = [];
            header("Location: meus_pedidos.php?pedido=ok");
            exit;
        }
    }
    mysqli_rollback($conexao);
    $erro = "Não foi possível registrar seu pedido. Tente novamente.";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Finalizar pedido | Lelité</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>

<?php include "includes/cabecalho.php"; ?>

<main class="formulario-pagina">
    <p class="sobretitulo">QUASE LÁ</p>
    <h1>Finalizar pedido</h1>
<p>Seu pedido será enviado para a cozinha e ficará com o status <strong>Recebido</strong>!</p>

<?php if (isset($erro)): ?>
    <p class="erro"> <?php echo $erro; ?> </p>
<?php endif; ?>

<form method="POST" class="formulario" onsubmit="return confirm('Deseja confirmar seu pedido?')">
    <label>Observações para o restaurante <textarea name="observacao" rows="3" placeholder="Alguma observação?? (opcional)"> </textarea></label>
    <button class="botao botao-vinho">Confirmar pedido</button>
</form>
</main>

</body>
</html>