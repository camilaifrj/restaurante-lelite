<?php
session_start();
include "includes/conexao.php";
include "includes/funcoes.php";

if (!isset($_SESSION["carrinho"])) { $_SESSION["carrinho"] = []; }

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["produto_id"])) {
    $id = (int)$_POST["produto_id"];
    $acao = $_POST["acao"];

    if ($acao == "adicionar") {
        $stmt = mysqli_prepare($conexao, "SELECT id FROM produtos WHERE id = ? AND ativo = 1");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0) {
            if (isset($_SESSION["carrinho"][$id])) {
                $_SESSION["carrinho"][$id]++;
            } else {
                $_SESSION["carrinho"][$id] = 1;
            }
        }
    } elseif ($acao == "remover") {
        unset($_SESSION["carrinho"][$id]);
    } elseif ($acao == "diminuir" && isset($_SESSION["carrinho"][$id])) {
        $_SESSION["carrinho"][$id]--;
        if ($_SESSION["carrinho"][$id] <= 0) { unset($_SESSION["carrinho"][$id]); }
    }
    header("Location: carrinho.php");
    exit;
}

$itens = [];
$total = 0;
foreach ($_SESSION["carrinho"] as $id => $quantidade) {
    $stmt = mysqli_prepare($conexao, "SELECT id, nome, preco, foto FROM produtos WHERE id = ? AND ativo = 1");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    if ($produto = mysqli_fetch_assoc($resultado)) {
        $produto["quantidade"] = $quantidade;
        $produto["subtotal"] = $produto["preco"] * $quantidade;
        $total += $produto["subtotal"];
        $itens[] = $produto;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Carrinho | Lelité</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
<?php include "includes/cabecalho.php"; ?>
<main class="pagina-conteudo">
    <p class="sobretitulo">SEU PEDIDO</p>
    <h1 class="titulo-pagina">Carrinho</h1>

    <?php if (count($itens) > 0): ?>
    
    <div class="tabela-responsiva">
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Quantidade</th>
                    <th>Subtotal</th>
                    <th> </th>
                </tr>
        </thead>
        <tbody>

    <?php foreach ($iten1s as $item): ?>

    <tr>
        <td class="celula-produto">
            <img src="<?php echo htmlspecialchars(fotoProduto($item["foto"])); ?>" alt=""><strong><?php echo htmlspecialchars($item["nome"]); ?></strong>
        </td>
    <td>
        <div class="quantidade">
        <form method="POST">
            <input type="hidden" name="produto_id" value="<?php echo $item["id"]; ?>">
            <input type="hidden" name="acao" value="diminuir">
            <button> - </button>
        </form>

        <?php echo $item["quantidade"]; ?>

        <form method="POST">
            <input type="hidden" name="produto_id" value="<?php echo $item["id"]; ?>">
            <input type="hidden" name="acao" value="adicionar">
            <button> + </button>
        </form>

    </div>
    </td>

    <td>
        <?php echo moeda($item["subtotal"]); ?>
    </td>
    <td>
        <form method="POST">
            <input type="hidden" name="produto_id" value="<?php echo $item["id"]; ?>">
            <input type="hidden" name="acao" value="remover">
            <button class="link-remover">Remover</button>
        </form>
    </td>
    </tr>

    <?php endforeach; ?>

    </tbody>
    </table>
    </div>
    <div class="resumo-carrinho">
        <strong>Total: <?php echo moeda($total); ?></strong>
        <a href="finalizar.php" class="botao botao-vinho">Continuar para finalizar</a>
    </div>
    <?php else: ?>
        <p>Seu carrinho está vazio. <a href="index.php#cardapio">Voltar ao cardápio</a> . </p>
    <?php endif; ?>
</main>

<?php include "includes/rodape.php"; ?>

</body>
</html>